<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_templates', function (Blueprint $table) {
            $table->id();
            $table->enum('result_sample',['Sample 1','Sample 2','Sample 3','Sample 4','Sample 5'])->default('Sample 1');
            $table->foreignId('sub_school_id')->constrained('sub_schools');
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
        Schema::dropIfExists('result_templates');
    }
}
