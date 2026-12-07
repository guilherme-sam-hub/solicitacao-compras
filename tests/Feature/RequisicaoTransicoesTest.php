<?php

use App\Mail\CompraExecutada;
use App\Models\Requisicao;
use App\Models\User;
use App\States\Requisicao\AguardandoAutorizacao;
use App\States\Requisicao\EmCompra;
use App\States\Requisicao\EmCotacao;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

uses(LazilyRefreshDatabase::class);

test('production requests enter quotation without approval', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('requisicoes.store'), [
        'solicitante_nome' => 'Solicitante',
        'matricula' => '12345678',
        'solicitante_email' => 'solicitante@example.com',
        'area' => 'producao',
        'equipe' => 'Engenharia',
        'tipo' => 'item',
        'item_servico' => 'Peça',
        'quantidade' => 1,
    ]);

    $requisicao = Requisicao::query()->firstOrFail();

    $response->assertRedirect(route('requisicoes.show_public', $requisicao->uuid));
    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'em_cotacao',
    ]);
});

test('approvers can approve a pending request and open quotation', function () {
    $requisicao = Requisicao::factory()->create();
    $approver = User::factory()->create();
    $approver->papel = 'aprovador';
    $approver->save();
    $returnUrl = route('requisicoes.show', $requisicao);

    $response = $this->actingAs($approver)
        ->from($returnUrl)
        ->post(route('requisicoes.aprovar', $requisicao));

    $response->assertRedirect($returnUrl);
    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'em_cotacao',
    ]);
    $this->assertNotNull($requisicao->fresh()->aprovada_em);
});

test('approvers can reject a pending request', function () {
    $requisicao = Requisicao::factory()->create();
    $approver = User::factory()->create();
    $approver->papel = 'aprovador';
    $approver->save();
    $returnUrl = route('requisicoes.show', $requisicao);

    $response = $this->actingAs($approver)
        ->from($returnUrl)
        ->post(route('requisicoes.rejeitar', $requisicao));

    $response->assertRedirect($returnUrl);
    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'rejeitada',
    ]);
});

test('administrators can close quotation after three budgets are recorded', function () {
    $requisicao = Requisicao::factory()->create();
    $requisicao->status->transitionTo(EmCotacao::class);
    $administrator = User::factory()->create();
    $administrator->papel = 'adm';
    $administrator->save();
    $returnUrl = route('requisicoes.show', $requisicao);

    for ($index = 1; $index <= 3; $index++) {
        $requisicao->orcamentos()->create([
            'fornecedor' => "Fornecedor {$index}",
            'valor' => '100.00',
            'arquivo' => "orcamentos/{$index}.pdf",
        ]);
    }

    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'em_cotacao',
    ]);
    $this->assertSame(3, $requisicao->orcamentos()->count());

    $response = $this->actingAs($administrator)
        ->from($returnUrl)
        ->post(route('orcamentos.encerrar', $requisicao));

    $response->assertRedirect($returnUrl);
    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'aguardando_autorizacao',
    ]);
});

test('administrators cannot close quotation before three budgets are recorded', function () {
    $requisicao = Requisicao::factory()->create();
    $requisicao->status->transitionTo(EmCotacao::class);
    $administrator = User::factory()->create();
    $administrator->papel = 'adm';
    $administrator->save();
    $returnUrl = route('requisicoes.show', $requisicao);

    for ($index = 1; $index <= 2; $index++) {
        $requisicao->orcamentos()->create([
            'fornecedor' => "Fornecedor {$index}",
            'valor' => '100.00',
            'arquivo' => "orcamentos/{$index}.pdf",
        ]);
    }

    $response = $this->actingAs($administrator)
        ->from($returnUrl)
        ->post(route('orcamentos.encerrar', $requisicao));

    $response->assertUnprocessable();
    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'em_cotacao',
    ]);
});

test('authorizers can approve a budget and move a request into purchase', function () {
    $requisicao = Requisicao::factory()->create();
    $requisicao->status->transitionTo(EmCotacao::class);
    $requisicao->status->transitionTo(AguardandoAutorizacao::class);
    $orcamento = $requisicao->orcamentos()->create([
        'fornecedor' => 'Fornecedor',
        'valor' => '125.50',
        'arquivo' => 'orcamentos/proposta.pdf',
    ]);
    $authorizer = User::factory()->create();
    $authorizer->papel = 'autorizador';
    $authorizer->save();
    $returnUrl = route('requisicoes.show', $requisicao);

    $response = $this->actingAs($authorizer)
        ->from($returnUrl)
        ->post(route('requisicoes.autorizar', $requisicao), [
            'orcamento_aprovado_id' => $orcamento->id,
            'prioridade' => 'alta',
        ]);

    $response->assertRedirect($returnUrl);
    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'em_compra',
        'orcamento_aprovado_id' => $orcamento->id,
        'prioridade' => 'alta',
        'valor_autorizado' => '125.50',
    ]);
});

