<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('mod_name');
            $table->string('parent_id')->nullable();
            $table->string('mod_icon');
            $table->text('mod_links')->nullable();
            $table->text('mod_description');
            $table->enum('is_sidebar', ['YES', 'NO'])->default('NO');
            $table->enum('mod_status', ['active', 'inactive'])->default('active');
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
        Schema::dropIfExists('modules');
    }
}
