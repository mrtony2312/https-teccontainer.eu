<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptUploadedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order, public string $receiptPath)
    {
        $this->order->loadMissing('items');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Justificante de transferencia recibido: {$this->order->order_number}",
            replyTo: [$this->order->billing_email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.payment-receipt-uploaded',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromStorageDisk('local', $this->receiptPath)
                ->as($this->order->order_number.'-justificante.'.pathinfo($this->receiptPath, PATHINFO_EXTENSION)),
        ];
    }
}
