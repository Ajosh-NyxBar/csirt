<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_roles', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // 'jaringan', 'cyber', 'aplikasi'
            $table->string('display_name'); // 'Admin Jaringan', 'Admin Cyber', 'Admin Aplikasi'
            $table->string('description');
            $table->string('color', 7); // Hex color for UI
            $table->string('icon'); // Icon class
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
        Schema::dropIfExists('admin_roles');
    }
}
