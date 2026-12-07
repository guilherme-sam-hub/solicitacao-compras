<?php

use App\Models\Requisicao;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('authenticated users can download metrics as a spreadsheet-safe csv', function () {
    $user = User::factory()->create();
    $requisicao = Requisicao::factory()->create([
        'equipe' => '=SUM(1,1)',
    ]);
    $requisicao->valor_autorizado = '125.50';
    $requisicao->autorizada_em = now();
    $requisicao->finalizada_em = now();
    $requisicao->save();

    $response = $this->actingAs($user)->get(route('dashboard.export'));

    $response->assertOk()->assertDownload('metricas-requisicoes.csv');
    $rows = array_map(
        fn (string $line): array => str_getcsv($line),
        array_filter(explode("\n", trim($response->streamedContent()))),
    );

    expect($rows)->toContain(['Solicitações totais', 'Geral', '1']);
    expect($rows)->toContain(['Solicitações por equipe', "'=SUM(1,1)", '1']);
});

test('guests are redirected to login when requesting metrics csv', function () {
    $response = $this->get(route('dashboard.export'));

    $response->assertRedirect(route('login'));
});

test('dashboard exposes its metrics csv download', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk()->assertSee(route('dashboard.export'));
});
