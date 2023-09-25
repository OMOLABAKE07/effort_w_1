<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModuleChildrenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('module_children', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained(); 
            $table->string('child_name');
            $table->text('child_links');
            $table->text('child_description');
            $table->enum('is_sidebar', ['YES', 'NO'])->default('NO');
            $table->enum('child_status', ['active', 'inactive'])->default('active');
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
        Schema::dropIfExists('module_children');
    }
}
