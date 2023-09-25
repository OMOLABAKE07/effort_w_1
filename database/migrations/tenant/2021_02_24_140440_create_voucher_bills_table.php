<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVoucherBillsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('voucher_bills', function (Blueprint $table) {
            $table->id();
            $table->string('purpose');
            $table->integer('amount');
            $table->enum('status', ['active', 'inactive'])->default('active');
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
        Schema::dropIfExists('voucher_bills');
    }
}
