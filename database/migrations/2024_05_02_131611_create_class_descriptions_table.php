<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClassDescriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_class_descriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_programme_id')->constrained('app_class_programmes')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->string('name');
            $table->enum('status',['inactive', 'active'])->default('inactive');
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
        Schema::dropIfExists('app_class_descriptions');
    }
}
