<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultation_bookings', function (Blueprint $table) {
            $table->string('internal_notification_state', 20)->default('legacy')->index();
            $table->unsignedSmallInteger('internal_dispatch_attempts')->default(0);
            $table->string('customer_notification_state', 20)->default('legacy')->index();
            $table->unsignedSmallInteger('customer_dispatch_attempts')->default(0);
        });

        // Preserve the state of the existing internal notification job. Only
        // post-tracking pending requests are eligible for the new acknowledgement.
        DB::table('consultation_bookings')->update([
            'internal_notification_state' => DB::raw("COALESCE(notification_state, 'legacy')"),
            'internal_dispatch_attempts' => DB::raw('dispatch_attempts'),
            'customer_notification_state' => DB::raw("CASE WHEN status = 'pending' AND notification_state IS NOT NULL THEN 'pending' ELSE 'legacy' END"),
        ]);
    }

    public function down(): void
    {
        Schema::table('consultation_bookings', function (Blueprint $table) {
            $table->dropIndex(['internal_notification_state']);
            $table->dropIndex(['customer_notification_state']);
            $table->dropColumn([
                'internal_notification_state', 'internal_dispatch_attempts',
                'customer_notification_state', 'customer_dispatch_attempts',
            ]);
        });
    }
};
