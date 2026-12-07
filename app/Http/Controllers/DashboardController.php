<?php

namespace App\Http\Controllers;

use App\Models\Requisicao;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use LogicException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    private const ROTULOS_STATUS = [
        'pendente_aprovacao' => 'Aguardando aprovação',
        'em_cotacao' => 'Em cotação',
        'aguardando_autorizacao' => 'Aguardando autorização',
        'em_compra' => 'Em processo de compra',
        'finalizada' => 'Finalizada',
        'rejeitada' => 'Rejeitada',
    ];

    public function __invoke(): View
    {
        return view('dashboard', $this->metricas());
    }

    public function export(): StreamedResponse
    {
        $metrics = $this->metricas();

        /** @var list<array{string, string, int|float|string|null}> $rows */
        $rows = [
            ['Solicitações totais', 'Geral', $metrics['kpiTotal']],
            ['Em andamento', 'Geral', $metrics['kpiAndamento']],
            ['Valor autorizado total', 'Geral', $metrics['kpiValorTotal']],
            ['Tempo médio do ciclo (dias)', 'Geral', $metrics['kpiTempoMedio']],
        ];

        /** @var list<array{label: string, items: Collection}> $groupedMetrics */
        $groupedMetrics = [
            ['label' => 'Solicitações por status', 'items' => $metrics['porStatus']],
            ['label' => 'Solicitações por área', 'items' => $metrics['porArea']],
            ['label' => 'Solicitações por tipo', 'items' => $metrics['porTipo']],
            ['label' => 'Solicitações por prioridade', 'items' => $metrics['porPrioridade']],
            ['label' => 'Solicitações por equipe', 'items' => $metrics['porEquipe']],
            ['label' => 'Volume por mês', 'items' => $metrics['volumePorMes']],
            ['label' => 'Valor autorizado por mês', 'items' => $metrics['valorPorMes']],
        ];

        foreach ($groupedMetrics as $group) {
            foreach ($group['items'] as $category => $total) {
                $rows[] = [$group['label'], (string) $category, $total];
            }
        }

        return response()->streamDownload(function () use ($rows): void {
            $stream = fopen('php://output', 'wb');

            if ($stream === false) {
                throw new LogicException('Unable to open the CSV output stream.');
            }

            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, ['Métrica', 'Categoria', 'Valor'], escape: '');

            foreach ($rows as $row) {
                fputcsv($stream, array_map(
                    fn (string|int|float|null $value): string|int|float => $this->safeCsvCell($value),
                    $row,
                ), escape: '');
            }

            fclose($stream);
        }, 'metricas-requisicoes.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{
     *     kpiTotal: int,
     *     kpiAndamento: int,
     *     kpiValorTotal: int|float|string,
     *     kpiTempoMedio: float,
     *     porStatus: Collection,
     *     porArea: Collection,
     *     porTipo: Collection,
     *     porPrioridade: Collection,
     *     porEquipe: Collection,
     *     volumePorMes: Collection,
     *     valorPorMes: Collection
     * }
     */
    private function metricas(): array
    {
        return [
            'kpiTotal' => Requisicao::count(),
            'kpiAndamento' => Requisicao::whereNotIn('status',
                ['finalizada', 'rejeitada'])->count(),
            'kpiValorTotal' => Requisicao::whereNotNull('valor_autorizado')
                ->sum('valor_autorizado'),
            'kpiTempoMedio' => $this->tempoMedioCiclo(),
            'porStatus' => $this->comRotulos($this->contagemPor('status')),
            'porArea' => $this->contagemPor('area'),
            'porTipo' => $this->contagemPor('tipo'),
            'porPrioridade' => $this->contagemPor('prioridade'),
            'porEquipe' => $this->contagemPor('equipe'),
            'volumePorMes' => $this->volumePorMes(),
            'valorPorMes' => $this->valorPorMes(),
        ];
    }

    // Contagem genérica de registros por qualquer campo
    private function contagemPor(string $campo): Collection
    {
        return Requisicao::query()
            ->select($campo, DB::raw('count(*) as total'))
            ->whereNotNull($campo)
            ->groupBy($campo)
            ->pluck('total', $campo);
    }

    private function comRotulos(Collection $contagem): Collection
    {
        return $contagem->mapWithKeys(
            fn ($total, $status) => [
                self::ROTULOS_STATUS[$status] ?? $status => $total,
            ]);
    }

    private function volumePorMes(): Collection
    {
        return Requisicao::query()
            ->selectRaw($this->expressaoMes('created_at').' as mes')
            ->selectRaw('count(*) as total')
            ->groupBy('mes')
            ->orderBy('mes')
            ->pluck('total', 'mes');
    }

    private function valorPorMes(): Collection
    {
        return Requisicao::query()
            ->whereNotNull('valor_autorizado')
            ->selectRaw($this->expressaoMes('autorizada_em').' as mes')
            ->selectRaw('sum(valor_autorizado) as total')
            ->groupBy('mes')
            ->orderBy('mes')
            ->pluck('total', 'mes');
    }

    // Tempo médio (dias) entre criação e baixa, calculado no PHP para
    // funcionar identicamente em SQLite e MySQL
    private function tempoMedioCiclo(): float
    {
        $dias = Requisicao::query()
            ->whereNotNull('finalizada_em')
            ->get()
            ->map(fn (Requisicao $r) => $r->created_at
                ->diffInDays($r->finalizada_em));

        return $dias->isEmpty() ? 0.0 : round($dias->avg(), 1);
    }

    private function expressaoMes(string $coluna): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => "strftime('%Y-%m', {$coluna})",
            'mysql', 'mariadb' => "DATE_FORMAT({$coluna}, '%Y-%m')",
            default => throw new LogicException('Unsupported database driver for monthly metrics.'),
        };
    }

    private function safeCsvCell(string|int|float|null $value): string|int|float
    {
        if (! is_string($value) || is_numeric($value)) {
            return $value ?? '';
        }

        if (preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1) {
            return "'{$value}";
        }

        return $value;
    }
}
