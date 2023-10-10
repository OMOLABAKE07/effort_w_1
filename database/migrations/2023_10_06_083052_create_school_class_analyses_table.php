<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolClassAnalysesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('school_class_analyses', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id');
            $table->string('sub_school_name');
            $table->enum('user_type', ['student', 'teacher', 'parent', 'admin'])->nullable();
            $table->bigInteger('pre_pry')->default(0);
            $table->bigInteger('pry')->default(0);
            $table->bigInteger('jss')->default(0);
            $table->bigInteger('sss')->default(0);
            $table->bigInteger('total_students')->default(0);
            $table->string('session_id')->nullable();
            $table->string('term_id')->nullable();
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
        Schema::dropIfExists('school_class_analyses');
    }
}
