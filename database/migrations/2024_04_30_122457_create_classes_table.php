<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClassesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained('app_divisions')->onUpdate('cascade')->onDelete('restrict');
            $table->string('name');
            $table->enum('status',['inactive', 'active'])->default('inactive');
            $table->string('school_type_code')->nullable();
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
        Schema::dropIfExists('app_classes');
    }
}
