<?php

namespace App\Services;

use App\Mail\NewConsultationBooking;
use App\Mail\NewContactInquiry;
use App\Mail\ConsultationRequestReceived;
use App\Models\ConsultationBooking;
use App\Models\ContactInquiry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class LeadNotifications
{
    public static function safeMailer(string $name, array $seen = []): bool
    {
        $mailer = config("mail.mailers.$name");
        if (! $mailer || in_array($name, $seen, true) || $mailer['transport'] === 'log') {
            return false;
        }
        if ($mailer['transport'] === 'array' && ! (app()->runningUnitTests() || app()->environment('testing'))) {
            return false;
        }
        foreach ($mailer['mailers'] ?? [] as $child) {
            if (! self::safeMailer($child, [...$seen, $name])) {
                return false;
            }
        }

        return true;
    }

    public function persist(ContactInquiry|ConsultationBooking $lead, string $hash): void
    {
        $lead->submission_hash = $hash;
        $lead->notification_state = 'pending';
        if ($lead instanceof ConsultationBooking) {
            $lead->internal_notification_state = 'pending';
            $lead->customer_notification_state = 'pending';
        }
        $lead->saveOrFail();
        DB::afterCommit(fn () => $this->dispatch($lead));
    }

    public function dispatch(ContactInquiry|ConsultationBooking $lead): void
    {
        $context = ['type' => $lead->getTable(), 'id' => $lead->getKey()];
        try {
            if ($lead instanceof ConsultationBooking) {
                $this->dispatchBookingNotifications($lead, $context);

                return;
            }

            $recipient = config('mail.leads_email');
            if (! $recipient || ! self::safeMailer(config('mail.default'))) {
                Log::warning('Lead delivery pending: check recipient and mail transport', $context);

                return;
            }
            $row = $lead->newQuery()->whereKey($lead->getKey());
            // A scheduler and the submitting process may see the same committed row.
            if (! (clone $row)->where('notification_state', 'pending')->where('dispatch_attempts', '<', 3)
                ->increment('dispatch_attempts', 1, ['notification_state' => 'dispatching'])) {
                return;
            }
            try {
                Mail::to($recipient)->queue($lead instanceof ContactInquiry
                    ? new NewContactInquiry($lead) : new NewConsultationBooking($lead));
            } catch (Throwable) {
                Log::error('Lead queue dispatch failed', $context);
                $row->where('notification_state', 'dispatching')->update([
                    'notification_state' => DB::raw("CASE WHEN dispatch_attempts >= 3 THEN 'blocked' ELSE 'pending' END"),
                ]);

                return;
            }
            // A fast or synchronous worker may have already completed the job.
            $row->where('notification_state', 'dispatching')->update(['notification_state' => 'queued']);
        } catch (Throwable) {
            Log::error('Reconcile lead notification state', $context);
        }
    }

    private function dispatchBookingNotifications(ConsultationBooking $booking, array $context): void
    {
        if (! self::safeMailer(config('mail.default'))) {
            Log::warning('Booking notifications pending: check mail transport', $context);

            return;
        }

        $channels = [
            [
                'key' => 'internal',
                'state' => 'internal_notification_state',
                'attempts' => 'internal_dispatch_attempts',
                'recipient' => config('mail.leads_email'),
                'mail' => fn () => new NewConsultationBooking($booking),
            ],
            [
                'key' => 'customer',
                'state' => 'customer_notification_state',
                'attempts' => 'customer_dispatch_attempts',
                'recipient' => $booking->email,
                'mail' => fn () => new ConsultationRequestReceived($booking),
            ],
        ];

        foreach ($channels as $channel) {
            if (! $channel['recipient']) {
                Log::warning('Booking notification pending: recipient is not configured', [...$context, 'channel' => $channel['key']]);

                continue;
            }

            $row = $booking->newQuery()->whereKey($booking->getKey());
            if (! (clone $row)->where($channel['state'], 'pending')->where($channel['attempts'], '<', 3)
                ->increment($channel['attempts'], 1, [$channel['state'] => 'dispatching'])) {
                continue;
            }

            try {
                Mail::to($channel['recipient'])->queue(($channel['mail'])());
            } catch (Throwable) {
                $row->where($channel['state'], 'dispatching')->update([
                    $channel['state'] => DB::raw("CASE WHEN {$channel['attempts']} >= 3 THEN 'blocked' ELSE 'pending' END"),
                ]);
                Log::error('Booking notification dispatch failed', [...$context, 'channel' => $channel['key']]);

                continue;
            }

            $row->where($channel['state'], 'dispatching')->update([$channel['state'] => 'queued']);
        }
    }
}
