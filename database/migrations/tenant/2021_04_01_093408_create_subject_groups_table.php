<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubjectGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subject_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('programme_id')->references('id')->on('programmes');
            $table->json('subject_id')->nullable();
            $table->enum('status', ['compulsory', 'optional'])->default('optional'); 
            $table->integer('unit')->default(2);
            $table->bigInteger('pass_mark')->default('50'); 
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
        Schema::dropIfExists('subject_groups');
    }
}
