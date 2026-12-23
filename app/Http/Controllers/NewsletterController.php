<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NewsletterController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate(['email' => 'bail|required|string|max:160|email', 'website' => 'prohibited'], [
            'email.required' => __('site.email_error'), 'email.string' => __('site.email_error'),
            'email.email' => __('site.email_error'), 'email.max' => __('site.email_error'),
        ]);
        $email = mb_strtolower(trim($data['email']));
        try {
            // Recognize legacy mixed-case rows without rewriting historical subscriptions.
            if (! NewsletterSubscriber::whereRaw('LOWER(email) = ?', [$email])->exists()) {
                NewsletterSubscriber::firstOrCreate(['email' => $email], ['locale' => app()->getLocale()]);
            }
        } catch (QueryException) {
            Log::error('Interest list storage unavailable');

            return back()->withErrors(['email' => __('site.submission_error')]);
        }

        return back()->with('success', __('site.footer.newsletter_ok'));
    }
}
