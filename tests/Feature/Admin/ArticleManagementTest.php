<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\MediaAsset;
use App\Models\User;
use App\Services\MediaLibraryService;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ArticleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_articles_can_be_created_searched_updated_and_deleted_with_a_media_image(): void
    {
        Storage::fake('public');
        $imagePath = 'media/article-cover.jpg';
        Storage::disk('public')->put($imagePath, 'fake image data');
        MediaAsset::query()->create([
            'name' => 'article-cover.jpg',
            'path' => $imagePath,
            'checksum' => hash('sha256', 'fake image data'),
            'mime_type' => 'image/jpeg',
            'size_bytes' => strlen('fake image data'),
        ]);
        $this->assertTrue(Role::findByName('Super Admin', 'web')->hasPermissionTo('articles.view'));
        $admin = $this->adminWithPermissions(['articles.view', 'articles.create', 'articles.edit', 'articles.delete']);

        $this->actingAs($admin)
            ->get(route('admin.articles.index'))
            ->assertOk()
            ->assertSee('Add article');
        $this->actingAs($admin)
            ->get(route('admin.articles.create'))
            ->assertOk()
            ->assertSee('Create article')
            ->assertSee('Article image (optional)');

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'A Bangladesh Style Guide',
            'slug' => 'bangladesh-style-guide',
            'description' => 'Everyday ideas for your wardrobe.',
            'image' => $imagePath,
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::query()->where('slug', 'bangladesh-style-guide')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.articles.index', ['search' => 'Bangladesh']))
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee(route('admin.articles.show', $article))
            ->assertSee(route('admin.articles.edit', $article));
        $this->actingAs($admin)->get(route('admin.articles.show', $article))
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee($article->description);
        $this->actingAs($admin)->get(route('admin.articles.edit', $article))
            ->assertOk()
            ->assertSee('Save changes')
            ->assertSee('Article image (optional)');

        $this->actingAs($admin)->put(route('admin.articles.update', $article), [
            'title' => 'Updated Style Guide',
            'slug' => 'updated-style-guide',
            'description' => 'Updated article copy.',
            'image' => $imagePath,
        ])->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        $this->assertSame('Updated Style Guide', $article->title);
        $this->assertSame('Updated article copy.', $article->description);
        $this->assertTrue(app(MediaLibraryService::class)->isReferenced($imagePath));

        $this->actingAs($admin)->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));
        $this->assertModelMissing($article);
        $this->assertFalse(app(MediaLibraryService::class)->isReferenced($imagePath));
    }

    public function test_article_actions_require_their_matching_permissions(): void
    {
        $admin = $this->adminWithPermissions(['articles.view']);
        $article = Article::query()->create([
            'title' => 'Permission test',
            'slug' => 'permission-test',
            'description' => 'Article content.',
        ]);

        $this->actingAs($admin)->get(route('admin.articles.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.articles.show', $article))->assertOk();
        $this->actingAs($admin)->get(route('admin.articles.create'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.articles.edit', $article))->assertForbidden();
        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Another article',
            'slug' => 'another-article',
            'description' => 'Content.',
        ])->assertForbidden();
        $this->actingAs($admin)->put(route('admin.articles.update', $article), [
            'title' => 'Changed',
            'slug' => 'changed',
            'description' => 'Changed content.',
        ])->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.articles.destroy', $article))->assertForbidden();
    }

    public function test_article_images_must_be_selected_from_the_media_library(): void
    {
        $admin = $this->adminWithPermissions(['articles.create']);

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Invalid image article',
            'slug' => 'invalid-image-article',
            'description' => 'Content.',
            'image' => 'media/not-in-library.jpg',
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('articles', ['slug' => 'invalid-image-article']);
    }

    public function test_article_seeder_creates_ten_articles_without_duplicates_on_rerun(): void
    {
        $this->seed(ArticleSeeder::class);

        $this->assertDatabaseCount('articles', 10);

        $this->seed(ArticleSeeder::class);

        $this->assertDatabaseCount('articles', 10);
    }

    public function test_storefront_articles_can_be_searched_and_read_as_detail_pages(): void
    {
        $article = Article::query()->create([
            'title' => 'What to Wear for Eid',
            'slug' => 'what-to-wear-for-eid',
            'description' => 'Comfortable ideas for Eid visits in Bangladesh.',
        ]);
        Article::query()->create([
            'title' => 'Everyday Cotton Care',
            'slug' => 'everyday-cotton-care',
            'description' => 'Simple tips for caring for cotton clothes.',
        ]);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee(route('articles.show', ['article' => $article->slug]));
        $this->get(route('articles.index', ['q' => 'Eid']))
            ->assertOk()
            ->assertSee($article->title)
            ->assertDontSee('Everyday Cotton Care');
        $this->get(route('articles.show', ['article' => $article->slug]))
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee($article->description)
            ->assertSee('More from the journal');
        $this->get(route('articles.show', ['article' => 'missing-article']))->assertNotFound();
    }

    /**
     * @param  array<int, string>  $permissions
     */
    private function adminWithPermissions(array $permissions): User
    {
        $role = Role::query()->create([
            'name' => 'Article Manager '.uniqid(),
            'guard_name' => 'web',
        ]);
        $role->givePermissionTo($permissions);

        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($role);

        return $admin;
    }
}
