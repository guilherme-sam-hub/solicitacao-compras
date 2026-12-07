<?php

namespace App\Mail;

use App\Models\Requisicao;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CompraExecutada extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Requisicao $requisicao) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Compra executada — solicitação nº '.$this->requisicao->id,
        );
    }

    public function content(): Content
    {
        // A propriedade pública $requisicao já fica disponível na view
        return new Content(view: 'emails.compra-executada');
    }
}
