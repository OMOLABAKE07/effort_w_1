<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateForumChatsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('forum_chats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('chatable_id');
            $table->string('chatable_type');
            $table->uuid('sender_id');
            $table->foreign('sender_id')->references('id')->on('users');
            $table->json('message')->nullable();
            $table->text('reply_to')->nullable();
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
        Schema::dropIfExists('forum_chats');
    }
}
