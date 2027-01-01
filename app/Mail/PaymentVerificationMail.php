<?php

namespace App\Mail;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Payment $payment)
    {
        $this->payment->loadMissing('school');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Verifikasi Pembayaran ' . $this->payment->invoice_number . ' — SIP Surat',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-verification',
            with: [
                'verifyUrl' => route('payments.verifyEmail', $this->payment->verification_token),
            ],
        );
    }
}