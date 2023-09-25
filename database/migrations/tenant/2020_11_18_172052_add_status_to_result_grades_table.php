<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToResultGradesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('result_grades', 'status')) {
            Schema::table('result_grades', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }

        Schema::table('result_grades', function (Blueprint $table) {
            $table->enum('status', ['active', 'inactive'])->default('active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('result_grades', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
