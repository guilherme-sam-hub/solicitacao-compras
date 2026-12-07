<div class="mt-6 rounded border border-orange-300 bg-orange-50 p-4">
    <h4 class="font-bold mb-2">Etapa 5: Processo de Compra (Equipe ADM)</h4>
    <p class="mb-4 text-sm text-gray-600">
        Prioridade: {{ $requisicao->prioridade }} · Valor autorizado: R$ {{ number_format($requisicao->valor_autorizado, 2, ',', '.') }}
    </p>

    <form action="{{ route('compras.store', $requisicao) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700">Arquivo — requisição da despesa</label>
            <input type="file" name="arquivo_requisicao_despesa" class="mt-1 block w-full text-sm text-gray-500 border border-gray-300 rounded-md p-2" required>
        </div>
        <div>
            <label for="arquivo_nota_fiscal" class="block text-sm font-medium text-gray-700">
                Nota Fiscal (Opcional)
            </label>
            <input type="file" id="arquivo_nota_fiscal" name="arquivo_nota_fiscal"
                   class="mt-1 block w-full text-sm text-gray-500 border border-gray-300 rounded-md p-2">
        </div>
        <div>
            <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded">Registrar Compra</button>
        </div>
    </form>
</div>
