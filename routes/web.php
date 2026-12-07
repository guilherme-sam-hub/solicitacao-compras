<?php

use App\Http\Controllers\ArquivoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrcamentoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequisicaoController;
use Illuminate\Support\Facades\Route;

// =============================================================================
// ROTAS PÚBLICAS (Solicitante sem burocracia)
// =============================================================================

// A raiz do site abre direto o formulário (SEM login)
Route::get('/', [RequisicaoController::class, 'create'])->name('requisicoes.create');
Route::post('/', [RequisicaoController::class, 'store'])->name('requisicoes.store');

// Acompanhamento pelo UUID (o solicitante recebe esse link após enviar)
Route::get('/acompanhar/{uuid}', [RequisicaoController::class, 'showPublic'])->name('requisicoes.show_public');

// =============================================================================
// ROTAS PROTEGIDAS (Equipe Interna - Requer Login)
// =============================================================================
Route::middleware(['auth'])->group(function () {

    // Dashboard e Exportação
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/dashboard/export', [DashboardController::class, 'export'])->name('dashboard.export');

    // Perfil do Usuário (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Listagem interna (Painel ADM)
    Route::get('/admin/requisicoes', [RequisicaoController::class, 'index'])->name('requisicoes.index');
    Route::get('/admin/requisicoes/{requisicao}', [RequisicaoController::class, 'show'])
        ->name('requisicoes.show');

    // Etapa 2 — aprovação (Paulo)
    Route::post('/requisicoes/{requisicao}/aprovar', [RequisicaoController::class, 'aprovar'])
        ->middleware('papel:aprovador')->name('requisicoes.aprovar');
    Route::post('/requisicoes/{requisicao}/rejeitar', [RequisicaoController::class, 'rejeitar'])
        ->middleware('papel:aprovador')->name('requisicoes.rejeitar');

    // Etapa 3 — orçamentos (equipe ADM)
    Route::post('/requisicoes/{requisicao}/orcamentos', [OrcamentoController::class, 'store'])
        ->middleware('papel:adm')->name('orcamentos.store');
    Route::post('/requisicoes/{requisicao}/encerrar-cotacao', [OrcamentoController::class, 'encerrar'])
        ->middleware('papel:adm')->name('orcamentos.encerrar');

    // Etapa 4 — autorização (Rafaella)
    Route::post('/requisicoes/{requisicao}/autorizar', [RequisicaoController::class, 'autorizar'])
        ->middleware('papel:autorizador')->name('requisicoes.autorizar');

    // Etapa 5 — compra (equipe ADM)
    Route::post('/requisicoes/{requisicao}/compra', [CompraController::class, 'store'])
        ->middleware('papel:adm')->name('compras.store');
    Route::post('/requisicoes/{requisicao}/nota-fiscal', [CompraController::class, 'updateNotaFiscal'])
        ->middleware('papel:adm')->name('compras.nota_fiscal');

    // Etapa 6 — baixa (equipe ADM)
    Route::post('/requisicoes/{requisicao}/finalizar', [RequisicaoController::class, 'finalizar'])
        ->middleware('papel:adm')->name('requisicoes.finalizar');

    // Downloads protegidos
    Route::get('/requisicoes/{requisicao}/referencia', [ArquivoController::class, 'referencia'])->name('arquivos.referencia');
    Route::get('/orcamentos/{orcamento}/arquivo', [ArquivoController::class, 'orcamento'])->name('arquivos.orcamento');
    Route::get('/compras/{compra}/arquivos/{tipo}', [ArquivoController::class, 'compra'])->name('arquivos.compra');
});

// O arquivo de autenticação do Breeze deve ficar no final e FORA de qualquer middleware
require __DIR__.'/auth.php';
