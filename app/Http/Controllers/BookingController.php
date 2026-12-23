<?php

namespace App\Http\Controllers;

use App\Models\ConsultationBooking;
use App\Services\LeadNotifications;
use Carbon\CarbonInterface;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/*
|--------------------------------------------------------------------------
| Consultation booking endpoints (configurable scheduling-request system)
|--------------------------------------------------------------------------
|
| No external scheduling provider is connected. Slots are generated from
| config/booking.php business hours in the app timezone; already-ACCEPTED
| reservations are excluded so two customers cannot book the same slot.
| Submissions are stored as PENDING requests — nothing is "confirmed" until
| the team reaches out.
*/
class BookingController extends Controller
{
    /** @return array<string>|null [open, close] in "HH:MM" or null when closed */
    private function hoursFor(CarbonInterface $date): ?array
    {
        $hours = config('booking.hours.'.strtolower($date->format('l')));

        return is_array($hours) && count($hours) === 2 ? $hours : null;
    }

    /**
     * Slot grid ("HH:MM" start times) for a date: business hours + slot length
     * + lead time — WITHOUT filtering taken slots (used by store validation).
     */
    private function gridFor(CarbonInterface $date): array
    {
        $hours = $this->hoursFor($date);
        if (! $hours) {
            return [];
        }

        [$open, $close] = $hours;
        $slot = (int) config('booking.slot_minutes');
        $toMin = fn (string $hmm) => ((int) substr($hmm, 0, 2)) * 60 + (int) substr($hmm, 3, 2);
        $lead = (int) config('booking.lead_hours') * 60;

        $now = Carbon::now(config('app.timezone'));
        $earliest = $now->copy()->addMinutes($lead);
        if ($slot < 1) {
            return [];
        }

        $slots = [];
        for ($m = $toMin($open); $m + $slot <= $toMin($close); $m += $slot) {
            if ($date->copy()->setTime(intdiv($m, 60), $m % 60)->lt($earliest)) {
                continue;
            }
            $slots[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
        }

        return $slots;
    }

    /** Grid minus slots already taken by ACCEPTED bookings (availability endpoint). */
    private function slotsFor(CarbonInterface $date): array
    {
        $taken = ConsultationBooking::where('booked_date', $date->toDateString())
            ->where('status', 'accepted')->pluck('booked_time')->all();

        return array_values(array_diff($this->gridFor($date), $taken));
    }

    /** GET /{locale}/bookings/availability — requestable slots for the window. */
    public function availability()
    {
        $tz = config('app.timezone');
        $start = Carbon::today($tz);
        $days = (int) config('booking.max_days');

        $slots = [];
        for ($i = 0; $i <= $days; $i++) {
            $date = $start->copy()->addDays($i);
            $list = $this->slotsFor($date);
            if ($list) {
                $slots[$date->toDateString()] = $list;
            }
        }

        return response()->json([
            'window' => ['start' => $start->toDateString(), 'end' => $start->copy()->addDays($days)->toDateString()],
            'timezone' => $tz,
            'slots' => $slots,
        ]);
    }

    /** POST /{locale}/bookings — store a PENDING consultation request. */
    public function store(Request $r, LeadNotifications $notifications)
    {
        $d = $r->validate([
            'service' => ['required', 'string', 'in:zoho_erp,ai_automation,custom_software,mobile_app,website_ecommerce,it_services,general'],
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
            'name' => ['required', 'string', 'max:120', 'not_regex:/[\r\n]/'],
            'email' => 'bail|required|string|max:160|email',
            'phone' => 'nullable|string|max:40',
            'company' => 'nullable|string|max:120',
            'employees' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:2000',
            'website' => 'prohibited',
        ]);

        $services = collect(config('booking.services'))->keyBy('key');
        $service = $services->get($d['service']);
        $date = Carbon::parse($d['date'], config('app.timezone'))->startOfDay();

        // Window + open-day + slot-grid + lead-time checks (server-side truth).
        $today = Carbon::today(config('app.timezone'));
        $lastDay = $today->copy()->addDays((int) config('booking.max_days'));
        $valid = $service
            && ! $date->lt($today)
            && ! $date->gt($lastDay)
            && in_array($d['time'], $this->gridFor($date), true);
        if (! $valid) {
            return back()->withErrors(['schedule' => 'schedule_invalid']);
        }

        $d['email'] = mb_strtolower($d['email']);
        $hash = hash('sha256', serialize([$d['email'], $d['date'], $d['time']]));
        try {
            $booking = DB::transaction(function () use ($d, $service, $hash, $notifications) {
                ConsultationBooking::where('submission_hash', $hash)->whereNotIn('status', ['pending', 'accepted'])
                    ->update(['submission_hash' => null]);

                $booking = new ConsultationBooking($d + [
                    'booked_date' => $d['date'], 'booked_time' => $d['time'],
                    'duration_minutes' => $service['duration'] ?? null,
                    'status' => 'pending', 'locale' => app()->getLocale(),
                ]);
                $notifications->persist($booking, $hash);
                // Check after the write so SQLite also serializes competing writers.
                if ($this->reserved($d)->lockForUpdate()->exists()) {
                    throw ValidationException::withMessages(['slot' => 'slot_taken']);
                }

                return $booking;
            }, 3);
        } catch (UniqueConstraintViolationException) {
            $existing = ConsultationBooking::where('submission_hash', $hash)->first();
            if (! $existing) {
                Log::error('Unexpected booking uniqueness conflict');

                return back()->withErrors(['submission' => __('site.submission_error')]);
            }
            // Never expose an earlier customer's details in a replayed response.
            if ($this->reserved($d)->exists()) {
                return back()->withErrors(['slot' => 'slot_taken']);
            }

            return back()->with('success', __('site.booking.flash_received'))
                ->with('booking_reference', $existing->id);
        } catch (QueryException $exception) {
            Log::error('Booking storage unavailable', [
                'sqlstate' => $exception->errorInfo[0] ?? null,
                'driver_code' => isset($exception->errorInfo[1]) ? (int) $exception->errorInfo[1] : null,
            ]);

            return back()->withErrors(['submission' => __('site.submission_error')]);
        }

        return back()->with('success', __('site.booking.flash_received'))
            ->with('booking_reference', $booking->id);
    }

    private function reserved(array $data)
    {
        return ConsultationBooking::where('booked_date', $data['date'])
            ->where('booked_time', $data['time'])->where('status', 'accepted');
    }
}
