<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use App\Services\LeadNotifications;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $r, LeadNotifications $notifications)
    {
        $d = $r->validate([
            'type' => 'bail|required|string|in:inquiry,discovery_call',
            'name' => ['required', 'string', 'max:120', 'not_regex:/[\r\n]/'],
            'email' => 'bail|required|string|max:160|email',
            'phone' => 'nullable|string|max:40',
            'company' => ['nullable', 'string', 'max:120', 'not_regex:/[\r\n]/'],
            'service' => 'nullable|string|max:60',
            'message' => 'nullable|string|max:3000',
            'preferred_time' => 'nullable|required_if:type,discovery_call|date|after:now',
            'website' => 'prohibited',
        ]);

        $d['email'] = mb_strtolower($d['email']);
        $inquiry = new ContactInquiry($d + ['locale' => app()->getLocale()]);
        $attributes = array_filter($inquiry->getAttributes(), fn ($value) => $value !== null);
        ksort($attributes);
        $hash = hash('sha256', serialize($attributes));
        try {
            DB::transaction(function () use ($inquiry, $hash, $notifications) {
                // Release the key only when the same inquiry is repeated after the retry window.
                ContactInquiry::where('submission_hash', $hash)->where('created_at', '<=', now()->subMinutes(10))
                    ->update(['submission_hash' => null]);
                $notifications->persist(clone $inquiry, $hash);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            if (! ContactInquiry::where('submission_hash', $hash)->exists()) {
                Log::error('Unexpected contact uniqueness conflict');

                return back()->withErrors(['submission' => __('site.submission_error')]);
            }
        } catch (QueryException) {
            Log::error('Contact storage unavailable');

            return back()->withErrors(['submission' => __('site.submission_error')]);
        }

        return back()->with('success', __('site.contact.success'));
    }
}
