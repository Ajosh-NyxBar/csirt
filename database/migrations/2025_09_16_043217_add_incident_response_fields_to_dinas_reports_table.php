<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIncidentResponseFieldsToDinasReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dinas_reports', function (Blueprint $table) {
            // Containment fields
            $table->text('cause_analysis')->nullable()->after('description');
            $table->text('impact_analysis')->nullable()->after('cause_analysis');
            
            // Eradication fields
            $table->text('corrective_action')->nullable()->after('impact_analysis');
            $table->datetime('control_date')->nullable()->after('corrective_action');
            
            // Recovery fields
            $table->text('root_cause')->nullable()->after('control_date');
            $table->text('corrective_measures')->nullable()->after('root_cause');
            $table->datetime('corrective_completion_date')->nullable()->after('corrective_measures');
            $table->string('pic_name')->nullable()->after('corrective_completion_date');
            $table->text('lesson_learned')->nullable()->after('pic_name');
            
            // Additional tracking fields
            $table->string('incident_category')->nullable()->after('lesson_learned');
            $table->datetime('incident_date')->nullable()->after('incident_category');
            $table->string('receiver_name')->default('Admin CSIRT')->after('incident_date');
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
                'cause_analysis',
                'impact_analysis', 
                'corrective_action',
                'control_date',
                'root_cause',
                'corrective_measures',
                'corrective_completion_date',
                'pic_name',
                'lesson_learned',
                'incident_category',
                'incident_date',
                'receiver_name'
            ]);
        });
    }
}
