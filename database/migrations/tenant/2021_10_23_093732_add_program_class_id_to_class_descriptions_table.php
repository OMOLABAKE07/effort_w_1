<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProgramClassIdToClassDescriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('class_descriptions', function (Blueprint $table) {
            // $table->unsignedBigInteger('class_id')->nullable()->change();
            // $table->foreignId('program_class_id')->nullable()->references('id')->on('program_class');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('class_descriptions', function (Blueprint $table) {
            //
        });
    }
}
