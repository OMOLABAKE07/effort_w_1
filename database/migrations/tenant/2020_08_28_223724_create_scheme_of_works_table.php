<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchemeOfWorksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scheme_of_works', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->references('id')->on('subjects');
            $table->foreignId('classes_id')->references('id')->on('classes');
            $table->foreignId('term_id')->references('id')->on('terms');
            $table->foreignId('week_id')->references('id')->on('weeks');
            $table->foreignId('sub_school_id')->references('id')->on('sub_schools');
            $table->text('topic')->nullable();
            $table->text('subtopic')->nullable();
            $table->text('resource_links')->nullable();
            $table->timestamps();

            $table->unique(['subject_id','classes_id','term_id', 'week_id', 'sub_school_id'],"sub_cl_trm_wk_sub_sch_frgn");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scheme_of_works');
    }
}
