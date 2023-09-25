<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultMarksConfigurationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_marks_configurations', function (Blueprint $table) {
            $table->id();
            $table->integer('exam_max_score');
            $table->integer('ca_max_score');
            $table->integer('no_of_ca');
            $table->json('ca_content')->nullable();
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
        Schema::dropIfExists('result_marks_configurations');
    }
}
