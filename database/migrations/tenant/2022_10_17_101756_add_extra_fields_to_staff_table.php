<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraFieldsToStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->date('date_of_first_appointment')->nullable();
            $table->foreignId('employment_status_id')->nullable();
            $table->foreignId('specialization_id')->nullable();
            $table->foreignId('grade_id')->nullable();
            $table->foreignId('major_subject_id')->nullable()->constrained('subjects');
            $table->foreignId('minor_subject_id')->nullable()->constrained('subjects');

            $table->date('date_posted_to_school')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn('date_of_first_appointment');
            $table->dropColumn('employment_status_id');
            $table->dropColumn('specialization_id');
            $table->dropColumn('grade_id');
            $table->dropColumn('major_subject_id');
            $table->dropColumn('minor_subject_id');
            $table->dropColumn('date_posted_to_school');
        });
    }
}
