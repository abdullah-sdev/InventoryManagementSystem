<x-app-layout>
    <div class="max-w-4xl mx-auto py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Purchase Order #{{ $order->id }}</h1>
            <a href="{{ route('admin.purchaseorders.index') }}" class="text-gray-600">Back</a>
        </div>

        <div class="bg-white shadow rounded p-6 mb-6">
            <p><strong>Supplier:</strong> {{ $order->supplier?->name }}</p>
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            <p><strong>Date:</strong> {{ $order->date }}</p>
        </div>

        <div class="bg-white shadow rounded p-6 mb-6">
            <h2 class="text-lg font-semibold mb-3">Items</h2>
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2 text-left">Product</th>
                        <th class="p-2 text-left">Quantity</th>
                        <th class="p-2 text-left">Unit Price</th>
                        <th class="p-2 text-left">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr class="border-t">
                            <td class="p-2">{{ $item->product?->name }}</td>
                            <td class="p-2">{{ $item->quantity }}</td>
                            <td class="p-2">{{ number_format($item->unit_price, 2) }}</td>
                            <td class="p-2">{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="mt-4 text-right font-semibold">
                Total: {{ number_format($order->total, 2) }}
            </p>
        </div>

        @if ($order->status !== 'received')
            <form action="{{ route('admin.purchaseorders.receive', $order) }}" method="POST">
                @csrf
                <button class="bg-green-600 text-white px-6 py-2 rounded" onclick="return confirm('Mark as received? Stock will be updated.')">
                    Mark as Received
                </button>
            </form>
        @endif
    </div>
</x-app-layout>
