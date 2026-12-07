<?php

namespace App\Mail;

use App\Models\Requisicao;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificarAcaoRequisicao extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Requisicao $requisicao,
        public string $mensagem,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Atualização da requisição nº '.$this->requisicao->id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notificar-acao',
            with: [
                'requisicao' => $this->requisicao,
                'mensagem' => $this->mensagem,
            ],
        );
    }
}
