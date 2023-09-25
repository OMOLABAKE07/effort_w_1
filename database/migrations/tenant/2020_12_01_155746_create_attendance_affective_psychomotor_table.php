<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttendanceAffectivePsychomotorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('attendance_affective_psychomotor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('student_registrations');
            $table->foreignId('week_term_id')->constrained('week_terms');
            $table->json('affective')->nullable();
            $table->json('psychomotor')->nullable();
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
        Schema::dropIfExists('attendance_affective_psychomotor');
    }
}
