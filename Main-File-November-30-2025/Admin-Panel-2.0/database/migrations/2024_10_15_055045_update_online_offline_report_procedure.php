<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Drop the existing procedure if it exists
        try {
            DB::unprepared('\n            DROP PROCEDURE IF EXISTS GetDriverOnlineOfflineDuration;\n        ');
        } catch (\Throwable $e) {
            // ignore environment-specific mysql.proc errors
        }
    
        // Create the updated procedure
        try {
            DB::unprepared('\n            CREATE PROCEDURE GetDriverOnlineOfflineDuration(\n                IN p_driver_id INT,\n                IN p_from_date DATE,\n                IN p_to_date DATE\n            )\n            BEGIN\n                SELECT \n                    DATE(da.online_at) AS date,\n                    d.name AS driver_name,  -- Fetching the driver name\n                    SUM(da.duration) / 60 AS total_duration_hours\n                FROM \n                    driver_availabilities da\n                JOIN \n                    drivers d ON da.driver_id = d.id  -- Join with drivers table\n                WHERE \n                    da.driver_id = p_driver_id\n                    AND DATE(da.online_at) BETWEEN p_from_date AND p_to_date\n                GROUP BY \n                    DATE(da.online_at), d.name;  -- Group by date and driver name\n            END\n        ');
        } catch (\Throwable $e) {
            // ignore environment-specific mysql.proc errors
        }
    }
    
    public function down()
    {
        // Drop the procedure if needed when rolling back
        DB::unprepared('
            DROP PROCEDURE IF EXISTS GetDriverOnlineOfflineDuration;
        ');
    }
    
};
