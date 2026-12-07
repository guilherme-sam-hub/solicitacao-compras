<?php

namespace App\States\Requisicao;

class EmCompra extends StatusRequisicao
{
    public static string $name = 'em_compra';

    public function rotulo(): string { return 'Em processo de compra (Etapa 5)'; }

    public function cor(): string { return 'laranja'; }

}
