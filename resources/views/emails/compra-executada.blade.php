<!DOCTYPE html>
<html lang="pt-BR">
<body style="font-family: Arial, sans-serif; color: #333; max-width: 560px;">
<h2 style="color: #1B6B7A;">Compra executada</h2>
<p>Olá, <strong>{{ $requisicao->solicitante_nome }}</strong>!</p>
<p>Sua solicitação nº {{ $requisicao->id }} —
    {{ $requisicao->tipo }}: <strong>{{ $requisicao->item_servico }}</strong>
    — foi atendida pela equipe de compras.</p>
<ul>
    <li>Pedido: {{ $requisicao->compra->numero_pedido }}</li>
    <li>Prioridade: {{ $requisicao->prioridade }}</li>
    <li>Valor autorizado:
        R$ {{ number_format($requisicao->valor_autorizado, 2, ',', '.') }}</li>
</ul>
<p>Comunicado gerado automaticamente pelo sistema de requisição de
    despesas — aos cuidados da equipe {{ $requisicao->equipe }}.</p>
<p>Equipe ADM — UERJ</p>
</body>
</html>
