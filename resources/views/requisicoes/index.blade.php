<x-app-layout title="Solicitações">
    <section class="mx-auto max-w-5xl px-4 py-10">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Solicitações</h1>
            <a href="{{ route('requisicoes.create') }}"
               class="rounded bg-teal-700 px-4 py-2 text-sm font-semibold text-white">
                Nova solicitação</a>
        </div>

        <div class="mt-6 overflow-x-auto rounded bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="text-gray-500">
            <tr>
                <th class="py-2">Nº</th>
                <th>Solicitante</th>
                <th>Item / serviço</th>
                <th>Área</th>
                <th>Status</th>
                <th>Prioridade</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($requisicoes as $requisicao)
                <tr class="border-t">
                    <td class="py-2">
                        <a class="text-teal-700 underline"
                           href="{{ route('requisicoes.show', $requisicao) }}">
                            #{{ $requisicao->id }}</a></td>
                    <td>{{ $requisicao->solicitante_nome }}</td>
                    <td>{{ \Illuminate\Support\Str::limit(
                            $requisicao->item_servico, 40) }}</td>
                    <td>{{ $requisicao->area }}</td>
                    <td><span class="rounded bg-gray-100 px-2 py-1">{{ $requisicao->status->rotulo() }}</span></td>
                    <td>{{ $requisicao->prioridade ?? '—' }}</td>
                    <td><a class="text-teal-700 underline" href="{{ route('requisicoes.show', $requisicao) }}">Detalhes</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        <div class="mt-4">{{ $requisicoes->links() }}</div>
    </section>
</x-app-layout>
