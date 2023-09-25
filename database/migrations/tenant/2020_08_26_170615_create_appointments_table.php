<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id')->nullable();
            $table->foreignId('position_id')->references('id')->on('positions');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->enum('status',['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('staff');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('appointents');
    }
}
