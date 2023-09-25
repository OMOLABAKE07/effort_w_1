<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProspectivesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('adm_prospectives', function (Blueprint $table) {

            $table->uuid('user_id')->primary();
            $table->string('form_number');
            $table->foreignId('admission_batch_id')->constrained('adm_admission_batches');
            $table->foreignId('intending_class_id')->constrained('classes')->nullable();
            $table->foreignId('intending_programme_id')->constrained('programmes')->nullable();
            $table->foreignId('study_mode_id')->constrained('studymodes');
            $table->integer('entrance_exam_score')->nullable();
            $table->string('prev_school_name')->nullable();
            $table->text('prev_school_address')->nullable();
            $table->enum('form_submit', ['yes','no'])->default('no');
            $table->enum('accept_admission_offer', ['yes','no'])->default('no');
            $table->foreignId('admitted_class_id')->constrained('classes')->nullable();
            $table->foreignId('admitted_class_description_id')->constrained('class_descriptions')->nullable();
            $table->foreignId('admitted_programme_id')->constrained('programmes')->nullable();
            $table->enum('admission_status', ['pending','admitted' , 'declined'])->default('pending');
            $table->uuid('treated_by')->nullable();
            $table->dateTime('date_treated')->nullable();
            $table->foreignId('sub_school_id')->constrained('sub_schools');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('treated_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('adm_prospectives');
    }
}
