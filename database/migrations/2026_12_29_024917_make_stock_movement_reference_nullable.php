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
        Schema::table('stock_movements', function (Blueprint $table): void {
            $table->string('reference_type')->nullable()->change();
            $table->unsignedBigInteger('reference_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('stock_movements')
            ->whereNull('reference_type')
            ->orWhereNull('reference_id')
            ->exists()) {
            throw new RuntimeException('Cannot make stock movement references required while unreferenced adjustments exist.');
        }

        Schema::table('stock_movements', function (Blueprint $table): void {
            $table->string('reference_type')->nullable(false)->change();
            $table->unsignedBigInteger('reference_id')->nullable(false)->change();
        });
    }
};
