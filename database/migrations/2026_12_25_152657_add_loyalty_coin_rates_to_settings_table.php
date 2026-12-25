<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->decimal('coin_earning_purchase_amount', 10, 2)->default(100)->after('google_maps_url');
            $table->unsignedInteger('coin_earning_coins')->default(10)->after('coin_earning_purchase_amount');
            $table->unsignedInteger('coin_redemption_coins')->default(10)->after('coin_earning_coins');
            $table->decimal('coin_redemption_amount', 10, 2)->default(1)->after('coin_redemption_coins');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'coin_earning_purchase_amount',
                'coin_earning_coins',
                'coin_redemption_coins',
                'coin_redemption_amount',
            ]);
        });
    }
};
