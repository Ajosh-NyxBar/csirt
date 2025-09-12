<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropIncompleteTicketTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // First drop foreign key constraints
        Schema::table('ticket_responses', function (Blueprint $table) {
            $table->dropForeign(['ticket_id']);
        });
        
        // Then drop the tables
        Schema::dropIfExists('ticket_responses');
        Schema::dropIfExists('tickets');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // No rollback needed as we're just cleaning up
    }
}
