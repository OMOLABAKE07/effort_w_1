<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdmittedSessionTermIdToAdmProspectives extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('adm_prospectives', function (Blueprint $table) {
            $table->bigInteger('admitted_session_term_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('adm_prospectives', function (Blueprint $table) {
            $table->dropColumn('admitted_session_term_id');
        });
    }
}
