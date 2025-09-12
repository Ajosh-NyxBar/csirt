<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTicketResponsesTypeColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if the table exists before trying to modify it
        if (Schema::hasTable('ticket_responses')) {
            Schema::table('ticket_responses', function (Blueprint $table) {
                // Change the type column from enum to varchar for more flexibility
                $table->string('type', 50)->default('response')->change();
            });
        } else {
            // Log that the table doesn't exist
            \Log::info('ticket_responses table does not exist, skipping column update migration');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Check if the table exists before trying to modify it
        if (Schema::hasTable('ticket_responses')) {
            Schema::table('ticket_responses', function (Blueprint $table) {
                $table->enum('type', ['internal', 'public', 'auto'])->default('public')->change();
            });
        } else {
            // Log that the table doesn't exist
            \Log::info('ticket_responses table does not exist, skipping column rollback migration');
        }
    }
}
