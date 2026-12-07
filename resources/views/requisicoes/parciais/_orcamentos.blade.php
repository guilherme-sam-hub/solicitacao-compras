<div class="mt-6 rounded border border-blue-300 bg-blue-50 p-4">
    <h2 class="font-semibold">Etapa 3 — Orçamentos (Equipe ADM)</h2>

    <ul class="mt-2 space-y-1 text-sm">
        @forelse ($requisicao->orcamentos as $i => $orcamento)
            <li>Orçamento {{ $i + 1 }}: {{ $orcamento->fornecedor }} —
                R$ {{ number_format($orcamento->valor, 2, ',', '.') }} —
                <a class="text-teal-700 underline"
                   href="{{ route('arquivos.orcamento', $orcamento) }}">
                    arquivo</a></li>
        @empty
            <li>Nenhum orçamento anexado ainda.</li>
        @endforelse
    </ul>

    @if ($requisicao->orcamentos->count() < 3)
    <form method="POST" enctype="multipart/form-data"
          action="{{ route('orcamentos.store', $requisicao) }}"
          class="mt-3 grid gap-2 md:grid-cols-4">
        @csrf
        <input name="fornecedor" placeholder="Fornecedor"
               class="rounded border-gray-300" />
        <input name="valor" placeholder="1.234,56"
               class="rounded border-gray-300" />
        <input type="file" name="arquivo" class="rounded" />
        <button class="rounded bg-blue-600 px-4 py-2 text-sm
            font-semibold text-white">Anexar orçamento</button>
    </form>
    @endif

    @if ($requisicao->orcamentos->count() === 3)
        <form method="POST"
              action="{{ route('orcamentos.encerrar', $requisicao) }}"
              class="mt-3">
            @csrf
            <button class="rounded bg-gray-800 px-4 py-2 text-sm text-white">
                Encerrar cotação e enviar para autorização</button>
        </form>
    @endif
</div>
