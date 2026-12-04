<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reports
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="bg-white shadow-sm sm:rounded-lg p-6 flex flex-wrap items-end gap-4">
                <div>
                    <x-input-label for="from" :value="__('Orders from')" />
                    <x-text-input id="from" type="date" name="from" :value="$from" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="to" :value="__('Orders to')" />
                    <x-text-input id="to" type="date" name="to" :value="$to" class="mt-1" />
                </div>
                <x-primary-button type="submit">Filter orders</x-primary-button>
                @if ($from || $to)
                    <a href="{{ route('admin.reports.index') }}" class="text-sm text-gray-600">Clear</a>
                @endif
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500 uppercase">Inventory Value</p>
                    <p class="text-2xl font-bold">{{ number_format($inventoryValue, 2) }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500 uppercase">Low Stock Items</p>
                    <p class="text-2xl font-bold {{ $lowStock->count() > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $lowStock->count() }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500 uppercase">Stock Records</p>
                    <p class="text-2xl font-bold">{{ $stockCount }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-3">Low Stock Alerts</h3>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 text-left">Product</th>
                            <th class="p-2 text-left">Quantity</th>
                            <th class="p-2 text-left">Minimum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lowStock as $stock)
                            <tr class="border-t">
                                <td class="p-2">{{ $stock->product?->name }}</td>
                                <td class="p-2 text-red-600 font-semibold">{{ $stock->quantity }}</td>
                                <td class="p-2">{{ $stock->minimum_quantity }}</td>
                            </tr>
                        @empty
                            <tr class="border-t">
                                <td colspan="3" class="p-2 text-gray-500">No low stock items.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-3">Inventory</h3>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 text-left">Product</th>
                            <th class="p-2 text-left">SKU</th>
                            <th class="p-2 text-left">Quantity</th>
                            <th class="p-2 text-left">Unit Price</th>
                            <th class="p-2 text-left">Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stocks as $stock)
                            <tr class="border-t">
                                <td class="p-2">{{ $stock->product?->name }}</td>
                                <td class="p-2">{{ $stock->product?->SKU }}</td>
                                <td class="p-2">{{ $stock->quantity }}</td>
                                <td class="p-2">{{ number_format($stock->product?->price ?? 0, 2) }}</td>
                                <td class="p-2">{{ number_format($stock->quantity * ($stock->product?->price ?? 0), 2) }}</td>
                            </tr>
                        @empty
                            <tr class="border-t">
                                <td colspan="5" class="p-2 text-gray-500">No stock records.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $stocks->links() }}</div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-3">Recent Purchase Orders</h3>
                    <ul class="divide-y">
                        @forelse ($purchaseOrders as $order)
                            <li class="py-2 text-sm">
                                #{{ $order->id }} — {{ $order->supplier?->name }} — {{ ucfirst($order->status) }} — {{ $order->date }}
                            </li>
                        @empty
                            <li class="py-2 text-sm text-gray-500">No purchase orders.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-3">Recent Sales Orders</h3>
                    <ul class="divide-y">
                        @forelse ($salesOrders as $order)
                            <li class="py-2 text-sm">
                                #{{ $order->id }} — {{ $order->customer_name }} — {{ ucfirst($order->status) }} — {{ $order->date }}
                            </li>
                        @empty
                            <li class="py-2 text-sm text-gray-500">No sales orders.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
