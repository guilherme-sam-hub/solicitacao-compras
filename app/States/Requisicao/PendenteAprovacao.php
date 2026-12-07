<?php

namespace App\States\Requisicao;


class PendenteAprovacao extends StatusRequisicao
{
    public static string $name = 'pendente_aprovacao';

    public function rotulo(): string
    {
        return 'Aguardando aprovação (Etapa 2)';
    }

    public function cor(): string
    {
        return 'amarelo';
    }
}
