<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeStatusColumnOnResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('results', 'status')) {

            Schema::table('results', function (Blueprint $table) {

                $table->dropColumn('status');
            });
        }
        Schema::table('results', function (Blueprint $table) {
            $table->enum('status', ['approved', 'pending', 'dissapproved'])->default('pending')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('results', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
