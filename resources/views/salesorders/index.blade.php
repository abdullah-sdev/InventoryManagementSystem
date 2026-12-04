<x-app-layout>
    <div class="p-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
            <h1 class="text-2xl font-bold">Sales Orders</h1>
            <a href="{{ route('admin.salesorders.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Create</a>
        </div>

        <form method="GET" action="{{ route('admin.salesorders.index') }}" class="flex flex-wrap items-center gap-3 mb-4">
            <x-text-input type="search" name="q" :value="$search" placeholder="Search customer" class="w-56" />
            <select name="status" class="rounded-md border-gray-300">
                <option value="">All statuses</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="delivered" @selected($status === 'delivered')>Delivered</option>
            </select>
            <x-primary-button type="submit">Filter</x-primary-button>
        </form>

        <table class="min-w-full bg-white shadow-md rounded">
            <thead>
                <tr>
                    <th class="p-2 text-left">ID</th>
                    <th class="p-2 text-left">Customer</th>
                    <th class="p-2 text-left">Status</th>
                    <th class="p-2 text-left">Date</th>
                    <th class="p-2 text-left">Total</th>
                    <th class="p-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-t">
                        <td class="p-2">{{ $order->id }}</td>
                        <td class="p-2">{{ $order->customer_name }}</td>
                        <td class="p-2">{{ ucfirst($order->status) }}</td>
                        <td class="p-2">{{ $order->date }}</td>
                        <td class="p-2">{{ number_format($order->total, 2) }}</td>
                        <td class="p-2">
                            <a href="{{ route('admin.salesorders.show', $order) }}" class="text-blue-600">View</a>
                            @if ($order->status !== 'delivered')
                                <a href="{{ route('admin.salesorders.edit', $order) }}" class="text-indigo-600 ml-2">Edit</a>
                                <form action="{{ route('admin.salesorders.fulfill', $order) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="text-green-600 ml-2" onclick="return confirm('Deliver this order? Stock will be reduced.')">Fulfill</button>
                                </form>
                                <form action="{{ route('admin.salesorders.destroy', $order) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 ml-2" onclick="return confirm('Delete this sales order?')">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="border-t">
                        <td colspan="6" class="p-2 text-gray-500">No sales orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</x-app-layout>
