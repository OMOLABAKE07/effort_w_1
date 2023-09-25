<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserMonitorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_monitors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('monitorable_id');
            $table->string('monitorable_type');
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->json('parameters');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_monitors');
    }
}
