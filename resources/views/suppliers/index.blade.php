<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Suppliers
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                        <a href="{{ route('admin.suppliers.create') }}" class="inline-block px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Create New Supplier
                        </a>

                        <form method="GET" action="{{ route('admin.suppliers.index') }}" class="flex items-center gap-2">
                            <x-text-input type="search" name="q" :value="$search" placeholder="Search suppliers" class="w-64" />
                            <x-primary-button type="submit">Search</x-primary-button>
                        </form>
                    </div>

                    <table class="w-full border-separate border-spacing-2">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                    Supplier Name
                                </th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                    Contact
                                </th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                    Products
                                </th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suppliers as $supplier)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap border-b border-gray-200 text-sm font-medium">
                                    {{ $supplier->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap border-b border-gray-200 text-sm">
                                    {{ $supplier->contact_info }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap border-b border-gray-200 text-sm">
                                    {{ $supplier->products_count }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap border-b border-gray-200 text-sm font-medium">
                                    <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="text-indigo-600 hover:text-indigo-900">
                                        {{ __('Edit') }}
                                    </a>
                                    <a href="{{ route('admin.suppliers.show', $supplier) }}" class="text-indigo-600 hover:text-indigo-900 ml-2">
                                        {{ __('View') }}
                                    </a>
                                    <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" class="inline-block ml-2">
                                        @csrf
                                        @method('DELETE')

                                        <x-danger-button type="submit">
                                            {{ __('Delete') }}
                                        </x-danger-button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-sm text-gray-500">No suppliers yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">{{ $suppliers->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
