<?php

namespace App\States\Requisicao;

class EmCotacao extends StatusRequisicao
{
    public static string $name = 'em_cotacao';

    public function rotulo(): string { return 'Em cotação (Etapa 3)'; }

    public function cor(): string { return 'azul'; }

}
