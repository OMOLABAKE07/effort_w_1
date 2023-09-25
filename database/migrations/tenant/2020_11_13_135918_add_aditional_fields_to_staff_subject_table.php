<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAditionalFieldsToStaffSubjectTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('staff_subject', function (Blueprint $table) {
            $table->uuid('uploaded_by')->nullable();
            $table->uuid('approved_by')->nullable();
            $table->uuid('released_by')->nullable();
            $table->timestamp('approve_date')->nullable();
            $table->timestamp('release_date')->nullable();

            $table->foreign('uploaded_by')->references('id')->on('users');
            $table->foreign('approved_by')->references('id')->on('users');
            $table->foreign('released_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('staff_subject', function (Blueprint $table) {
            //
        });
    }
}
