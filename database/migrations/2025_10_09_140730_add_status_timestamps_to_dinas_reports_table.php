<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusTimestampsToDinasReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dinas_reports', function (Blueprint $table) {
            $table->timestamp('opened_at')->nullable()->after('resolved_at');
            $table->timestamp('in_progress_at')->nullable()->after('opened_at');
            $table->timestamp('investigating_at')->nullable()->after('in_progress_at');
            $table->timestamp('coordinating_at')->nullable()->after('investigating_at');
            $table->timestamp('implementing_at')->nullable()->after('coordinating_at');
            $table->timestamp('testing_at')->nullable()->after('implementing_at');
            $table->timestamp('closed_at')->nullable()->after('testing_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dinas_reports', function (Blueprint $table) {
            $table->dropColumn([
                'opened_at',
                'in_progress_at', 
                'investigating_at',
                'coordinating_at',
                'implementing_at',
                'testing_at',
                'closed_at'
            ]);
        });
    }
}
