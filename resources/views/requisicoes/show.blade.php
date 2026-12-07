@php
    $cores = ['amarelo' => 'bg-yellow-100 text-yellow-800',
              'azul' => 'bg-blue-100 text-blue-800',
              'roxo' => 'bg-purple-100 text-purple-800',
              'laranja' => 'bg-orange-100 text-orange-800',
              'verde' => 'bg-green-100 text-green-800',
              'vermelho' => 'bg-red-100 text-red-800'];
@endphp
<x-app-layout :title="'Solicitação nº ' . $requisicao->id">
    <section class="mx-auto max-w-4xl px-4 py-10">
        <header class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Solicitação nº {{ $requisicao->id }}</h1>
            <span class="rounded px-3 py-1 text-sm font-semibold
                {{ $cores[$requisicao->status->cor()] ?? 'bg-gray-100' }}">
                {{ $requisicao->status->rotulo() }}</span>
        </header>

        @if (session('sucesso'))
            <div class="mt-4 rounded bg-green-100 p-4 text-green-800">
                {{ session('sucesso') }}
            </div>
        @endif

        <dl class="mt-4 grid gap-x-6 gap-y-2 text-sm md:grid-cols-2">
            <div><dt class="font-medium">Solicitante</dt>
                <dd>{{ $requisicao->solicitante_nome }}</dd></div>
            <div><dt class="font-medium">Matrícula</dt>
                <dd>{{ $requisicao->matricula }}</dd></div>
            <div><dt class="font-medium">E-mail</dt>
                <dd>{{ $requisicao->solicitante_email }}</dd></div>
            <div><dt class="font-medium">Área / equipe</dt>
                <dd>{{ $requisicao->area }} · {{ $requisicao->equipe }}</dd></div>
            <div><dt class="font-medium">Tipo</dt>
                <dd>{{ $requisicao->tipo }}</dd></div>
            <div><dt class="font-medium">Quantidade</dt>
                <dd>{{ $requisicao->quantidade }}</dd></div>
            <div class="md:col-span-2">
                <dt class="font-medium">Item / serviço</dt>
                <dd>{{ $requisicao->item_servico }}</dd></div>
            @if ($requisicao->referencia_link)
                <div><dt class="font-medium">Referência</dt>
                    <dd><a class="text-teal-700 underline"
                           href="{{ $requisicao->referencia_link }}">link</a></dd></div>
            @endif
            @if ($requisicao->arquivo_referencia)
                <div><dt class="font-medium">Arquivo de referência</dt>
                    <dd><a class="text-teal-700 underline"
                           href="{{ route('arquivos.referencia', $requisicao) }}">
                            baixar</a></dd></div>
            @endif
            @if ($requisicao->prioridade)
                <div><dt class="font-medium">Prioridade</dt>
                    <dd>{{ $requisicao->prioridade }}</dd></div>
            @endif
            @if ($requisicao->valor_autorizado)
                <div><dt class="font-medium">Valor autorizado</dt>
                    <dd>R$
                        {{ number_format($requisicao->valor_autorizado,
                            2, ',', '.') }}</dd></div>
            @endif
        </dl>

        {{-- Painéis de ação: exibidos pelo par estado atual × papel do usuário --}}
        @if ($requisicao->status instanceof \App\States\Requisicao\PendenteAprovacao
            && auth()->user()->papel === 'aprovador')
            @include('requisicoes.parciais._aprovacao')
        @endif
        @if ($requisicao->status instanceof \App\States\Requisicao\EmCotacao
            && auth()->user()->papel === 'adm')
            @include('requisicoes.parciais._orcamentos')
        @endif
        @if ($requisicao->status instanceof \App\States\Requisicao\AguardandoAutorizacao
            && auth()->user()->papel === 'autorizador')
            @include('requisicoes.parciais._autorizacao')
        @endif
        @if ($requisicao->status instanceof \App\States\Requisicao\EmCompra
            && auth()->user()->papel === 'adm')
            @if ($requisicao->compra)
                @include('requisicoes.parciais.baixa')
            @else
                @include('requisicoes.parciais._compra')
            @endif
        @endif

        {{-- BLOCO FINALIZADO (Ajustado) --}}
        @if ($requisicao->status instanceof \App\States\Requisicao\Finalizada
            && $requisicao->compra)
            <div class="mt-6 rounded border border-green-300 bg-green-50 p-4 text-sm">
                Compra concluída com sucesso.
                @if ($requisicao->compra->arquivo_requisicao_despesa)
                    · requisição de despesa:
                    <a class="text-teal-700 underline"
                       href="{{ route('arquivos.compra',
                            ['compra' => $requisicao->compra, 'tipo' => 'requisicao-despesa']) }}">
                        baixar</a>
                @endif
            </div>
        @endif

        @if (($requisicao->status instanceof \App\States\Requisicao\EmCompra
                || $requisicao->status instanceof \App\States\Requisicao\Finalizada)
            && auth()->user()->papel === 'adm'
            && $requisicao->compra)
            <div class="mt-6 rounded border border-gray-300 bg-white p-4">
                <h2 class="font-bold">Nota Fiscal</h2>
                @if ($requisicao->compra->arquivo_nota_fiscal)
                    <p class="mt-2 text-sm">
                        Arquivo atual:
                        <a class="text-teal-700 underline"
                           href="{{ route('arquivos.compra',
                                ['compra' => $requisicao->compra, 'tipo' => 'nota-fiscal']) }}">
                            baixar nota fiscal
                        </a>
                    </p>
                @endif
                <form action="{{ route('compras.nota_fiscal', $requisicao) }}"
                      method="POST" enctype="multipart/form-data" class="mt-3">
                    @csrf
                    <label for="arquivo_nota_fiscal" class="block text-sm font-medium">
                        {{ $requisicao->compra->arquivo_nota_fiscal
                            ? 'Substituir nota fiscal' : 'Enviar nota fiscal (opcional)' }}
                    </label>
                    <input type="file" id="arquivo_nota_fiscal" name="arquivo_nota_fiscal"
                           accept=".pdf,.jpg,.jpeg,.png" required
                           class="mt-1 block w-full text-sm text-gray-500">
                    @error('arquivo_nota_fiscal')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <button type="submit"
                            class="mt-3 rounded bg-teal-700 px-4 py-2 text-white hover:bg-teal-800">
                        Salvar nota fiscal
                    </button>
                </form>
            </div>
        @endif
    </section>
</x-app-layout>
