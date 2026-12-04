<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500 uppercase">Products</p>
                    <p class="text-2xl font-bold">{{ $productCount }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500 uppercase">Inventory Value</p>
                    <p class="text-2xl font-bold">{{ number_format($inventoryValue, 2) }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500 uppercase">Low Stock</p>
                    <p class="text-2xl font-bold {{ $lowStock->count() > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $lowStock->count() }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500 uppercase">Pending Purchase Orders</p>
                    <p class="text-2xl font-bold">{{ $pendingPurchaseOrders }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500 uppercase">Pending Sales Orders</p>
                    <p class="text-2xl font-bold">{{ $pendingSalesOrders }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold">Low Stock Alerts</h3>
                        <a href="{{ route('admin.reports.index') }}" class="text-sm text-indigo-600">View report</a>
                    </div>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-2 text-left">Product</th>
                                <th class="p-2 text-left">Quantity</th>
                                <th class="p-2 text-left">Minimum</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowStock->take(5) as $stock)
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
                    <h3 class="text-lg font-semibold mb-3">Recent Stock Movements</h3>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-2 text-left">Product</th>
                                <th class="p-2 text-left">Type</th>
                                <th class="p-2 text-left">Qty</th>
                                <th class="p-2 text-left">By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentMovements as $movement)
                                <tr class="border-t">
                                    <td class="p-2">{{ $movement->product?->name }}</td>
                                    <td class="p-2">{{ ucfirst($movement->type) }}</td>
                                    <td class="p-2">{{ $movement->quantity }}</td>
                                    <td class="p-2">{{ $movement->user?->name ?? 'System' }}</td>
                                </tr>
                            @empty
                                <tr class="border-t">
                                    <td colspan="4" class="p-2 text-gray-500">No movements yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold">Recent Purchase Orders</h3>
                        <a href="{{ route('admin.purchaseorders.index') }}" class="text-sm text-indigo-600">View all</a>
                    </div>
                    <ul class="divide-y text-sm">
                        @forelse ($recentPurchaseOrders as $order)
                            <li class="py-2">
                                #{{ $order->id }} — {{ $order->supplier?->name }} — {{ ucfirst($order->status) }} — {{ $order->date }}
                            </li>
                        @empty
                            <li class="py-2 text-gray-500">No purchase orders.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold">Recent Sales Orders</h3>
                        <a href="{{ route('admin.salesorders.index') }}" class="text-sm text-indigo-600">View all</a>
                    </div>
                    <ul class="divide-y text-sm">
                        @forelse ($recentSalesOrders as $order)
                            <li class="py-2">
                                #{{ $order->id }} — {{ $order->customer_name }} — {{ ucfirst($order->status) }} — {{ $order->date }}
                            </li>
                        @empty
                            <li class="py-2 text-gray-500">No sales orders.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
