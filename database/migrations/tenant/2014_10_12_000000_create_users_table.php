<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('user_id')->unique()->nullable();
            $table->string('fname');
            $table->string('lname');
            $table->string('mname')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('phone')->unique()->nullable();
            $table->enum('sex', ['male', 'female'])->nullable();
            $table->date('dob')->nullable();
            $table->string('image')->nullable();
            $table->text('address')->nullable();
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('religion', ['Islam', 'Christianity', 'Traditional', 'others'])->nullable();
            $table->rememberToken();
            $table->enum('is_admin', ['1', '2'])->nullable();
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
        Schema::dropIfExists('users');
    }
}
