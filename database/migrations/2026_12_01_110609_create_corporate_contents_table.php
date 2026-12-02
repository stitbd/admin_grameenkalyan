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
        Schema::create('corporate_contents', function (Blueprint $table) {
            $table->id();
            $table->string('banner_image')->nullable();
            $table->string('banner_title')->nullable();
            $table->text('banner_description')->nullable();
            $table->string('people_culture_title_one')->nullable();
            $table->string('people_culture_title_two')->nullable();
            $table->text('people_culture_description')->nullable();
            $table->text('people_culture_point_one')->nullable();
            $table->text('people_culture_point_two')->nullable();
            $table->text('people_culture_point_three')->nullable();
            $table->text('people_culture_point_four')->nullable();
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
        Schema::dropIfExists('corporate_contents');
    }
};
