<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Supplier Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold">{{ $supplier->name }}</h3>
                    <p class="text-gray-600">{{ $supplier->contact_info }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h4 class="text-lg font-semibold mb-3">Products</h4>
                    <ul class="list-disc ml-6">
                        @forelse ($supplier->products as $product)
                            <li>{{ $product->name }} ({{ $product->SKU }})</li>
                        @empty
                            <li class="list-none text-gray-500">No products.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h4 class="text-lg font-semibold mb-3">Purchase Orders</h4>
                    <ul class="list-disc ml-6">
                        @forelse ($supplier->purchaseOrders as $order)
                            <li>#{{ $order->id }} — {{ ucfirst($order->status) }} — {{ $order->date }}</li>
                        @empty
                            <li class="list-none text-gray-500">No purchase orders.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <a href="{{ route('admin.suppliers.index') }}" class="text-indigo-600">Back to suppliers</a>
        </div>
    </div>
</x-app-layout>
