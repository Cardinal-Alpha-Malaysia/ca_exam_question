<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Investor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="mb-4 rounded-md bg-red-50 p-4 text-red-700">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4 flex gap-4">
                        <a href="{{ route('investors.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('← Back to investors') }}</a>
                        <a href="{{ route('investors.edit', $data['id'] ?? '') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Edit') }}</a>
                    </div>

                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">ID</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $data['id'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Name</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $data['name'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Email</dt>
                            <dd class="mt-1 text-sm text-gray-600">{{ $data['email'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Contact number</dt>
                            <dd class="mt-1 text-sm text-gray-600">{{ $data['contact_number'] ?? '—' }}</dd>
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
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
