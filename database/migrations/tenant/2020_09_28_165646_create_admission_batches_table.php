<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmissionBatchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('adm_admission_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id')->constrained('adm_admissions');
            $table->string('batchname');
            $table->longText('admission_instruction')->nullable();
            $table->longText('admission_letter')->nullable();
            $table->enum('use_assessment', ['yes','no'])->default('no');
            $table->string('assessment_id')->nullable();
            $table->integer('assessment_passmark')->nullable();
            $table->enum('require_payment', ['yes','no'])->default('no');
            $table->integer('penalty_fee')->nullable();
            $table->enum('status', ['open','close'])->default('open');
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
        Schema::dropIfExists('adm_admission_batches');
    }
}
