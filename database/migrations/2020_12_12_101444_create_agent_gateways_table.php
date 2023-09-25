<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgentGatewaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('agent_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('agent_id');
            $table->foreign('agent_id')->references('id')->on('agents')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('gateway_id')->constrained(); 
            $table->string('gateway_merchant_id')->nullable();
            $table->string('gateway_public_key')->nullable();
            $table->string('gateway_private_key')->nullable();
            $table->string('currency')->nullable();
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
        Schema::dropIfExists('agent_gateways');
    }
}
