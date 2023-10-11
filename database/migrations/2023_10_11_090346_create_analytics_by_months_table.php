<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnalyticsByMonthsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('analytics_by_months', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id');
            $table->string('sub_school_name');
            $table->enum('user_type', ['student', 'staff', 'parent'])->nullable();
            $table->foreignId('month_id')->constrained('months');
            $table->bigInteger('total_count')->default(0);
            $table->string('year')->nullable();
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
        Schema::dropIfExists('analytics_by_months');
    }
}
