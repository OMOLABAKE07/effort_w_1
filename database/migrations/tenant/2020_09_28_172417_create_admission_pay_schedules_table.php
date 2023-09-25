<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmissionPaySchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('adm_pay_schedules', function (Blueprint $table) {
            $table->id();
            $table->integer('payment_schedule_id');
            $table->foreignId('admission_batch_id')->constrained('adm_admission_batches');
            $table->enum('pay_stage', ['0','1'])->default('0');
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
        Schema::dropIfExists('adm_pay_schedules');
    }
}
