<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Stock
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-4 text-lg font-semibold">{{ $stock->product?->name }}</p>

                    <form method="POST" action="{{ route('admin.stocks.update', $stock) }}" class="space-y-6">
                        @csrf
                        @method('put')

                        <div>
                            <x-input-label for="quantity" :value="__('Quantity')" />
                            <x-text-input id="quantity" class="mt-1 block w-full" type="number" min="0" name="quantity" :value="old('quantity', $stock->quantity)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('quantity')" />
                        </div>

                        <div>
                            <x-input-label for="minimum_quantity" :value="__('Minimum Quantity')" />
                            <x-text-input id="minimum_quantity" class="mt-1 block w-full" type="number" min="0" name="minimum_quantity" :value="old('minimum_quantity', $stock->minimum_quantity)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('minimum_quantity')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button type="submit">{{ __('Update') }}</x-primary-button>
                            <a href="{{ route('admin.stocks.index') }}" class="inline-block px-4 py-2 bg-red-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
