<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGuardianWards extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('guardian_wards', function (Blueprint $table) {
            
            $table->uuid('guardian_user_id');
            $table->uuid('ward_user_id');
            $table->timestamps();

            $table->foreign('guardian_user_id')->references('id')->on('users');
            $table->foreign('ward_user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('guardian_wards');
    }
}
