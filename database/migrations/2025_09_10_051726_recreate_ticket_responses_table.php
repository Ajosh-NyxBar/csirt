<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RecreateTicketResponsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ticket_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users'); // null if from reporter
            $table->text('message');
            $table->string('type', 50)->default('response'); // Updated to string based on the previous update migration
            $table->enum('sender_type', ['staff', 'reporter', 'system'])->default('staff');
            $table->text('attachments')->nullable(); // JSON array of file paths
            $table->boolean('is_visible_to_reporter')->default(true);
            $table->datetime('read_at')->nullable(); // When reporter read the message
            $table->timestamps();
            
            $table->index(['ticket_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ticket_responses');
    }
}
