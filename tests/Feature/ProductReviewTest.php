<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use App\Notifications\ProductReviewSubmittedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ProductReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_submit_one_review_and_edit_it_pending_approval(): void
    {
        Notification::fake();
        $customer = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole('Super Admin');
        $product = Product::factory()->create();

        $this->actingAs($customer)
            ->post(route('products.reviews.store', $product->slug), [
                'rating' => 5,
                'note' => 'Excellent quality.',
            ])
            ->assertRedirect(route('products.show', $product->slug))
            ->assertSessionHas('success');

        $review = ProductReview::query()->sole();
        $this->assertSame('pending', $review->status);
        $this->assertSame(5, $review->rating);
        Notification::assertSentTo($admin, ProductReviewSubmittedNotification::class);

        $this->actingAs($customer)
            ->post(route('products.reviews.store', $product->slug), [
                'rating' => 4,
            ])
            ->assertSessionHas('error');
        $this->assertDatabaseCount('product_reviews', 1);

        $this->actingAs($admin)
            ->patch(route('admin.reviews.status', $review), ['status' => 'approved'])
            ->assertRedirect(route('admin.reviews.index', ['status' => 'approved']));
        $this->assertSame('approved', $review->fresh()->status);

        $this->actingAs($customer)
            ->put(route('products.reviews.update', [$product->slug, $review]), [
                'rating' => 4,
                'note' => 'Updated after another wear.',
            ])
            ->assertSessionHas('success');

        $this->assertSame('pending', $review->fresh()->status);
        $this->assertSame('Updated after another wear.', $review->fresh()->note);
        $this->assertDatabaseCount('product_reviews', 1);
    }

    public function test_empty_review_is_rejected(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($customer)
            ->post(route('products.reviews.store', $product->slug), [])
            ->assertSessionHasErrors('note');

        $this->assertDatabaseCount('product_reviews', 0);
    }
}
