<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class InterruptedDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_reserved_job_becomes_available_after_lease_without_recreating_the_inquiry(): void
    {
        config(['mail.leads_email' => 'leads@example.test', 'queue.default' => 'database']);
        $this->post('/en/contact', ['name' => 'Sample', 'email' => 'sample@example.test', 'type' => 'inquiry'])->assertSessionHas('success');
        $queue = Queue::connection('database');
        $first = $queue->pop('notifications');
        $this->assertNotNull($first);
        $this->assertNull($queue->pop('notifications'));
        $this->artisan('leads:recover')->assertSuccessful();
        $this->assertDatabaseCount('jobs', 1);

        // Model an abandoned lease before the first worker reaches the transport.
        $this->travel(config('queue.connections.database.retry_after') + 1)->seconds();
        $retry = $queue->pop('notifications');
        $this->assertSame($first->getJobId(), $retry->getJobId());
        $this->assertSame(2, $retry->attempts());
        $retry->fire();
        $this->assertSame('sent', ContactInquiry::sole()->notification_state);
        $this->assertDatabaseCount('jobs', 0);
    }
}
