<div class="mt-6 rounded border border-amber-300 bg-amber-50 p-4">
    <h2 class="font-semibold">Etapa 2 — Aprovação (Paulo)</h2>
    <p class="mt-1 text-sm">{{ $requisicao->item_servico }} —
        solicitação da área {{ $requisicao->area }}
        (equipe {{ $requisicao->equipe }}).</p>
    <div class="mt-3 flex gap-2">
        <form method="POST"
              action="{{ route('requisicoes.aprovar', $requisicao) }}">
            @csrf
            <button class="rounded bg-teal-700 px-4 py-2 text-sm
                font-semibold text-white">Aprovar e liberar cotação</button>
        </form>
        <form method="POST"
              action="{{ route('requisicoes.rejeitar', $requisicao) }}">
            @csrf
            <button class="rounded bg-red-600 px-4 py-2 text-sm
                font-semibold text-white">Rejeitar</button>
        </form>
    </div>
</div>
