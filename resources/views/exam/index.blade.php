<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Exam Overview') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="font-semibold mb-2">Data Collection Status</h3>
                        @if ($dataAvailable)
                            <span class="inline-block px-3 py-1 text-sm bg-green-100 text-green-800 rounded">Sample data available</span>
                        @else
                            <span class="inline-block px-3 py-1 text-sm bg-yellow-100 text-yellow-800 rounded">No data found. <a href="{{ asset('sample_data.csv') }}" class="underline">Download sample</a></span>
                        @endif
                    </div>

                    <div class="mb-6">
                        <h3 class="font-semibold mb-2">Equity Curve</h3>
                        <div class="w-full" style="height: 360px;">
                            <canvas id="equityChart"></canvas>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="font-semibold mb-2">Financial Metrics</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="shadow border p-4 rounded">
                                <div class="text-sm text-gray-600">Annual Return</div>
                                <div class="text-2xl">{{ is_null($annualReturn) ? '—' : number_format($annualReturn, 4) }}</div>
                            </div>
                            <div class="shadow border p-4 rounded">
                                <div class="text-sm text-gray-600">Sharpe Ratio</div>
                                <div class="text-2xl">{{ is_null($sharpe) ? '—' : number_format($sharpe, 4) }}</div>
                            </div>
                            <div class="shadow border p-4 rounded">
                                <div class="text-sm text-gray-600">Maximum Drawdown</div>
                                <div class="text-2xl">{{ is_null($maxDrawdown) ? '—' : number_format($maxDrawdown, 4) }}</div>
                            </div>
                            <div class="shadow border p-4 rounded">
                                <div class="text-sm text-gray-600">Calmar Ratio</div>
                                <div class="text-2xl">{{ is_null($calmar) ? '—' : number_format($calmar, 4) }}</div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold mb-2">Quick Links</h3>
                        <ul class="list-disc pl-6">
                            <li><a class="text-blue-600 underline" href="{{ route('graph.index') }}">Equity Curve Page</a></li>
                            <li><a class="text-blue-600 underline" href="{{ route('graph.results') }}">Financial Metrics Page</a></li>
                            <li><a class="text-blue-600 underline" href="{{ route('investors.index') }}">Investors</a></li>
                            <li><a class="text-blue-600 underline" href="{{ route('funds.index') }}">Funds</a></li>
                            <li><a class="text-blue-600 underline" href="{{ route('investments.index') }}">Investments</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const labels = @json($labels ?? []);
        const equity = @json($equity ?? []);

        if (labels.length && equity.length) {
            const ctx = document.getElementById('equityChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Equity',
                        data: equity,
                        borderColor: 'rgb(16, 185, 129)',
                        backgroundColor: 'rgba(16, 185, 129, 0.2)',
                        pointRadius: 0,
                        tension: 0.2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { title: { display: true, text: 'Date' } },
                        y: { title: { display: true, text: 'Equity' } }
                    },
                    plugins: { legend: { display: true } }
                }
            });
        }
    </script>
</x-app-layout>


