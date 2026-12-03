<x-app-layout>
    <div class="p-4">
        <div class="flex justify-between mb-4">
            <h1 class="text-2xl font-bold">Purchase Orders</h1>
            <a href="{{ route('admin.purchaseorders.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Create</a>
        </div>

        <table class="min-w-full bg-white shadow-md rounded">
            <thead>
                <tr>
                    <th class="p-2 text-left">ID</th>
                    <th class="p-2 text-left">Supplier</th>
                    <th class="p-2 text-left">Status</th>
                    <th class="p-2 text-left">Date</th>
                    <th class="p-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-t">
                        <td class="p-2">{{ $order->id }}</td>
                        <td class="p-2">{{ $order->supplier->name }}</td>
                        <td class="p-2">{{ ucfirst($order->status) }}</td>
                        <td class="p-2">{{ $order->date }}</td>
                        <td class="p-2">
                            <a href="{{ route('admin.purchaseorders.show', $order) }}" class="text-blue-600">View</a>
                            @if ($order->status !== 'received')
                            {{-- <form action="{{ route('admin.purchaseorders.receive', $order) }}" method="POST" class="inline">
                                @csrf
                                <button class="text-green-600 ml-2" onclick="return confirm('Mark as received?')">Receive</button>
                            </form> --}}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</x-app-layout>
