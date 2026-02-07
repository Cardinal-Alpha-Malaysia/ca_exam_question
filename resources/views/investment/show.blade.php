<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Investment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="mb-4 rounded-md bg-red-50 p-4 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <a href="{{ route('investments.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('← Back to investments') }}</a>
                    </div>

                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">ID</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $data['id'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">UID</dt>
                            <dd class="mt-1 text-sm text-gray-600 font-mono">{{ $data['uid'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Start date</dt>
                            <dd class="mt-1 text-sm text-gray-600">{{ isset($data['start_date']) ? \Carbon\Carbon::parse($data['start_date'])->format('M j, Y') : '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Capital amount</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ isset($data['capital_amount']) ? number_format((float) $data['capital_amount']) : '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Status</dt>
                            <dd class="mt-1">
                                @php $status = $data['status'] ?? ''; @endphp
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $status === 'active' ? 'bg-green-100 text-green-800' : ($status === 'inactive' ? 'bg-gray-100 text-gray-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ $status ?: '—' }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Created</dt>
                            <dd class="mt-1 text-sm text-gray-600">{{ isset($data['created_at']) ? \Carbon\Carbon::parse($data['created_at'])->format('M j, Y H:i') : '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Updated</dt>
                            <dd class="mt-1 text-sm text-gray-600">{{ isset($data['updated_at']) ? \Carbon\Carbon::parse($data['updated_at'])->format('M j, Y H:i') : '—' }}</dd>
                        </div>
                    </dl>

                    @if (!empty($data['fund']) || !empty($data['investor']))
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                @if (!empty($data['fund']))
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">{{ __('Fund') }}</h3>
                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <p class="text-sm font-medium text-gray-900">{{ $data['fund']['name'] ?? '—' }}</p>
                                            <p class="text-xs text-gray-500 mt-1">ID: {{ $data['fund']['id'] ?? '—' }}</p>
                                            <a href="{{ route('funds.show', $data['fund']['id'] ?? '') }}" class="text-xs text-indigo-600 hover:text-indigo-800 mt-2 inline-block">{{ __('View fund') }}</a>
                                        </div>
                                    </div>
                                @endif
                                @if (!empty($data['investor']))
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">{{ __('Investor') }}</h3>
                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <p class="text-sm font-medium text-gray-900">{{ $data['investor']['name'] ?? '—' }}</p>
                                            <p class="text-xs text-gray-600">{{ $data['investor']['email'] ?? '—' }}</p>
                                            <p class="text-xs text-gray-500 mt-1">{{ $data['investor']['contact_number'] ?? '' }}</p>
                                            <a href="{{ route('investors.show', $data['investor']['id'] ?? '') }}" class="text-xs text-indigo-600 hover:text-indigo-800 mt-2 inline-block">{{ __('View investor') }}</a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
