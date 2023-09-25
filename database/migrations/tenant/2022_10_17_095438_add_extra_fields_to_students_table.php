<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraFieldsToStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string("birth_cert_no")->nullable();
            $table->foreignId('lga_of_birth_id')->nullable()->constrained('state_lgas');
            $table->enum('physically_challenged', ['yes', 'no'])->default('no');
            $table->json('challenges_value')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn("birth_cert_no");
            $table->dropColumn('lga_of_birth_id');
            $table->dropColumn('physically_challenged');
            $table->dropColumn('challenges_value');
        });
    }
}
