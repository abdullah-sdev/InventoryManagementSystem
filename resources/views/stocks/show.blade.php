<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Stock Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold">{{ $stock->product?->name }}</h3>
                    <p>Quantity: {{ $stock->quantity }}</p>
                    <p>Minimum: {{ $stock->minimum_quantity }}</p>
                    @if ($stock->quantity <= $stock->minimum_quantity)
                        <p class="text-red-600 font-semibold">Low stock</p>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h4 class="text-lg font-semibold mb-2">Movement History</h4>
                    <table class="w-full border-separate border-spacing-2">
                        <thead>
                            <tr>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase">By</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($stock->product?->stockMovements ?? [] as $movement)
                                <tr>
                                    <td class="text-sm">{{ $movement->created_at?->format('Y-m-d H:i') }}</td>
                                    <td class="text-sm">{{ ucfirst($movement->type) }}</td>
                                    <td class="text-sm">{{ $movement->quantity }}</td>
                                    <td class="text-sm">{{ $movement->user?->name ?? 'System' }}</td>
                                    <td class="text-sm">{{ $movement->reason }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-sm text-gray-500">No movements yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <a href="{{ route('admin.stocks.index') }}" class="text-indigo-600">Back to stocks</a>
        </div>
    </div>
</x-app-layout>
