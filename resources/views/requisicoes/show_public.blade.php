<x-guest-layout>
    <section class="mx-auto max-w-3xl px-4 py-8">
        <h1 class="text-2xl font-bold text-gray-800">Acompanhar requisição</h1>
        <p class="mt-2 text-sm text-gray-600">
            Protocolo: <span class="font-mono">{{ $requisicao->uuid }}</span>
        </p>

        @if (session('sucesso'))
            <p class="mt-4 rounded bg-green-100 p-3 text-sm text-green-800">
                {{ session('sucesso') }}
            </p>
        @endif

        <div class="mt-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-semibold">Solicitação #{{ $requisicao->id }}</h2>
                <span class="rounded bg-gray-100 px-3 py-1 text-sm font-semibold text-gray-800">
                    {{ $requisicao->status->rotulo() }}
                </span>
            </div>

            <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="font-medium text-gray-600">Solicitante</dt>
                    <dd>{{ $requisicao->solicitante_nome }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-600">Área / equipe</dt>
                    <dd>{{ $requisicao->area }} · {{ $requisicao->equipe }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-600">Item / serviço</dt>
                    <dd>{{ $requisicao->item_servico }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-600">Quantidade</dt>
                    <dd>{{ $requisicao->quantidade }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-600">Data de solicitação</dt>
                    <dd>{{ $requisicao->created_at->format('d/m/Y H:i') }}</dd>
                </div>
                @if ($requisicao->prioridade)
                    <div>
                        <dt class="font-medium text-gray-600">Prioridade</dt>
                        <dd>{{ ucfirst($requisicao->prioridade) }}</dd>
                    </div>
                @endif
                @if ($requisicao->valor_autorizado)
                    <div>
                        <dt class="font-medium text-gray-600">Valor autorizado</dt>
                        <dd>R$ {{ number_format($requisicao->valor_autorizado, 2, ',', '.') }}</dd>
                    </div>
                @endif
            </dl>
        </div>
    </section>
</x-guest-layout>
