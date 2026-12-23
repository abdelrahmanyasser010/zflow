<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_inquiries', function (Blueprint $t) {
            $t->id();
            $t->enum('type', ['inquiry', 'discovery_call'])->default('inquiry');
            $t->string('name');
            $t->string('email');
            $t->string('phone')->nullable();
            $t->string('company')->nullable();
            $t->string('service')->nullable();
            $t->text('message')->nullable();
            $t->timestamp('preferred_time')->nullable();
            $t->string('locale', 2)->default('en');
            $t->string('status')->default('new')->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_inquiries');
    }
};
