<?php

namespace App\Mail;

use App\Models\ConsultationBooking;
use App\Services\LeadNotifications;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

trait TracksLeadDelivery
{
    public function send($mailer)
    {
        $lead = $this->inquiry ?? $this->booking;
        $column = $lead instanceof ConsultationBooking
            ? (($this->deliveryChannel ?? 'internal') === 'customer' ? 'customer_notification_state' : 'internal_notification_state')
            : 'notification_state';
        if ($lead->{$column} === 'sent') {
            return null;
        }
        try {
            if (! LeadNotifications::safeMailer($this->mailer ?? config('mail.default'))) {
                throw new RuntimeException('Unsafe mail transport');
            }
            $sent = parent::send($mailer);
            if (! $sent) {
                throw new RuntimeException('Mail transport returned no receipt');
            }
        } catch (Throwable) {
            // Do not include transport details or message data in worker exceptions.
            throw new RuntimeException('Lead notification transport failed');
        }
        try {
            $updates = [$column => 'sent'];
            if ($lead instanceof ConsultationBooking && $column === 'internal_notification_state') $updates['notification_state'] = 'sent';
            $lead->newQuery()->whereKey($lead->getKey())->update($updates);
        } catch (Throwable) {
            Log::error('Reconcile sent lead notification', ['type' => $lead->getTable(), 'id' => $lead->getKey()]);
        }

        return $sent;
    }

    public function failed(Throwable $error): void
    {
        $lead = $this->inquiry ?? $this->booking;
        Log::error('Lead notification exhausted retries', ['type' => $lead->getTable(), 'id' => $lead->getKey()]);
        $column = $lead instanceof ConsultationBooking
            ? (($this->deliveryChannel ?? 'internal') === 'customer' ? 'customer_notification_state' : 'internal_notification_state')
            : 'notification_state';
        $lead->newQuery()->whereKey($lead->getKey())->where($column, '!=', 'sent')->update([$column => 'failed']);
    }
}
