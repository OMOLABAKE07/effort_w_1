<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDaysSchoolOpenToResumptionClosingDates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('resumption_closing_dates', function (Blueprint $table) {
            $table->string('days_school_open')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('resumption_closing_dates', function (Blueprint $table) {
            $table->dropColumn("days_school_open");
        });
    }
}
