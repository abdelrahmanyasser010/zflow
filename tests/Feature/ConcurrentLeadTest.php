<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\InputStream;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class ConcurrentLeadTest extends TestCase
{
    private string $file;

    // Both independent kernels must finish booting before either starts writing.
    private function race(string $action, array $values): array
    {
        $workers = [];
        foreach ($values as $value) {
            $input = new InputStream;
            $process = new Process([PHP_BINARY, base_path('tests/Support/submit.php'), $this->file, $action, $value], base_path(), [
                'APP_ENV' => 'testing', 'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => $this->file, 'DB_URL' => false,
                'CACHE_STORE' => 'array', 'MAIL_MAILER' => 'array', 'SESSION_DRIVER' => 'array', 'QUEUE_CONNECTION' => 'sync',
                'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
            ]);
            $process->setInput($input);
            $process->start();
            $workers[] = [$process, $input];
        }
        foreach ($workers as [$process]) {
            $this->assertTrue($process->waitUntil(fn ($type, $data) => str_contains($data, 'ready')));
        }
        foreach ($workers as [$process,$input]) {
            $input->write("start\n");
            $input->close();
        }
        $out = [];
        foreach ($workers as [$process]) {
            $this->assertSame(0, $process->wait(), $process->getErrorOutput());
            $out[] = trim(str_replace('ready', '', $process->getOutput()));
        }
        sort($out);

        return $out;
    }

    public function test_concurrent_replays_acceptance_and_unavailable_slot(): void
    {
        $this->file = tempnam(sys_get_temp_dir(), 'lead-test-');
        config(['database.connections.race' => ['driver' => 'sqlite', 'database' => $this->file]]);
        try {
            $db = DB::connection('race');
            $this->assertSame(realpath($this->file), realpath($db->select('PRAGMA database_list')[0]->file));
            $this->assertSame(0, Artisan::call('migrate', ['--database' => 'race']));
            foreach (['contact' => 'contact_inquiries', 'bookings' => 'consultation_bookings'] as $action => $table) {
                $this->assertSame(['saved', 'saved'], $this->race($action, ['same', 'same']));
                $this->assertSame(1, $db->table($table)->count());
                if ($table === 'consultation_bookings') {
                    $this->assertSame(1, $db->table($table)->value('internal_dispatch_attempts'));
                    $this->assertSame(1, $db->table($table)->value('customer_dispatch_attempts'));
                } else {
                    $this->assertSame(1, $db->table($table)->value('dispatch_attempts'));
                }
            }
            $rows = $db->table('consultation_bookings');
            $second = $rows->insertGetId(['booked_date' => '2030-01-07', 'booked_time' => '09:00', 'service' => 'general', 'name' => 'Other', 'email' => 'other@example.test']);
            $this->assertSame(['accepted', 'conflict'], $this->race('accept', [(string) $rows->min('id'), (string) $second]));
            $this->assertSame(['slot_taken', 'slot_taken'], $this->race('bookings', ['third', 'fourth']));
            $this->assertSame(2, $rows->count());
            $this->assertSame(1, $rows->where('status', 'accepted')->count());
        } finally {
            DB::purge('race');
            unlink($this->file);
        }
    }
}
