<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataUpdatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_updates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('userid')->nullable();
            $table->string('fname');
            $table->string('lname');
            $table->string('mname')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->enum('sex', ['male', 'female'])->nullable();
            $table->date('dob')->nullable();
            $table->string('image')->nullable();
            $table->text('address')->nullable();
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');
            // $table->string('password');
            $table->enum('religion', ['Islam', 'Christianity', 'Traditional', 'others'])->nullable();
            $table->enum('has_paid', ['yes', 'no'])->default('no');
            $table->enum('synced', ['yes', 'no'])->default('no');
            $table->enum('ogsera_status', ['processing', 'approved', 'declined'])->nullable();
            $table->enum('expunged', ['yes', 'no'])->default('no');
            $table->string('class_name')->nullable();
            $table->string('class_programme_id')->nullable();
            $table->string('declination_message')->nullable();
            $table->json('initial_data')->nullable();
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
        Schema::dropIfExists('data_updates');
    }
}
