<?php

namespace App\Console\Commands;

use App\Models\ConsultationBooking;
use App\Models\ContactInquiry;
use App\Services\LeadNotifications;
use Illuminate\Console\Command;

class RecoverLeadNotifications extends Command
{
    protected $signature = 'leads:recover {--status : Only show delivery counts} {--retry-blocked : Reset exhausted dispatches after reconciliation}';

    protected $description = 'Retry pending lead dispatches and report outstanding deliveries';

    public function handle(LeadNotifications $notifications): int
    {
        foreach ([ContactInquiry::class, ConsultationBooking::class] as $model) {
            if ($model === ConsultationBooking::class) {
                if (! $this->option('status')) {
                    foreach (['internal', 'customer'] as $channel) {
                        $state = "{$channel}_notification_state";
                        $attempts = "{$channel}_dispatch_attempts";
                        if ($this->option('retry-blocked')) $model::where($state, 'blocked')->update([$attempts => 0, $state => 'pending']);
                    }
                    $model::where(fn ($q) => $q->where('internal_notification_state', 'pending')->orWhere('customer_notification_state', 'pending'))
                        ->orderBy('id')->limit(100)->get()->each(fn ($lead) => $notifications->dispatch($lead));
                }
                foreach (['internal_notification_state', 'customer_notification_state'] as $state) {
                    foreach ($model::whereNotNull($state)->selectRaw("{$state} as notification_state, count(*) as total")->groupBy($state)->get() as $row) {
                        $this->line('ConsultationBooking '.$state.' '.$row->notification_state.' '.$row->total);
                    }
                }
                continue;
            }
            if (! $this->option('status') && config('mail.leads_email')) {
                if ($this->option('retry-blocked')) {
                    $model::where('notification_state', 'blocked')->update(['dispatch_attempts' => 0, 'notification_state' => 'pending']);
                }
                $model::where('notification_state', 'pending')->orderBy('id')->limit(100)->get()
                    ->each(fn ($lead) => $notifications->dispatch($lead));
            }
            foreach ($model::whereNotNull('notification_state')->selectRaw('notification_state, count(*) as total')->groupBy('notification_state')->get() as $row) {
                $this->line(class_basename($model).' '.$row->notification_state.' '.$row->total);
            }
        }

        return self::SUCCESS;
    }
}
