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
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropForeign(['health_center_id']);
            $table->dropColumn('health_center_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('health_center_id')
                ->after('customer_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('health_center_id');
        });

        Schema::table('order_details', function (Blueprint $table) {
            $table->unsignedBigInteger('health_center_id')
                ->after('id');
        });

        Schema::table('order_details', function (Blueprint $table) {
            $table->foreign('health_center_id')
                ->references('id')
                ->on('health_centers');
        });
    }
};
