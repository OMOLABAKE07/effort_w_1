<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSubscriptionMethodAndAmountToSubSchoolTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sub_schools', function (Blueprint $table) {
            $table->enum('subscription_method', ['plan', 'per_user'])->default('plan');
            $table->double('subscription_amount')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sub_schools', function (Blueprint $table) {
            $table->dropColumn('subscription_method');
            $table->dropColumn('subscription_amount');
        });
    }
}
