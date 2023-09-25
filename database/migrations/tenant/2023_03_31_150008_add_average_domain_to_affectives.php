<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAverageDomainToAffectives extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('attendance_affective_psychomotor', function (Blueprint $table) {
            $table->integer('average_domain');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('attendance_affective_psychomotor', function (Blueprint $table) {
            $table->dropColumn('average_domain');
        });
    }
}
