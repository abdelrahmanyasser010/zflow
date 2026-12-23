<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('consultation_bookings')->where('status', 'accepted')
            ->select('booked_date', 'booked_time')->groupBy('booked_date', 'booked_time')
            ->havingRaw('COUNT(*) > 1')->first()) {
            throw new RuntimeException('Resolve conflicting accepted consultation slots before migrating.');
        }

        // Pending requests can compete. Only acceptance reserves a start time.
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            Schema::table('consultation_bookings', function (Blueprint $table) {
                $table->tinyInteger('accepted_slot')->nullable()->virtualAs("CASE WHEN status = 'accepted' THEN 1 ELSE NULL END");
                $table->unique(['booked_date', 'booked_time', 'accepted_slot'], 'unique_accepted_slot');
            });
        } else {
            DB::statement("CREATE UNIQUE INDEX unique_accepted_slot ON consultation_bookings (booked_date, booked_time) WHERE status = 'accepted'");
        }
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            Schema::table('consultation_bookings', function (Blueprint $table) {
                $table->dropUnique('unique_accepted_slot');
                $table->dropColumn('accepted_slot');
            });
        } else {
            DB::statement('DROP INDEX unique_accepted_slot');
        }
    }
};
