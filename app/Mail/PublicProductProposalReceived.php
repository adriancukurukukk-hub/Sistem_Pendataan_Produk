<?php

namespace App\Mail;

use App\Models\PublicProductProposal;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PublicProductProposalReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PublicProductProposal $proposal) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Pengajuan produk baru: '.$this->proposal->product_name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.public-product-proposal-received');
    }

    /** @return array<int, Attachment> */
    public function attachments(): array
    {
        if (blank($this->proposal->attachment_path)) {
            return [];
        }

        return [
            Attachment::fromStorageDisk('local', $this->proposal->attachment_path)
                ->as($this->proposal->attachment_name ?: basename($this->proposal->attachment_path)),
        ];
    }
}
