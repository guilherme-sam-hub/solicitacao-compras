<x-guest-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h2 class="text-2xl font-bold mb-6 text-gray-800">Solicitação de Compras</h2>

                @if (session('sucesso'))
                    <div class="bg-green-100 text-green-800 p-4 rounded mb-6">
                        {{ session('sucesso') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded bg-red-100 p-4 text-red-800">
                        <ul class="list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('requisicoes.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Dados do Solicitante -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="solicitante_nome" value="Seu Nome Completo" />
                            <x-text-input id="solicitante_nome" name="solicitante_nome" type="text" class="mt-1 block w-full" :value="old('solicitante_nome')" required />
                        </div>
                        <div>
                            <x-input-label for="solicitante_email" value="Seu E-mail" />
                            <x-text-input id="solicitante_email" name="solicitante_email" type="email" class="mt-1 block w-full" :value="old('solicitante_email')" required />
                        </div>
                        <div>
                            <x-input-label for="matricula" value="Matrícula" />
                            <x-text-input id="matricula" name="matricula" type="text" class="mt-1 block w-full" :value="old('matricula')" required />
                        </div>
                    </div>

                    <!-- Departamento -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="area" value="Área" />
                            <select name="area" id="area" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                <option value="tecnica" @selected(old('area') === 'tecnica')>Técnica</option>
                                <option value="producao" @selected(old('area') === 'producao')>Produção</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="equipe" value="Equipe" />
                            <select id="equipe" name="equipe" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                <option value="">Selecione uma equipe</option>
                                @foreach ([
                                    'Produção',
                                    'Administração',
                                    'Secretaria Teatral',
                                    'Camarim',
                                    'Palco',
                                    'Luz',
                                    'Som',
                                    'Iluminação',
                                    'Cenografia',
                                    'Audiovisual',
                                ] as $equipe)
                                    <option value="{{ $equipe }}" @selected(old('equipe') === $equipe)>{{ $equipe }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Dados do Pedido -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <x-input-label for="tipo" value="Tipo" />
                            <select name="tipo" id="tipo" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                <option value="item" @selected(old('tipo') === 'item')>Item</option>
                                <option value="servico" @selected(old('tipo') === 'servico')>Serviço</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="item_servico" value="O que você precisa?" />
                            <x-text-input id="item_servico" name="item_servico" type="text" class="mt-1 block w-full" :value="old('item_servico')" required />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <x-input-label for="quantidade" value="Quantidade" />
                            <x-text-input id="quantidade" name="quantidade" type="number" min="1" :value="old('quantidade', 1)" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <x-input-label for="arquivo_referencia" value="Anexo (Opcional)" />
                            <input type="file" name="arquivo_referencia" id="arquivo_referencia" class="mt-1 block w-full text-sm text-gray-500" />
                        </div>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="referencia_link" value="Link de referência (opcional)" />
                        <x-text-input id="referencia_link" name="referencia_link" type="url" class="mt-1 block w-full" :value="old('referencia_link')" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-primary-button>
                            Enviar Solicitação
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
