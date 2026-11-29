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
        Schema::create('health_package_contents', function (Blueprint $table) {
            $table->id();
            $table->string('banner_image')->nullable();
            $table->string('banner_title')->nullable();
            $table->string('banner_subtitle')->nullable();
            $table->string('heading')->nullable();
            $table->string('title_one')->nullable();
            $table->string('title_two')->nullable();
            $table->text('description')->nullable();
            $table->string('feature_one')->nullable();
            $table->string('feature_two')->nullable();
            $table->string('feature_three')->nullable();
            $table->string('health_card_title')->nullable();
            $table->text('health_card_description')->nullable();
            $table->string('custom_package_title')->nullable();
            $table->text('custom_package_description')->nullable();
            $table->string('custom_package_button_text')->nullable();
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
        Schema::dropIfExists('health_package_contents');
    }
};
