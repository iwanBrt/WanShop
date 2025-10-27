<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>{{ __("Selamat datang di Panel Admin!") }}</p>

                    <div class="mt-4 space-y-2">
                        <div>
                            <a href="{{ route('admin.categories.index') }}" class="text-blue-500 hover:underline">
                                Kelola Kategori &rarr;
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('admin.products.index') }}" class="text-blue-500 hover:underline">
                                Kelola Produk &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>