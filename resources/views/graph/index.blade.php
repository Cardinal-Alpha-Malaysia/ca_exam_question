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
                        <h3 class="text-lg font-semibold">{{ __('Equity Curve') }}</h3>

                        <x-button onclick="downloadSampleData()">
                            Download Sample Data
                        </x-button>
                    </div>

                    <div style="height: 400px;">
                        <canvas id="equityChart"></canvas>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 p-6">
                    <div class="shadow-xl border p-4 rounded-lg">
                        <h1 class="text-sm font-medium text-gray-500">Annual Return</h1>
                        <p class="text-2xl font-bold mt-1">{{ number_format($annualReturn * 100, 2) }}%</p>
                    </div>
                    <div class="shadow-xl border p-4 rounded-lg">
                        <h1 class="text-sm font-medium text-gray-500">Sharpe Ratio</h1>
                        <p class="text-2xl font-bold mt-1">{{ number_format($sharpeRatio, 2) }}</p>
                    </div>
                    <div class="shadow-xl border p-4 rounded-lg">
                        <h1 class="text-sm font-medium text-gray-500">Maximum Drawdown</h1>
                        <p class="text-2xl font-bold mt-1">{{ number_format($maxDrawdown * 100, 2) }}%</p>
                    </div>
                    <div class="shadow-xl border p-4 rounded-lg">
                        <h1 class="text-sm font-medium text-gray-500">Calmar Ratio</h1>
                        <p class="text-2xl font-bold mt-1">{{ number_format($calmarRatio, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function downloadSampleData() {
            window.open('{{ asset("sample_data.csv") }}', "_blank")
        }

        const ctx = document.getElementById('equityChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($dates),
                datasets: [{
                    label: 'Equity',
                    data: @json($equities),
                    borderColor: 'rgb(79, 70, 229)',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.1,
                    pointRadius: 0,
                    borderWidth: 2,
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
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    },
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        },
                        ticks: {
                            maxTicksLimit: 12,
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Equity'
                        },
                    }
                }
            }
        });
    </script>
</x-app-layout>
