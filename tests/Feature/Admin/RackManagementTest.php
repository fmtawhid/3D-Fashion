<?php

namespace Tests\Feature\Admin;

use App\Models\MediaAsset;
use App\Models\Product;
use App\Models\Rack;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RackManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_racks_with_product_and_media_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole('Super Admin');
        $product = Product::factory()->create();
        $firstImage = $this->createMediaImage('racks/first.jpg');
        $secondImage = $this->createMediaImage('racks/second.jpg');

        $this->actingAs($admin)
            ->get(route('admin.racks.create'))
            ->assertOk()
            ->assertSee('Choose a product')
            ->assertSee('Image 1 (optional)')
            ->assertSee('Image 2 (optional)');

        $this->actingAs($admin)
            ->post(route('admin.racks.store'), [
                'name' => 'Front display',
                'product_id' => $product->id,
                'image_one' => $firstImage,
                'image_two' => $firstImage,
            ])
            ->assertSessionHasErrors('image_two');

        $this->assertDatabaseCount('racks', 0);

        $this->actingAs($admin)
            ->post(route('admin.racks.store'), [
                'name' => 'Front display',
                'product_id' => $product->id,
                'image_one' => $firstImage,
                'image_two' => $secondImage,
            ])
            ->assertRedirect();

        $rack = Rack::query()->firstOrFail();
        $this->assertSame($product->id, $rack->product->id);
        $this->assertSame($firstImage, $rack->image_one);
        $this->assertSame($secondImage, $rack->image_two);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertSessionHas('error');
        $this->assertModelExists($product);

        $this->actingAs($admin)
            ->put(route('admin.racks.update', $rack), [
                'name' => 'Updated display',
                'product_id' => $product->id,
                'image_one' => $secondImage,
                'image_two' => null,
            ])
            ->assertRedirect();
        $this->assertSame('Updated display', $rack->refresh()->name);

        $this->actingAs($admin)
            ->delete(route('admin.racks.destroy', $rack))
            ->assertRedirect(route('admin.racks.index'));
        $this->assertModelMissing($rack);
    }

    private function createMediaImage(string $path): string
    {
        $contents = 'fake image '.$path;
        Storage::disk('public')->put($path, $contents);

        MediaAsset::query()->create([
            'name' => basename($path),
            'path' => $path,
            'checksum' => hash('sha256', $contents),
            'mime_type' => 'image/jpeg',
            'size_bytes' => strlen($contents),
        ]);

        return $path;
    }
}
