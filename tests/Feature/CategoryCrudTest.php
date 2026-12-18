<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_read_categories_with_optional_fields_omitted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Categories');

        $this->actingAs($admin)
            ->get(route('admin.categories.create'))
            ->assertOk()
            ->assertSee('Add category');

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'title' => 'New Arrivals',
                'slug' => 'new-arrivals',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('slug', 'new-arrivals')->firstOrFail();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'title' => 'New Arrivals',
            'image' => null,
            'note' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.categories.show', $category))
            ->assertOk()
            ->assertSee('New Arrivals')
            ->assertSee('new-arrivals');

        $this->actingAs($admin)
            ->get(route('admin.categories.edit', $category))
            ->assertOk()
            ->assertSee('Edit category');
    }

    public function test_admin_can_upload_replace_and_delete_a_category_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $originalImage = UploadedFile::fake()->image('original.jpg');
        $originalImagePath = $originalImage->store('categories', 'public');
        $category = Category::factory()->create(['image' => $originalImagePath]);

        Storage::disk('public')->assertExists($originalImagePath);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'title' => $category->title,
                'slug' => $category->slug,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertSame($originalImagePath, $category->image);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'title' => $category->title,
                'slug' => $category->slug,
                'image' => UploadedFile::fake()->image('replacement.jpg'),
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertNotSame($originalImagePath, $category->image);
        Storage::disk('public')->assertMissing($originalImagePath);
        Storage::disk('public')->assertExists($category->image);

        $imagePath = $category->image;

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_category_slug_must_be_unique(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Category::factory()->create(['slug' => 'clothing']);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'title' => 'Clothing',
                'slug' => 'clothing',
            ])
            ->assertSessionHasErrors('slug');
    }

    public function test_non_admin_cannot_manage_categories(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.categories.index'))
            ->assertForbidden();
    }
}
