<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('sch_name');
            $table->string('sch_title');
            $table->string('sch_email');
            $table->string('sch_phone');
            $table->string('sch_address');
            $table->enum('sch_type', ['public', 'private'])->nullable();
            $table->string('image')->default('https://res.cloudinary.com/crownbirthltd/image/upload/v1599057666/apz3kazpl7nkzfnz21sr.jpg');
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');
            $table->text('country')->nullable();
            $table->text('incorp_at')->nullable();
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
        Schema::dropIfExists('schools');
    }
}
