<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnGoogle2faEnableToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('google2fa_enable', ['no', 'yes'])->default('no')->nullable();
            $table->enum('google2fa_verified', ['no', 'yes'])->default('no')->nullable();
            $table->string('google2fa_secret')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('google2fa_enable');
            $table->dropColumn('google2fa_verified');
            $table->dropColumn('google2fa_secret');
        });
    }
}
