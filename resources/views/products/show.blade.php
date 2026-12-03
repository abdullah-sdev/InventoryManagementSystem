<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            View Product
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 gap-6">
                        <div class="bg-white p-6">
                            <h2 class="text-2xl font-bold text-gray-900">
                                {{ $product->name }}
                            </h2>
                            <p class="text-gray-600">
                                {{ $product->category->name }} | {{ $product->supplier->name }}
                            </p>
                        </div>
                        <div class="bg-white p-6">
                            <h2 class="text-2xl font-bold text-gray-900">
                                Price
                            </h2>
                            <p class="text-3xl font-bold text-gray-900">
                                {{ number_format($product->price, 2) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
