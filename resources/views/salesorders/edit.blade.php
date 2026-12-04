<x-app-layout>
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Edit Sales Order #{{ $salesOrder->id }}</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                <ul class="list-disc ml-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.salesorders.update', $salesOrder) }}" method="POST">
            @csrf
            @method('put')

            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Customer</label>
                <input type="text" name="customer_name" class="w-full border rounded p-2" value="{{ old('customer_name', $salesOrder->customer_name) }}">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold mb-1">Date</label>
                <input type="date" name="date" class="w-full border rounded p-2" value="{{ old('date', $salesOrder->date) }}">
            </div>

            <div class="mb-4">
                <h2 class="text-lg font-semibold mb-2">Items</h2>
                <table class="w-full text-sm table-auto">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2">Product</th>
                            <th class="p-2">Quantity</th>
                            <th class="p-2">Price</th>
                            <th class="p-2"></th>
                        </tr>
                    </thead>
                    <tbody id="items-table">
                        @foreach ($salesOrder->items as $index => $item)
                            <tr>
                                <td class="p-2">
                                    <select name="items[{{ $index }}][product_id]" class="border rounded p-2 w-full">
                                        <option value="">-- Select Product --</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}" {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }} ({{ $product->stock?->quantity ?? 0 }} in stock)
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="p-2">
                                    <input type="number" name="items[{{ $index }}][quantity]" class="border rounded p-2 w-full" min="1" value="{{ $item->quantity }}">
                                </td>
                                <td class="p-2">
                                    <input type="number" name="items[{{ $index }}][price]" class="border rounded p-2 w-full" step="0.01" min="0" value="{{ $item->price }}">
                                </td>
                                <td class="p-2 text-center">
                                    <button type="button" class="remove-row text-red-600 font-bold">&times;</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <button type="button" id="add-item" class="mt-3 bg-green-500 text-white px-4 py-2 rounded text-sm">
                    + Add Item
                </button>
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Update Sales Order</button>
                <a href="{{ route('admin.salesorders.index') }}" class="ml-3 text-gray-600">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        let itemIndex = {{ $salesOrder->items->count() }};

        document.getElementById('add-item').addEventListener('click', function () {
            const row = `
                <tr>
                    <td class="p-2">
                        <select name="items[${itemIndex}][product_id]" class="border rounded p-2 w-full">
                            <option value="">-- Select Product --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->stock?->quantity ?? 0 }} in stock)</option>
                            @endforeach
                        </select>
                    </td>
                    <td class="p-2">
                        <input type="number" name="items[${itemIndex}][quantity]" class="border rounded p-2 w-full" min="1">
                    </td>
                    <td class="p-2">
                        <input type="number" name="items[${itemIndex}][price]" class="border rounded p-2 w-full" step="0.01" min="0">
                    </td>
                    <td class="p-2 text-center">
                        <button type="button" class="remove-row text-red-600 font-bold">&times;</button>
                    </td>
                </tr>
            `;
            document.getElementById('items-table').insertAdjacentHTML('beforeend', row);
            itemIndex++;
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('tr').remove();
            }
        });
    </script>
</x-app-layout>
