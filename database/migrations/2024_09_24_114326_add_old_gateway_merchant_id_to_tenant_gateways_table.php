<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOldGatewayMerchantIdToTenantGatewaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tenant_gateways', function (Blueprint $table) {
            $table->string('old_gateway_merchant_id')->nullable()->after('gateway_merchant_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tenant_gateway', function (Blueprint $table) {
            //
        });
    }
}
