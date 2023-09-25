<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNappsTransactionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('napps_transaction', function (Blueprint $table) {
            $table->string('trans_id')->primary();
            $table->string('tenant_id');
            $table->double('amount');
            $table->enum('status', ['approved', 'pending', 'declined', 'reversed', 'refund'])->default('pending');
            $table->timestamp('trans_date')->default(Carbon::now());
            $table->json('raw_json')->nullable();
            $table->json('trans_response')->nullable();
            $table->foreign('tenant_id')->references('id')->on('tenants');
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
        Schema::dropIfExists('napps_transaction');
    }
}
