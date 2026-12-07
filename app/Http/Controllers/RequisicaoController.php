<?php

namespace App\Http\Controllers;

use App\Http\Requests\CriarRequisicaoRequest;
use App\Mail\CompraExecutada;
use App\Mail\NotificarAcaoRequisicao;
use App\Models\Requisicao;
use App\Models\User;
use App\States\Requisicao\AguardandoAutorizacao;
use App\States\Requisicao\EmCompra;
use App\States\Requisicao\EmCotacao;
use App\States\Requisicao\Finalizada;
use App\States\Requisicao\PendenteAprovacao;
use App\States\Requisicao\Rejeitada;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class RequisicaoController extends Controller
{
    public function create(): View
    {
        // Retorna a view do formulário público
        return view('requisicoes.create');
    }

    public function store(CriarRequisicaoRequest $request): RedirectResponse
    {
        $dados = $request->validated();

        if ($request->hasFile('arquivo_referencia')) {
            $dados['arquivo_referencia'] = $request->file('arquivo_referencia')->store('referencias', 'local');
        }

        $requisicao = DB::transaction(function () use ($dados) {
            $requisicao = Requisicao::create($dados);
            if ($requisicao->area === 'producao') {
                $requisicao->status->transitionTo(EmCotacao::class);
            }

            return $requisicao;
        });

        $admins = User::query()->where('papel', 'adm')->get();
        if ($admins->isNotEmpty()) {
            Mail::to($admins)->queue(new NotificarAcaoRequisicao(
                $requisicao,
                "Uma nova requisição foi registrada no sistema (Área: {$requisicao->area}).",
            ));
        }

        if ($requisicao->status->equals(PendenteAprovacao::class)) {
            $aprovadores = User::query()->where('papel', 'aprovador')->get();

            if ($aprovadores->isNotEmpty()) {
                Mail::to($aprovadores)->queue(new NotificarAcaoRequisicao(
                    $requisicao,
                    'Uma nova requisição aguarda sua aprovação.',
                ));
            }
        }

        // Redireciona para a tela de "Sucesso" mostrando o protocolo (UUID)
        return redirect()->route('requisicoes.show_public', $requisicao->uuid)
            ->with('sucesso', 'Solicitação registrada com sucesso!');
    }

    // Método para o solicitante ver o status
    public function showPublic(string $uuid): View
    {
        $requisicao = Requisicao::query()
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('requisicoes.show_public', compact('requisicao'));
    }

    public function index(): View
    {
        return view('requisicoes.index', [
            'requisicoes' => Requisicao::query()
                ->latest()
                ->paginate(20),
        ]);
    }

    // Etapa 2 — aprovação do Paulo (apenas solicitações da Técnica)
    public function aprovar(Requisicao $requisicao): RedirectResponse
    {
        DB::transaction(function () use ($requisicao): void {
            $requisicao = Requisicao::query()
                ->lockForUpdate()
                ->findOrFail($requisicao->id);
            abort_unless($requisicao->status->equals(PendenteAprovacao::class), 422,
                'Esta solicitação não está aguardando aprovação.');
            $requisicao->aprovada_em = now();
            $requisicao->save();
            $requisicao->status->transitionTo(EmCotacao::class);
        });

        $users = User::query()->where('papel', 'adm')->get();

        if ($users->isNotEmpty()) {
            Mail::to($users)->queue(new NotificarAcaoRequisicao(
                $requisicao->refresh(),
                'A requisição foi aprovada por Paulo e está aberta para cotação.',
            ));
        }

        return back()->with('sucesso',
            'Solicitação aprovada — cotação liberada para a equipe ADM.');

    }

    public function rejeitar(Requisicao $requisicao): RedirectResponse
    {
        DB::transaction(function () use ($requisicao): void {
            $requisicao = Requisicao::query()
                ->lockForUpdate()
                ->findOrFail($requisicao->id);
            abort_unless($requisicao->status->equals(PendenteAprovacao::class), 422,
                'Esta solicitação não está aguardando aprovação.');
            $requisicao->status->transitionTo(Rejeitada::class);
        });

        return back()->with('sucesso', 'Solicitação rejeitada.');
    }

    // Etapa 4 — Rafaella autoriza a compra e define a prioridade
    public function autorizar(Request $request, Requisicao $requisicao): RedirectResponse
    {
        $dados = $request->validate([
            'orcamento_aprovado_id' => ['required',
                'exists:orcamentos,id,requisicao_id,'.$requisicao->id],
            'prioridade' => ['required', 'in:baixa,media,alta,urgente'],
        ]);

        DB::transaction(function () use ($requisicao, $dados): void {
            $requisicao = Requisicao::query()
                ->lockForUpdate()
                ->findOrFail($requisicao->id);
            abort_unless($requisicao->status->equals(AguardandoAutorizacao::class), 422,
                'Esta solicitação não está aguardando autorização.');
            $orcamento = $requisicao->orcamentos()
                ->findOrFail($dados['orcamento_aprovado_id']);
            $requisicao->orcamento_aprovado_id = $orcamento->id;
            $requisicao->prioridade = $dados['prioridade'];
            $requisicao->valor_autorizado = $orcamento->valor;
            $requisicao->autorizada_em = now();
            $requisicao->save();
            $requisicao->status->transitionTo(EmCompra::class);
        });

        $users = User::query()->where('papel', 'adm')->get();

        if ($users->isNotEmpty()) {
            Mail::to($users)->queue(new NotificarAcaoRequisicao(
                $requisicao->refresh(),
                'A requisição foi autorizada por Rafaella e está pronta para compra.',
            ));
        }

        return back()->with('sucesso',
            'Compra autorizada — processo liberado para a equipe ADM.');
    }

    // Etapa 6 — dar baixa na solicitação e comunicar o solicitante
    public function finalizar(Requisicao $requisicao): RedirectResponse
    {
        DB::transaction(function () use ($requisicao): void {
            $requisicao = Requisicao::query()
                ->lockForUpdate()
                ->findOrFail($requisicao->id);
            abort_unless($requisicao->status->equals(EmCompra::class), 422,
                'A baixa exige a compra registrada (Etapa 5).');
            abort_unless($requisicao->compra()->exists(), 422,
                'Registre a compra antes de finalizar a solicitação.');
            $requisicao->finalizada_em = now();
            $requisicao->save();
            $requisicao->status->transitionTo(Finalizada::class);

            // Comunicado ao solicitante (Etapa 6), enviado em segundo plano.
            Mail::to($requisicao->solicitante_email)
                ->queue((new CompraExecutada($requisicao))->afterCommit());
        });

        $users = User::query()
            ->whereIn('papel', ['aprovador', 'autorizador'])
            ->get();

        if ($users->isNotEmpty()) {
            Mail::to($users)->queue(new NotificarAcaoRequisicao(
                $requisicao->refresh(),
                "A compra da requisição #{$requisicao->id} foi finalizada e a baixa foi dada.",
            ));
        }

        return back()->with('sucesso',
            'Solicitação finalizada — e-mail de notificação colocado na fila.');
    }

    public function show(Requisicao $requisicao): View
    {
        return view('requisicoes.show', [
            'requisicao' => $requisicao->load('orcamentos', 'compra'),
        ]);
    }
}
