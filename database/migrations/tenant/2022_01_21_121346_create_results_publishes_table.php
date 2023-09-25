<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultsPublishesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('results_publishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_school_id')->references('id')->on('sub_schools')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->foreignId('programme_class_id')->references('id')->on('program_class')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->enum('spa_publish', ['yes', 'no'])->default('no');
            $table->enum('head_of_school_publish', ['yes', 'no'])->default('no');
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
        Schema::dropIfExists('results_publishes');
    }
}
