<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAmountToSubscriptionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            //
            if (Schema::hasColumn('subscriptions', 'division_id')) {

                Schema::table('subscriptions', function (Blueprint $table) {
    
                    $table->dropColumn('amount');
                });
            }
    
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->double('amount');
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            //
            $table->dropColumn('amount');
        });
    }
}
