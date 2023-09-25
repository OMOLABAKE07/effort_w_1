<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHomeworksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('homeworks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('homework_cat_id')->references('id')->on('homework_categories');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->uuid('created_by');
            $table->foreign('created_by')->references('id')->on('users');
            $table->date('closing_date');
            $table->enum('applicable_to', ['prospective', 'returning', 'staff']);
            $table->json('applicable_data');
            $table->enum('view_report', ['yes', 'no'])->default('yes');
            $table->enum('status', ['active', 'inactive'])->default('inactive');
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
        Schema::dropIfExists('homeworks');
    }
}
