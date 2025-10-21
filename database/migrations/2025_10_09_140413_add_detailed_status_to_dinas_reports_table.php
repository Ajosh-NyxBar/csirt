<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailedStatusToDinasReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop the old enum constraint and recreate with new values
        \DB::statement("ALTER TABLE dinas_reports MODIFY status ENUM('open', 'in_progress', 'investigating', 'coordinating', 'implementing', 'testing', 'resolved', 'closed') DEFAULT 'open'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert back to original enum values
        \DB::statement("ALTER TABLE dinas_reports MODIFY status ENUM('open', 'in_progress', 'resolved', 'closed') DEFAULT 'open'");
    }
}
