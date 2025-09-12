<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RecreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique(); // Format: CSIRT-YYYY-MM-XXXXX
            $table->string('title');
            $table->text('description');
            
            // Reporter Information
            $table->string('reporter_name');
            $table->string('reporter_email');
            $table->string('reporter_phone')->nullable();
            $table->string('reporter_organization')->nullable();
            $table->string('reporter_ip')->nullable();
            
            // Incident Details
            $table->foreignId('category_id')->constrained('ticket_categories');
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('status', ['new', 'assigned', 'in_progress', 'resolved', 'closed'])->default('new');
            $table->datetime('incident_date')->nullable();
            $table->text('affected_systems')->nullable();
            $table->text('evidence_files')->nullable(); // JSON array of file paths
            
            // Assignment & Handling
            $table->foreignId('assigned_to')->nullable()->constrained('users');
            $table->datetime('assigned_at')->nullable();
            $table->datetime('first_response_at')->nullable();
            $table->datetime('resolved_at')->nullable();
            $table->datetime('closed_at')->nullable();
            
            // Internal Notes
            $table->text('internal_notes')->nullable();
            $table->text('resolution_summary')->nullable();
            $table->enum('satisfaction_rating', ['1', '2', '3', '4', '5'])->nullable();
            $table->text('feedback')->nullable();
            
            // Tracking
            $table->integer('sla_hours')->default(24);
            $table->boolean('sla_breached')->default(false);
            $table->boolean('is_public')->default(true); // Can be viewed by reporter
            
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['status', 'priority']);
            $table->index(['assigned_to', 'status']);
            $table->index(['category_id', 'status']);
            $table->index('reporter_email');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
}
