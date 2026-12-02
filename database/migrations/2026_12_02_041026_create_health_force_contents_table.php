<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('health_force_contents', function (Blueprint $table) {
            $table->id();
            $table->string('banner_image')->nullable();
            $table->string('banner_title')->nullable();
            $table->string('banner_sub_title')->nullable();
            $table->text('about_description')->nullable();
            $table->string('team_group_heading_one')->nullable();
            $table->string('team_group_heading_two')->nullable();
            $table->string('team_group_heading_three')->nullable();
            $table->string('team_group_heading_four')->nullable();
            $table->string('team_group_heading_five')->nullable();
            $table->string('team_group_heading_six')->nullable();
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
        Schema::dropIfExists('health_force_contents');
    }
};
