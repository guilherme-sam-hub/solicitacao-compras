<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orcamentos', function (Blueprint $table): void {
            $table->dropForeign(['requisicao_id']);
            $table->foreign('requisicao_id')->references('id')->on('requisicoes')
                ->cascadeOnDelete();
        });

        Schema::table('compras', function (Blueprint $table): void {
            $table->dropForeign(['requisicao_id']);
            $table->foreign('requisicao_id')->references('id')->on('requisicoes')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        throw new LogicException('This migration cannot be rolled back safely.');
    }
};
