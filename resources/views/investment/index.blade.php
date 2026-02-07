<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Investments') }}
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
                    @php
                        $items = isset($data['data']) ? $data['data'] : (is_array($data) ? $data : []);
                    @endphp

                    @if (empty($items))
                        <p class="text-gray-500">{{ __('No investments found.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">UID</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start date</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capital</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fund</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Investor</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"></th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($items as $row)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $row['id'] ?? '—' }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600 font-mono">{{ Str::limit($row['uid'] ?? '—', 12) }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">{{ isset($row['start_date']) ? \Carbon\Carbon::parse($row['start_date'])->format('M j, Y') : '—' }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ isset($row['capital_amount']) ? number_format((float) $row['capital_amount']) : '—' }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                @php $status = $row['status'] ?? ''; @endphp
                                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $status === 'active' ? 'bg-green-100 text-green-800' : ($status === 'inactive' ? 'bg-gray-100 text-gray-800' : 'bg-blue-100 text-blue-800') }}">
                                                    {{ $status ?: '—' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-600">{{ $row['fund']['name'] ?? '—' }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600">
                                                {{ $row['investor']['name'] ?? '—' }}
                                                @if (!empty($row['investor']['email']))
                                                    <br><span class="text-gray-400 text-xs">{{ $row['investor']['email'] }}</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ isset($row['created_at']) ? \Carbon\Carbon::parse($row['created_at'])->format('M j, Y') : '—' }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                <a href="{{ route('investments.show', $row['id'] ?? '') }}" class="text-indigo-600 hover:text-indigo-900">{{ __('View') }}</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
