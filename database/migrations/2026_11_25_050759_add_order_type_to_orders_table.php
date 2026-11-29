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
        Schema::table('orders', function (Blueprint $table) {
            $table->tinyInteger('order_type')
                ->after('status')
                ->comment('1=normal_package_order, 2=customize_package_order');

            $table->tinyInteger('card_purchase_status')
                ->after('order_type')
                ->comment('1=yes, 2=no');

            $table->decimal('doctor_charge', 10, 2)
                ->after('card_purchase_status')
                ->default(0);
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
            $table->dropColumn([
                'order_type',
                'card_purchase_status',
                'doctor_charge',
            ]);
        });
    }
};