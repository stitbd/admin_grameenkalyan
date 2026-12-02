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
        Schema::create('health_care_contents', function (Blueprint $table) {
            $table->id();
            $table->string('banner_image')->nullable();
            $table->string('banner_title')->nullable();
            $table->string('banner_subtitle')->nullable();
            $table->string('service_heading')->nullable();
            $table->string('service_title_one')->nullable();
            $table->string('service_title_two')->nullable();
            $table->string('medical_care_heading')->nullable();
            $table->string('medical_care_title_one')->nullable();
            $table->string('medical_care_title_two')->nullable();
            $table->string('medical_care_description')->nullable();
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
        Schema::dropIfExists('health_care_contents');
    }
};
