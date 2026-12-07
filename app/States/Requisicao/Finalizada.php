<?php

namespace App\States\Requisicao;

class Finalizada extends StatusRequisicao
{
    public static string $name = 'finalizada';

    public function rotulo(): string { return 'Finalizada (Etapa 6)'; }

    public function cor(): string { return 'verde'; }

}
