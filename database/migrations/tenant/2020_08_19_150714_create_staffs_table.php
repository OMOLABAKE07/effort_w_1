<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->uuid('user_id')->primary();
            $table->date('emp_date')->nullable();
            $table->date('confirm_date')->nullable();
            $table->string('guarantor_name')->nullable();
            $table->text('guarantor_address')->nullable();
            $table->string('guarantor_phone')->unique()->nullable();
            $table->string('nxt_kin_name')->nullable();
            $table->string('nxt_kin_phone')->unique()->nullable();
            $table->text('nxt_kin_address')->nullable();
            $table->text('nxt_kin_relationship')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('staff');
    }
}
