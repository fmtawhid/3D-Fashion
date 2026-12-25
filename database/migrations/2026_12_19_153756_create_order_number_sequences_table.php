<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_number_sequences', function (Blueprint $table) {
            $table->string('name')->primary();
            $table->unsignedBigInteger('last_number');
        });

        $lastNumber = 1000;

        foreach (DB::table('orders')->where('order_number', 'like', 'OD%')->pluck('order_number') as $orderNumber) {
            if (preg_match('/^OD(\d{4,})$/', $orderNumber, $matches) === 1) {
                $lastNumber = max($lastNumber, (int) $matches[1]);
            }
        }

        DB::table('order_number_sequences')->insert([
            'name' => 'orders',
            'last_number' => $lastNumber,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_number_sequences');
    }
};
