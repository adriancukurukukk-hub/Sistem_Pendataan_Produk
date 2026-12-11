<?php

namespace App\Notifications;

use App\Models\ProductSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProductSubmissionNotification extends Notification
{
    use Queueable;

    public function __construct(public ProductSubmission $submission, public string $message) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'submission_id' => $this->submission->getKey(),
            'number' => $this->submission->number,
            'product_name' => $this->submission->name,
            'status' => $this->submission->status,
            'message' => $this->message,
            'url' => route('pages.product-submissions.show', $this->submission, false),
        ];
    }
}
