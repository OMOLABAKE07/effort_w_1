<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('lname');
            $table->string('fname');
            $table->string('mname')->nullable();
            $table->string('image')->nullable();
            $table->string('org_name');
            $table->string('phone')->unique();
            $table->text('address')->nullable();
            $table->string('bank_name');
            $table->string('account_name');
            $table->string('account_no')->unique();
            $table->enum('account_type', ['savings', 'current'])->nullable();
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
        Schema::dropIfExists('vendors');
    }
}
