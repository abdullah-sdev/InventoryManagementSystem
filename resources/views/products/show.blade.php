<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            View Product
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h2>
                    <p class="text-gray-600">{{ $product->category?->name }} | {{ $product->supplier?->name }}</p>
                    <p class="text-gray-600">SKU: {{ $product->SKU }}</p>
                    <p class="text-3xl font-bold text-gray-900 mt-4">{{ number_format($product->price, 2) }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-2">Stock</h3>
                    @if ($product->stock)
                        <p>
                            Quantity:
                            <span class="{{ $product->stock->quantity <= $product->stock->minimum_quantity ? 'text-red-600 font-semibold' : 'text-gray-900' }}">
                                {{ $product->stock->quantity }}
                            </span>
                            (minimum {{ $product->stock->minimum_quantity }})
                        </p>
                        @if ($product->stock->quantity <= $product->stock->minimum_quantity)
                            <p class="text-red-600 font-semibold">Low stock</p>
                        @endif
                    @else
                        <p class="text-gray-500">No stock record.</p>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-2">Stock Movements</h3>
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
                            @forelse ($product->stockMovements as $movement)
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
        </div>
    </div>
</x-app-layout>
