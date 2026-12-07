<?php

namespace App\States\Requisicao;

class Rejeitada extends StatusRequisicao
{
    public static string $name = 'rejeitada';

    public function rotulo(): string { return 'Rejeitada'; }

    public function cor(): string { return 'vermelho'; }
}
