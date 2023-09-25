<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCaBreakdownTotalToSubjectGroupResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subject_group_results', function (Blueprint $table) {
            $table->json('ca_breakdown_total')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subject_group_results', function (Blueprint $table) {
            $table->dropColumn('ca_breakdown_total');
        });
    }
}
