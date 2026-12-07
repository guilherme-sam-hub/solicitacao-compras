<div class="mt-6 rounded border border-green-300 bg-green-50 p-4">
    <h4 class="font-bold mb-2">Etapa 6: Dar Baixa (Finalizar)</h4>
    <p class="mb-4 text-sm text-gray-600">
        A compra já foi registrada. Clique abaixo para finalizar a solicitação e notificar o solicitante por e-mail.
    </p>

    <form action="{{ route('requisicoes.finalizar', $requisicao) }}" method="POST">
        @csrf
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            Finalizar Solicitação e Enviar E-mail
        </button>
    </form>
</div>
