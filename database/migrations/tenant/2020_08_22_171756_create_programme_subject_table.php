<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProgrammeSubjectTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('programme_subject', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programme_id')->references('id')->on('programmes');
            $table->foreignId('subject_id')->references('id')->on('subjects');
            $table->enum('status', ['compulsory', 'optional'])->default('optional');
            $table->integer('unit')->default(1);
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
        Schema::dropIfExists('programme_subjects');
    }
}
