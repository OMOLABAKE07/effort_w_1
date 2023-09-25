<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubSchoolsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sub_schools', function (Blueprint $table) {
            $table->id();
            $table->string('sub_sch_name')->unique()->nullable();
            $table->string('sub_sch_title')->unique()->nullable();
            $table->string('sub_sch_email')->nullable();
            $table->string('sub_sch_phone')->nullable();
            $table->string('sub_sch_address')->nullable();
            $table->string('image')->default('https://res.cloudinary.com/crownbirthltd/image/upload/v1599057666/apz3kazpl7nkzfnz21sr.jpg');
            $table->enum('sub_sch_type', ['1', '2', '3', '4'])->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');
            $table->foreignId('school_id')->references('id')->on('schools');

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
        Schema::dropIfExists('sub_schools');
    }
}
