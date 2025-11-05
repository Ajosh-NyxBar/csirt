<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTeamFieldsToImagePropertiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('image_properties', function (Blueprint $table) {
            $table->string('position')->nullable()->after('name');
            $table->text('description')->nullable()->after('position');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('image_properties', function (Blueprint $table) {
            $table->dropColumn(['position', 'description']);
        });
    }
}
