<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterBursaryPaymentNameTableAddFeeBearer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bursary_payment_names', function (Blueprint $table) {
            $table->enum('fee_bearer', ['client', 'merchant'])->default('client');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bursary_payment_names', function (Blueprint $table) {
            //
        });
    }
}
