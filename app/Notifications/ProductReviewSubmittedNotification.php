<?php

namespace App\Notifications;

use App\Models\ProductReview;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProductReviewSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public ProductReview $review,
        public bool $isUpdate = false,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $verb = $this->isUpdate ? 'updated a review for' : 'submitted a review for';

        return [
            'title' => $this->isUpdate ? 'Product review updated' : 'New product review',
            'message' => "{$this->review->user->name} {$verb} {$this->review->product->name}.",
            'url' => route('admin.reviews.index', ['status' => 'pending']),
        ];
    }
}
