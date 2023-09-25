<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEnableSyncButtonToAppSessiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_sessions', function (Blueprint $table) {
            
            $table->enum('enable_sync_button', ['yes', 'no'])->after('is_current')->default('yes');
                
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('app_sessios', function (Blueprint $table) {
            //
        });
    }
}
