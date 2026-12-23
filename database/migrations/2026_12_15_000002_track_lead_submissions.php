<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = ['contact_inquiries', 'consultation_bookings'];

    public function up(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->char('submission_hash', 64)->nullable()->unique();
                // Null means historical or manually entered. Never replay those rows.
                $table->string('notification_state', 20)->nullable()->index();
                $table->unsignedSmallInteger('dispatch_attempts')->default(0);
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropUnique(['submission_hash']);
                $table->dropIndex(['notification_state']);
                $table->dropColumn(['submission_hash', 'notification_state', 'dispatch_attempts']);
            });
        }
    }
};
