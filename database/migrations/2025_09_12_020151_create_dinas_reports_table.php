<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDinasReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dinas_reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_number')->unique(); // DR-YYYY-NNNN
            $table->string('title');
            $table->text('description');
            $table->enum('field_type', ['jaringan', 'cyber', 'aplikasi']);
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('status', ['open', 'in_progress', 'resolved', 'closed'])->default('open');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('assigned_admin_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('dinas_name'); // Nama dinas pelapor
            $table->string('contact_person');
            $table->string('contact_phone');
            $table->string('contact_email');
            $table->json('attachments')->nullable(); // File bukti
            $table->text('admin_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();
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
        Schema::dropIfExists('dinas_reports');
    }
}
