<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppSchemeOfWorks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_scheme_of_works', function (Blueprint $table) {
            $table->id();
            $table->string('subject_code');
            $table->string('class_type');
            $table->string('class_name');
            $table->integer('term');
            $table->integer('wk_id');
            $table->text('topic');
            $table->longText('subtopic')->nullable();
            $table->text('resource_links')->nullable();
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
        Schema::dropIfExists('app_scheme_of_works');
    }
}
