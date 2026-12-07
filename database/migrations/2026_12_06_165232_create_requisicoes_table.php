<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requisicoes', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // Dados do Solicitante
            $table->string('solicitante_nome');
            $table->string('matricula');
            $table->string('solicitante_email');

            // Departamento
            $table->enum('area', ['tecnica', 'producao']);
            $table->string('equipe');

            // Dados do Pedido
            $table->enum('tipo', ['item', 'servico']);
            $table->string('item_servico');
            $table->integer('quantidade');

            // Anexos
            $table->string('referencia_link')->nullable();
            $table->string('arquivo_referencia')->nullable();

            // Fluxo e Status
            $table->string('status');
            $table->enum('prioridade', ['baixa', 'media', 'alta', 'urgente'])->nullable();

            // Apenas a coluna, sem a constraint física (evita erro no SQLite)
            $table->unsignedBigInteger('orcamento_aprovado_id')->nullable();

            $table->decimal('valor_autorizado', 10, 2)->nullable();

            // Datas de controle
            $table->timestamp('aprovada_em')->nullable();
            $table->timestamp('autorizada_em')->nullable();
            $table->timestamp('finalizada_em')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requisicoes');
    }
};
