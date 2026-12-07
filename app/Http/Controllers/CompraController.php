<?php

namespace App\Http\Controllers;

use App\Models\Requisicao;
use App\States\Requisicao\EmCompra;
use App\States\Requisicao\Finalizada;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CompraController extends Controller
{
    // Etapa 5 — registro do processo de compra pela equipe ADM
    public function store(Request $request, Requisicao $requisicao): RedirectResponse
    {
        abort_unless($requisicao->status->equals(EmCompra::class), 422,
            'Esta solicitação não está em processo de compra.');

        abort_if($requisicao->compra()->exists(), 422,
            'A compra desta solicitação já foi registrada.');

        // Valida os documentos da compra; a nota fiscal é opcional.
        $dados = $request->validate([
            'arquivo_requisicao_despesa' => ['required', 'file', 'max:10240'],
            'arquivo_nota_fiscal' => ['nullable', 'file', 'max:10240'],
        ]);

        // Grava o arquivo no disco privado
        $dados['arquivo_requisicao_despesa'] = $request->file('arquivo_requisicao_despesa')
            ->store("compras/{$requisicao->id}", 'local');

        if ($request->hasFile('arquivo_nota_fiscal')) {
            $dados['arquivo_nota_fiscal'] = $request->file('arquivo_nota_fiscal')
                ->store("compras/{$requisicao->id}", 'local');
        }

        // Cria o registro da compra vinculado à requisição
        $requisicao->compra()->create($dados);

        return back()->with('sucesso',
            'Compra registrada — solicitação pronta para a baixa.');
    }

    public function updateNotaFiscal(Request $request, Requisicao $requisicao): RedirectResponse
    {
        abort_unless(
            $requisicao->status->equals(EmCompra::class)
                || $requisicao->status->equals(Finalizada::class),
            422,
            'A nota fiscal só pode ser atualizada após o registro da compra.'
        );

        $compra = $requisicao->compra;
        abort_unless($compra, 422, 'Registre a compra antes de anexar a nota fiscal.');

        $dados = $request->validate([
            'arquivo_nota_fiscal' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $dados['arquivo_nota_fiscal'] = $request->file('arquivo_nota_fiscal')
            ->store("compras/{$requisicao->id}", 'local');

        $compra->update($dados);

        return back()->with('sucesso', 'Nota fiscal atualizada com sucesso.');
    }
}
