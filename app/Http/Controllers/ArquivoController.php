<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Orcamento;
use App\Models\Requisicao;
use Illuminate\Support\Facades\Storage;

class ArquivoController extends Controller
{
    // Arquivo de referência do pedido (Etapa 1)
    public function referencia(Requisicao $requisicao)
    {
        abort_unless($requisicao->arquivo_referencia, 404);

        return Storage::download($requisicao->arquivo_referencia);
    }

    // Orçamento anexado pela equipe ADM (Etapa 3)
    public function orcamento(Orcamento $orcamento)
    {
        return Storage::download($orcamento->arquivo);
    }

    // Documentos da compra (Etapa 5)
    public function compra(Compra $compra, string $tipo)
    {
        $campos = ['requisicao-despesa', 'nota-fiscal'];
        abort_unless(in_array($tipo, $campos, true), 404);

        $campo = 'arquivo_' . str_replace('-', '_', $tipo);
        abort_unless($compra->{$campo}, 404);

        return Storage::download($compra->{$campo});
    }
}
