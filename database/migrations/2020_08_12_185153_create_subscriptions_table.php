<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id');
            $table->integer('sub_school_id');
            $table->foreignId('session_id')->constrained('app_sessions');
            $table->foreignId('term_id')->constrained('app_terms');
            $table->foreignId('plan_id')->constrained('plans');
            $table->integer('discount');
            $table->enum('status', ['active','pending','expired'])->default('expired');
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subscriptions');
    }
}
