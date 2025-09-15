<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Results') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="shadow-xl border p-4 rounded-lg">
                            <h3 class="font-semibold mb-2">Annual Return</h3>
                            <p class="text-2xl">{{ is_null($annualReturn) ? '—' : number_format($annualReturn, 4) }}</p>
                        </div>
                        <div class="shadow-xl border p-4 rounded-lg">
                            <h3 class="font-semibold mb-2">Sharpe Ratio</h3>
                            <p class="text-2xl">{{ is_null($sharpe) ? '—' : number_format($sharpe, 4) }}</p>
                        </div>
                        <div class="shadow-xl border p-4 rounded-lg">
                            <h3 class="font-semibold mb-2">Maximum Drawdown</h3>
                            <p class="text-2xl">{{ is_null($maxDrawdown) ? '—' : number_format($maxDrawdown, 4) }}</p>
                        </div>
                        <div class="shadow-xl border p-4 rounded-lg">
                            <h3 class="font-semibold mb-2">Calmar Ratio</h3>
                            <p class="text-2xl">{{ is_null($calmar) ? '—' : number_format($calmar, 4) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


