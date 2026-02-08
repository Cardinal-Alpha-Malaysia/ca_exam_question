<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Search Investors') }}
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
                    <form method="GET" action="{{ route('investors.search') }}" class="mb-6 flex gap-2 flex-wrap items-end">
                        <div class="min-w-[140px]">
                            <label for="search_type" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Search by') }}</label>
                            <select name="search_type" id="search_type" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="name" {{ old('search_type', $searchType ?? 'name') === 'name' ? 'selected' : '' }}>{{ __('Name') }}</option>
                                <option value="email" {{ old('search_type', $searchType ?? '') === 'email' ? 'selected' : '' }}>{{ __('Email') }}</option>
                                <option value="contact_number" {{ old('search_type', $searchType ?? '') === 'contact_number' ? 'selected' : '' }}>{{ __('Contact number') }}</option>
                            </select>
                        </div>
                        <div class="flex-1 min-w-[200px]">
                            <label for="value" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Value') }}</label>
                            <input type="text" name="value" id="value" value="{{ old('value', $value ?? '') }}" placeholder="{{ __('e.g. John') }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Search') }}
                        </button>
                        <a href="{{ route('investors.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
                            {{ __('Back to list') }}
                        </a>
                    </form>

                    @php
                        $items = isset($data['data']) ? $data['data'] : (is_array($data) ? $data : []);
                    @endphp

                    @if (($value ?? '') !== '' && empty($items))
                        <p class="text-gray-500">{{ __('No investors match your search.') }}</p>
                    @elseif (($value ?? '') === '')
                        <p class="text-gray-500">{{ __('Choose a field and enter a value above.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Updated</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"></th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($items as $row)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $row['id'] ?? '—' }}</td>
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $row['name'] ?? '—' }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600">{{ $row['email'] ?? '—' }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">{{ $row['contact_number'] ?? '—' }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ isset($row['created_at']) ? \Carbon\Carbon::parse($row['created_at'])->format('M j, Y H:i') : '—' }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ isset($row['updated_at']) ? \Carbon\Carbon::parse($row['updated_at'])->format('M j, Y H:i') : '—' }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                <a href="{{ route('investors.show', $row['id'] ?? '') }}" class="text-indigo-600 hover:text-indigo-900">{{ __('View') }}</a>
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
