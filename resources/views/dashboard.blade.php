<x-app-layout title="Painel de métricas">
    <section class="mx-auto max-w-6xl px-4 py-10">
        <div class="mb-6 flex justify-end">
            <a href="{{ route('dashboard.export') }}"
                class="rounded bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">
                Exportar métricas CSV
            </a>
        </div>

        {{-- Cartões de indicadores --}}
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded bg-white p-4 shadow">
                <p class="text-sm text-gray-500">Solicitações totais</p>
                <p class="text-2xl font-bold">{{ $kpiTotal }}</p>
            </div>
            <div class="rounded bg-white p-4 shadow">
                <p class="text-sm text-gray-500">Em andamento</p>
                <p class="text-2xl font-bold">{{ $kpiAndamento }}</p>
            </div>
            <div class="rounded bg-white p-4 shadow">
                <p class="text-sm text-gray-500">Valor autorizado</p>
                <p class="text-2xl font-bold">
                    R$ {{ number_format($kpiValorTotal, 2, ',', '.') }}</p>
            </div>
            <div class="rounded bg-white p-4 shadow">
                <p class="text-sm text-gray-500">Tempo médio de ciclo</p>
                <p class="text-2xl font-bold">{{ $kpiTempoMedio }} dias</p>
            </div>
        </div>

        {{-- Gráficos --}}
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div class="rounded bg-white p-4 shadow">
                <h2 class="mb-3 font-semibold">Solicitações por status</h2>
                <canvas id="graficoStatus"></canvas>
            </div>
            <div class="rounded bg-white p-4 shadow">
                <h2 class="mb-3 font-semibold">Técnica × Produção</h2>
                <canvas id="graficoArea"></canvas>
            </div>
            <div class="rounded bg-white p-4 shadow">
                <h2 class="mb-3 font-semibold">Itens × Serviços</h2>
                <canvas id="graficoTipo"></canvas>
            </div>
            <div class="rounded bg-white p-4 shadow">
                <h2 class="mb-3 font-semibold">Por prioridade</h2>
                <canvas id="graficoPrioridade"></canvas>
            </div>
            <div class="rounded bg-white p-4 shadow">
                <h2 class="mb-3 font-semibold">Volume por mês</h2>
                <canvas id="graficoVolume"></canvas>
            </div>
            <div class="rounded bg-white p-4 shadow">
                <h2 class="mb-3 font-semibold">Valor autorizado por mês</h2>
                <canvas id="graficoValor"></canvas>
            </div>
            <div class="rounded bg-white p-6 shadow">
                <h2 class="mb-4 font-semibold text-gray-700">Requisições por Equipe</h2>
                @if ($porEquipe->isNotEmpty())
                    @php($maxPorEquipe = max($porEquipe->values()->all()))
                    <ul class="space-y-4">
                        @foreach ($porEquipe as $equipe => $total)
                            <li>
                                <div class="mb-1 flex items-center justify-between text-sm text-gray-700">
                                    <span>{{ $equipe }}</span>
                                    <span class="font-semibold">{{ $total }}</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-gray-200">
                                    <div class="h-full rounded-full bg-teal-700"
                                         style="width: {{ ($total / $maxPorEquipe) * 100 }}%"></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-gray-500">Nenhuma requisição registrada.</p>
                @endif
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const cores = ['#1B6B7A', '#D97706', '#7C3AED', '#2563EB',
            '#16A34A', '#DC2626', '#EA580C', '#64748B'];

        function grafico(id, tipo, rotulos, dados) {
            new Chart(document.getElementById(id), {
                type: tipo,
                data: {
                    labels: rotulos,
                    datasets: [{ data: dados, backgroundColor: cores }],
                },
                options: {
                    plugins: { legend: { position: "bottom" } },
                },
            });
        }

        grafico('graficoStatus', 'doughnut',
            @json($porStatus->keys()), @json($porStatus->values()));
        grafico('graficoArea', 'doughnut',
            @json($porArea->keys()), @json($porArea->values()));
        grafico('graficoTipo', 'doughnut',
            @json($porTipo->keys()), @json($porTipo->values()));
        grafico('graficoPrioridade', 'doughnut',
            @json($porPrioridade->keys()), @json($porPrioridade->values()));
        grafico('graficoVolume', 'bar',
            @json($volumePorMes->keys()), @json($volumePorMes->values()));
        grafico('graficoValor', 'bar',
            @json($valorPorMes->keys()), @json($valorPorMes->values()));
    </script>
</x-app-layout>
