<?php

namespace App\Http\Controllers;

use App\Mail\NotificarAcaoRequisicao;
use App\Models\Requisicao;
use App\Models\User;
use App\States\Requisicao\AguardandoAutorizacao;
use App\States\Requisicao\EmCotacao;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrcamentoController extends Controller
{
    // Etapa 3 — anexar um dos três orçamentos
    public function store(Request $request, Requisicao $requisicao): RedirectResponse
    {
        abort_unless($requisicao->status->equals(EmCotacao::class), 422,
            'A cotação não está aberta para esta solicitação.');

        $dados = $request->validate([
            'fornecedor' => ['required', 'string', 'max:120'],
            'valor' => ['required', 'string', 'max:20', 'regex:/^(?:\d+|\d{1,3}(?:\.\d{3})+),\d{2}$/'],
            'arquivo' => ['required', 'file', 'max:10240',
                'mimes:pdf,jpg,jpeg,png,xlsx,xls,docx'],
        ]);

        abort_unless($requisicao->status->equals(EmCotacao::class), 422,
            'A cotação não está aberta para esta solicitação.');

        $dados['valor'] = str_replace(['.', ','], ['', '.'], $dados['valor']);
        DB::transaction(function () use ($request, $requisicao, $dados): void {
            $requisicao = Requisicao::query()
                ->lockForUpdate()
                ->findOrFail($requisicao->id);
            abort_unless($requisicao->status->equals(EmCotacao::class), 422,
                'A cotação não está aberta para esta solicitação.');
            abort_if($requisicao->orcamentos()->count() >= 3, 422,
                'Esta solicitação já possui três orçamentos.');

            $dados['arquivo'] = $request->file('arquivo')
                ->store('orcamentos', 'local');
            $requisicao->orcamentos()->create($dados);
        });

        return back()->with('sucesso', 'Orçamento anexado.');
    }

    // Etapa 3 — encerrar a cotação (exige os três orçamentos)
    public function encerrar(Requisicao $requisicao): RedirectResponse
    {
        abort_unless($requisicao->status->equals(EmCotacao::class), 422,
            'A cotação não está aberta.');

        DB::transaction(function () use ($requisicao): void {
            $requisicao = Requisicao::query()
                ->lockForUpdate()
                ->findOrFail($requisicao->id);
            abort_unless($requisicao->status->equals(EmCotacao::class), 422,
                'A cotação não está aberta.');
            abort_unless($requisicao->orcamentos()->count() === 3, 422,
                'Anexe exatamente três orçamentos antes de encerrar a cotação.');

            $requisicao->status->transitionTo(AguardandoAutorizacao::class);
        });

        $users = User::query()->where('papel', 'autorizador')->get();

        if ($users->isNotEmpty()) {
            Mail::to($users)->queue((new NotificarAcaoRequisicao(
                $requisicao->refresh(),
                'A cotação foi encerrada e a requisição aguarda sua autorização (Etapa 4).',
            ))->afterCommit());
        }

        return back()->with('sucesso',
            'Cotação encerrada — aguardando autorização.');
    }
}
