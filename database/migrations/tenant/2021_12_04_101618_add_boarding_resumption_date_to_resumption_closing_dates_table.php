<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBoardingResumptionDateToResumptionClosingDatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         if (!Schema::hasColumn('resumption_closing_dates', 'boarding_resumption_date')){
            Schema::table('resumption_closing_dates', function (Blueprint $table) {
                $table->date('boarding_resumption_date')->nullable();
            });
         }
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('resumption_closing_dates', function (Blueprint $table) {
            $table->dropColumn('boarding_resumption_date');
        });
    }
}
