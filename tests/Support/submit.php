<?php

use App\Models\ConsultationBooking;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->loadEnvironmentFrom('.env.isolated-lead-test');
$app->make(Kernel::class)->bootstrap();
if (! app()->environment('testing') || DB::getDriverName() !== 'sqlite' || realpath(DB::connection()->getDatabaseName()) !== realpath($argv[1])) {
    exit(2);
}
Mail::fake();
Http::preventStrayRequests();
config(['mail.leads_email' => 'leads@example.test', 'services.whatsapp.number' => null]);
Date::setTestNow('2030-01-06 00:00:00');

echo "ready\n";
flush();
if (trim(fgets(STDIN)) !== 'start') {
    exit(3);
}
if ($argv[2] === 'accept') {
    try {
        ConsultationBooking::whereKey($argv[3])->update(['status' => 'accepted']);
        echo 'accepted';
    } catch (UniqueConstraintViolationException) {
        echo 'conflict';
    }
    exit;
}
$payload = ['name' => 'Sample', 'email' => $argv[3].'@example.test', 'type' => 'inquiry', 'date' => '2030-01-07', 'time' => '09:00', 'service' => 'general'];
$request = Request::create('/en/'.$argv[2], 'POST', $payload);
$response = $app->make(Illuminate\Contracts\Http\Kernel::class)->handle($request);
if ($response->getStatusCode() !== 302) {
    exit(4);
}
echo session()->has('success') ? 'saved' : session('errors')->first('slot');
