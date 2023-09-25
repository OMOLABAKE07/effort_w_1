<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhetSimulationLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('phet_simulation_links', function (Blueprint $table) {
            $table->id();
            $table->string('sub_topic');
            $table->string('link');
            $table->foreignId('phet_topic_id')->constrained("phet_topics");
            $table->enum('status', ['active', 'inactive']);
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
        Schema::dropIfExists('phet_simulation_links');
    }
}
