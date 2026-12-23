<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_bookings', function (Blueprint $t) {
            $t->id();
            $t->string('locale', 2)->default('en');
            $t->string('service', 60);
            $t->date('booked_date');
            $t->string('booked_time', 5); // HH:MM start, app timezone
            $t->unsignedSmallInteger('duration_minutes')->nullable();
            $t->string('name');
            $t->string('email');
            $t->string('phone', 40)->nullable();
            $t->string('company', 120)->nullable();
            $t->string('employees', 20)->nullable();
            $t->text('notes')->nullable();
            $t->string('status', 20)->default('pending')->index();
            $t->index(['booked_date', 'booked_time']);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_bookings');
    }
};
