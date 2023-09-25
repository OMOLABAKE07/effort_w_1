<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('tenant_name');
            $table->string('tenant_short_name')->unique();
            $table->string('admin_fname');
            $table->string('admin_lname');
            $table->string('admin_email');
            $table->string('admin_phone');
            $table->string('social_link')->nullable();
            $table->enum('status', ['active', 'inactive', 'pending'])->default('pending');
            $table->text('address')->nullable();
            $table->uuid('agent_id')->nullable();
            $table->unsignedBigInteger('session_id')->nullable();;
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');
            $table->json('data')->nullable();
            $table->json('color')->nullable();
            $table->timestamps();
            $table->foreign('agent_id')->references('id')->on('agents');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
}
