<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atualização da requisição</title>
</head>
<body style="margin: 0; padding: 24px; background-color: #f3f4f6; color: #374151; font-family: Arial, sans-serif;">
    <main style="max-width: 600px; margin: 0 auto; padding: 24px; background-color: #ffffff; border-radius: 8px;">
        <h1 style="margin-top: 0; color: #111827; font-size: 20px;">Atualização de requisição</h1>
        <p>{{ $mensagem }}</p>

        <dl>
            <dt style="font-weight: bold;">Requisição</dt>
            <dd style="margin: 4px 0 16px;">#{{ $requisicao->id }}</dd>

            <dt style="font-weight: bold;">Solicitante</dt>
            <dd style="margin: 4px 0 16px;">{{ $requisicao->solicitante_nome }}</dd>

            <dt style="font-weight: bold;">Item solicitado</dt>
            <dd style="margin: 4px 0 24px;">{{ $requisicao->item_servico }}</dd>
        </dl>

        <a href="{{ route('login') }}"
           style="display: inline-block; padding: 12px 20px; border-radius: 6px; background-color: #0f766e; color: #ffffff; text-decoration: none;">
            Acessar o Sistema
        </a>
    </main>
</body>
</html>
