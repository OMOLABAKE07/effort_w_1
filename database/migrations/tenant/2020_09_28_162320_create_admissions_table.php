<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('adm_admissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programme_id')->constrained('programmes');
            $table->foreignId('session_id')->constrained('sessions');
            $table->foreignId('curriculum_id')->constrained('curriculums');
            $table->enum('status', ['active','inactive'])->default('active');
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
        Schema::dropIfExists('adm_admissions');
    }
}
