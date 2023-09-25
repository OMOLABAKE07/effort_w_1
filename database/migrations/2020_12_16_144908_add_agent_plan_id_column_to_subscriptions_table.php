<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAgentPlanIdColumnToSubscriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {   
        Schema::disableForeignKeyConstraints();

         Schema::table('subscriptions', function (Blueprint $table) {
                    $table->bigInteger('plan_id')->nullable()->unsigned()->change();
                    $table->foreignId('agent_plan_id')->references('id')->on('agent_plans');
        });

        Schema::enableForeignKeyConstraints();
          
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
            $table->dropColumn('agent_plan_id');
        });
    }
}
