<?php

namespace App\States\Requisicao;

class AguardandoAutorizacao extends StatusRequisicao
{
    public static string $name = 'aguardando_autorizacao';

    public function rotulo(): string { return 'Aguardando autorização (Etapa 4)'; }
    public function cor(): string { return 'roxo'; }
}


