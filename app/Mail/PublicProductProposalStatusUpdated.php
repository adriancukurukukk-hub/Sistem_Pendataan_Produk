<?php

namespace App\Mail;

use App\Models\PublicProductProposal;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PublicProductProposalStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PublicProductProposal $proposal) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Hasil pengajuan produk: '.$this->proposal->product_name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.public-product-proposal-status-updated');
    }

    /** @return array<int, Attachment> */
    public function attachments(): array
    {
        if (blank($this->proposal->result_attachment_path)) {
            return [];
        }

        return [
            Attachment::fromStorageDisk('local', $this->proposal->result_attachment_path)
                ->as($this->proposal->result_attachment_name ?: basename($this->proposal->result_attachment_path)),
        ];
    }
}
