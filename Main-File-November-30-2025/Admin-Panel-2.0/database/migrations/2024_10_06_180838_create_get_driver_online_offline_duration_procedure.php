<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateGetDriverOnlineOfflineDurationProcedure extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        try {
            DB::unprepared('DROP PROCEDURE IF EXISTS GetDriverOnlineOfflineDuration');
        } catch (\Throwable $e) {
            // ignore environment-specific mysql.proc errors
        }

        try {
            DB::unprepared('\n            CREATE PROCEDURE GetDriverOnlineOfflineDuration(\n                IN p_driver_id INT,\n                IN p_from_date DATE,\n                IN p_to_date DATE\n            )\n            BEGIN\n                SELECT \n                    DATE(online_at) AS date,\n                    SUM(duration) / 60 AS total_duration_hours\n                FROM \n                    driver_availabilities\n                WHERE \n                    driver_id = p_driver_id\n                    AND DATE(online_at) BETWEEN p_from_date AND p_to_date\n                GROUP BY \n                    DATE(online_at);\n            END\n        ');
        } catch (\Throwable $e) {
            // ignore environment-specific mysql.proc errors
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS GetDriverOnlineOfflineDuration');
    }
}
