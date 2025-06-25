<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUniqueConstraintToBursaryInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bursary_invoices', function (Blueprint $table) {
            $table->unique(
                ['user_id', 'bursary_schedule_id', 'session_term_id'],
                'unique_user_schedule_term'
            );
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bursary_invoices', function (Blueprint $table) {
            $table->dropUnique('unique_user_schedule_term');
        });
    }
}
