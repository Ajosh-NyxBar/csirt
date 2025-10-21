<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncidentReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('incident_reports', function (Blueprint $table) {
            $table->id();
            
            // Report Information
            $table->string('report_number')->unique();
            $table->string('status')->default('open'); // open, in_progress, resolved, closed
            
            // Reporter Information
            $table->string('reporter_name');
            $table->string('reporter_position');
            $table->string('organization');
            $table->string('phone_number');
            $table->string('email');
            
            // Incident Information
            $table->datetime('incident_date');
            $table->datetime('discovery_date');
            $table->string('incident_title');
            $table->string('incident_type');
            $table->string('severity_level');
            
            // Affected System
            $table->string('affected_system');
            $table->string('system_owner')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('operating_system')->nullable();
            
            // Incident Description
            $table->text('incident_description');
            $table->text('initial_actions')->nullable();
            $table->string('impact_assessment');
            $table->string('current_status');
            
            // Evidence
            $table->json('evidence_files')->nullable();
            $table->text('evidence_description')->nullable();
            
            // Assistance Request
            $table->json('assistance_needed');
            $table->string('urgency_level');
            $table->string('preferred_contact');
            $table->text('additional_notes')->nullable();
            
            // Agreement
            $table->boolean('agreement')->default(false);
            
            // Assignment and Tracking
            $table->foreignId('assigned_admin_id')->nullable()->constrained('users');
            $table->text('admin_notes')->nullable();
            $table->datetime('resolved_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('incident_reports');
    }
}
