<?php

namespace App\Mail;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Payment $payment)
    {
        $this->payment->loadMissing('school');
    }

    public function envelope(): Envelope
    {
        $prefix = $this->payment->status === 'Disetujui'
            ? 'Pembayaran Lunas & Paket Aktif'
            : 'Status Pembayaran Ditolak';

        return new Envelope(
            subject: "{$prefix} ({$this->payment->invoice_number}) — SIP Surat",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-status',
        );
    }
}