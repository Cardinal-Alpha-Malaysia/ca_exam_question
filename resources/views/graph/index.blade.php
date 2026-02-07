<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Graph') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-800">{{ __('Equity curve') }}</h3>
                        <x-button onclick="downloadSampleData()">
                            {{ __('Download Sample Data') }}
                        </x-button>
                    </div>
                    <p class="text-sm text-gray-500 mb-4">{{ __('Equity over time (line chart)') }}</p>

                    <div class="relative h-[400px]">
                        <canvas id="equityChart" aria-label="{{ __('Equity curve chart') }}" role="img"></canvas>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 p-6 border-t border-gray-200">
                    <div class="shadow-xl border p-4 rounded-lg">
                        <h2 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Annual Return</h2>
                        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $annualReturn !== null ? number_format($annualReturn, 4) : '—' }}</p>
                    </div>
                    <div class="shadow-xl border p-4 rounded-lg">
                        <h2 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Sharpe Ratio</h2>
                        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $sharpeRatio !== null ? number_format($sharpeRatio, 4) : '—' }}</p>
                    </div>
                    <div class="shadow-xl border p-4 rounded-lg">
                        <h2 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Maximum Drawdown</h2>
                        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $maxDrawdown !== null ? number_format($maxDrawdown, 4) : '—' }}</p>
                    </div>
                    <div class="shadow-xl border p-4 rounded-lg">
                        <h2 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Calmar Ratio</h2>
                        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $calmarRatio !== null ? number_format($calmarRatio, 4) : '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        function downloadSampleData() {
            window.open('{{ asset("sample_data.csv") }}', '_blank');
        }

        (function () {
            const labels = @json($chartLabels);
            const equity = @json($chartEquity);

            if (labels.length === 0) return;

            const ctx = document.getElementById('equityChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Equity',
                        data: equity,
                        borderColor: 'rgb(79, 70, 229)',
                        backgroundColor: 'rgba(79, 70, 229, 0.08)',
                        fill: true,
                        tension: 0.2,
                        pointRadius: 0,
                        pointHoverRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: 'Equity vs Date',
                            font: { size: 16 }
                        }
                    },
                    scales: {
                        x: {
                            display: true,
                            title: {
                                display: true,
                                text: 'Date'
                            },
                            ticks: {
                                maxTicksLimit: 12,
                                maxRotation: 45
                            }
                        },
                        y: {
                            display: true,
                            title: {
                                display: true,
                                text: 'Equity'
                            },
                            beginAtZero: false
                        }
                    }
                }
            });
        })();
    </script>
</x-app-layout>
