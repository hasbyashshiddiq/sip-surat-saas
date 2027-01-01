<?php

namespace App\Mail;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentAdminNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Payment $payment)
    {
        $this->payment->loadMissing('school');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Perlu Verifikasi] Pembayaran Baru ' . ($this->payment->school?->name ?? '') . ' — ' . $this->payment->invoice_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-admin-notification',
            with: [
                'adminUrl' => route('superadmin.payments.index', ['q' => $this->payment->invoice_number]),
            ],
        );
    }
}