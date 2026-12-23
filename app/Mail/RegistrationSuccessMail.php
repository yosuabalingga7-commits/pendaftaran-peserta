<?php

namespace App\Mail;

use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class RegistrationSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    public $registration;

    /**
     * Create a new message instance.
     */
    public function __construct(Registration $registration)
    {
        $this->registration = $registration;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pendaftaran Berhasil - ' . $this->registration->kode_registrasi,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.registration-success',
        );
    }

    /**
     * Get the attachments for the message.
     * Otomatis melampirkan file PDF bukti pendaftaran.
     */
    public function attachments(): array
    {
        // Generate PDF dari view yang sudah kita buat sebelumnya
        $pdf = Pdf::loadView('pdf.bukti-pendaftaran', ['registration' => $this->registration])
            ->setPaper('A4', 'portrait');

        return [
            Attachment::fromData(fn () => $pdf->output(), 'Bukti-Pendaftaran-' . $this->registration->kode_registrasi . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}