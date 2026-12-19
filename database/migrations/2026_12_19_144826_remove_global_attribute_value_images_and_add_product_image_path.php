<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('attribute_value_images')) {
            $disk = Storage::disk('public');

            $paths = DB::table('attribute_value_images')
                ->whereNotIn('path', DB::table('product_images')->select('path'))
                ->pluck('path');

            foreach ($paths as $path) {
                if ($disk->exists($path) && ! $disk->delete($path)) {
                    throw new RuntimeException('An attribute value image could not be deleted from storage.');
                }
            }

            Schema::dropIfExists('attribute_value_images');
        }

        if (! Schema::hasColumn('attribute_value_product', 'image_path')) {
            Schema::table('attribute_value_product', function (Blueprint $table) {
                $table->string('image_path')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Deleted legacy image records and files cannot be restored by rolling this migration back.
        if (Schema::hasColumn('attribute_value_product', 'image_path')) {
            Schema::table('attribute_value_product', function (Blueprint $table) {
                $table->dropColumn('image_path');
            });
        }

        if (! Schema::hasTable('attribute_value_images')) {
            Schema::create('attribute_value_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('attribute_value_id')->constrained()->cascadeOnDelete();
                $table->string('path');
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_primary')->default(false);
                $table->timestamps();
                $table->index(['attribute_value_id', 'sort_order']);
            });
        }
    }
};
