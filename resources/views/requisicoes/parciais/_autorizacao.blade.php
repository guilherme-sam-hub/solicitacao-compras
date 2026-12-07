<div class="mt-6 rounded border border-purple-300 bg-purple-50 p-4">
    <h2 class="font-semibold">Etapa 4 — Autorização (Rafaella)</h2>

    <form method="POST"
          action="{{ route('requisicoes.autorizar', $requisicao) }}"
          class="mt-3 space-y-3">
        @csrf
        <fieldset>
            <legend class="text-sm font-medium">Orçamento aprovado</legend>
            @foreach ($requisicao->orcamentos as $orcamento)
                <label class="mr-4 block text-sm">
                    <input type="radio" name="orcamento_aprovado_id"
                           value="{{ $orcamento->id }}" required>
                    {{ $orcamento->fornecedor }} —
                    R$ {{ number_format($orcamento->valor, 2, ',', '.') }}
                </label>
            @endforeach
        </fieldset>
        <label class="block text-sm">Prioridade
            <select name="prioridade" class="mt-1 rounded border-gray-300">
                <option value="baixa">Baixa</option>
                <option value="media">Média</option>
                <option value="alta">Alta</option>
                <option value="urgente">Urgente</option>
            </select>
        </label>
        <button class="rounded bg-purple-700 px-4 py-2 text-sm
            font-semibold text-white">Autorizar compra</button>
    </form>
</div>