test('authorizers cannot select a budget from another request', function () {
    $requisicao = Requisicao::factory()->create();
    $requisicao->status->transitionTo(EmCotacao::class);
    $requisicao->status->transitionTo(AguardandoAutorizacao::class);
    $outraRequisicao = Requisicao::factory()->create();
    $orcamento = $outraRequisicao->orcamentos()->create([
        'fornecedor' => 'Fornecedor externo',
        'valor' => '125.50',
        'arquivo' => 'orcamentos/proposta-externa.pdf',
    ]);
    $authorizer = User::factory()->create();
    $authorizer->papel = 'autorizador';
    $authorizer->save();

    $response = $this->actingAs($authorizer)
        ->from(route('requisicoes.show', $requisicao))
        ->post(route('requisicoes.autorizar', $requisicao), [
            'orcamento_aprovado_id' => $orcamento->id,
            'prioridade' => 'alta',
        ]);

    $response->assertSessionHasErrors('orcamento_aprovado_id');
    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'aguardando_autorizacao',
    ]);
});

test('administrators can register a purchase and store its documents', function () {
    $requisicao = Requisicao::factory()->create();
    $requisicao->status->transitionTo(EmCotacao::class);
    $requisicao->status->transitionTo(AguardandoAutorizacao::class);
    $requisicao->status->transitionTo(EmCompra::class);
    $administrator = User::factory()->create();
    $administrator->papel = 'adm';
    $administrator->save();
    $returnUrl = route('requisicoes.show', $requisicao);

    Storage::fake('local');

    $response = $this->actingAs($administrator)
        ->from($returnUrl)
        ->post(route('compras.store', $requisicao), [
            'numero_pedido' => 'PO-123',
            'arquivo_pedido' => UploadedFile::fake()->create('pedido.pdf', 10, 'application/pdf'),
            'arquivo_requisicao_despesa' => UploadedFile::fake()
                ->create('requisicao.pdf', 10, 'application/pdf'),
            'arquivo_comprovante' => UploadedFile::fake()
                ->create('comprovante.pdf', 10, 'application/pdf'),
            'arquivo_nota_fiscal' => UploadedFile::fake()
                ->create('nota-fiscal.pdf', 10, 'application/pdf'),
        ]);

    $response->assertRedirect($returnUrl);
    $compra = $requisicao->fresh()->compra;
    $this->assertNotNull($compra);
    Storage::disk('local')->assertExists($compra->arquivo_pedido);
    Storage::disk('local')->assertExists($compra->arquivo_requisicao_despesa);
    Storage::disk('local')->assertExists($compra->arquivo_comprovante);
    Storage::disk('local')->assertExists($compra->arquivo_nota_fiscal);
});

test('administrators can finish a purchase and queue the completion email', function () {
    $requisicao = Requisicao::factory()->create();
    $requisicao->status->transitionTo(EmCotacao::class);
    $requisicao->status->transitionTo(AguardandoAutorizacao::class);
    $requisicao->status->transitionTo(EmCompra::class);
    $requisicao->compra()->create([
        'numero_pedido' => 'PO-123',
        'arquivo_pedido' => 'compras/1/pedido.pdf',
        'arquivo_requisicao_despesa' => 'compras/1/requisicao.pdf',
        'arquivo_comprovante' => 'compras/1/comprovante.pdf',
        'arquivo_nota_fiscal' => 'compras/1/nota-fiscal.pdf',
    ]);
    $administrator = User::factory()->create();
    $administrator->papel = 'adm';
    $administrator->save();
    $returnUrl = route('requisicoes.show', $requisicao);

    Mail::fake();

    $response = $this->actingAs($administrator)
        ->from($returnUrl)
        ->post(route('requisicoes.finalizar', $requisicao));

    $response->assertRedirect($returnUrl);
    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'finalizada',
    ]);
    $this->assertNotNull($requisicao->fresh()->finalizada_em);
    Mail::assertQueued(CompraExecutada::class);
});

test('administrators cannot finish a purchase before its record is registered', function () {
    $requisicao = Requisicao::factory()->create();
    $requisicao->status->transitionTo(EmCotacao::class);
    $requisicao->status->transitionTo(AguardandoAutorizacao::class);
    $requisicao->status->transitionTo(EmCompra::class);
    $administrator = User::factory()->create();
    $administrator->papel = 'adm';
    $administrator->save();

    Mail::fake();

    $response = $this->actingAs($administrator)
        ->post(route('requisicoes.finalizar', $requisicao));

    $response->assertUnprocessable();
    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'em_compra',
        'finalizada_em' => null,
    ]);
    Mail::assertNothingQueued();
});

test('users without the approver role cannot change a pending request', function () {
    $requisicao = Requisicao::factory()->create();
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('requisicoes.aprovar', $requisicao));

    $response->assertForbidden();
    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'pendente_aprovacao',
    ]);
});

test('approvers cannot approve a request outside the pending state', function () {
    $requisicao = Requisicao::factory()->create();
    $requisicao->status->transitionTo(EmCotacao::class);
    $approver = User::factory()->create();
    $approver->papel = 'aprovador';
    $approver->save();

    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'em_cotacao',
    ]);

    $response = $this->actingAs($approver)
        ->post(route('requisicoes.aprovar', $requisicao));

    $response->assertUnprocessable();
    $this->assertDatabaseHas('requisicoes', [
        'id' => $requisicao->id,
        'status' => 'em_cotacao',
    ]);
});
