<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_school_id')->references('id')->on('sub_schools');
            $table->enum('stage1', ['0', '1'])->default('0');
            $table->enum('stage2', ['0', '1'])->default('0');
            $table->enum('stage3', ['0', '1'])->default('0');
            $table->enum('stage4', ['0', '1'])->default('0');
            $table->enum('stage5', ['0', '1'])->default('0');
            $table->enum('stage6', ['0', '1'])->default('0');
            $table->enum('stage7', ['0', '1'])->default('0');
            $table->enum('status', ['inactive', 'pending', 'preview', 'live'])->default('inactive');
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
        Schema::dropIfExists('stages');
    }
}
