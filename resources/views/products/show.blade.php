<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold mb-4">{{ $product->name }}</h3>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <p class="text-gray-600 font-semibold">Harga:</p>
                                <p class="text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 font-semibold">Stok:</p>
                                <p class="text-xl">{{ $product->stock }} unit</p>
                            </div>
                        </div>

                        @if($product->description)
                            <div class="mb-4">
                                <p class="text-gray-600 font-semibold">Deskripsi:</p>
                                <p class="mt-2">{{ $product->description }}</p>
                            </div>
                        @endif

                        <div class="text-sm text-gray-500 mb-4">
                            <p>Dibuat: {{ $product->created_at->format('d M Y H:i') }}</p>
                            <p>Terakhir diupdate: {{ $product->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="flex space-x-4">
                        <a href="{{ route('products.edit', $product) }}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            Edit
                        </a>
                        <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Kembali
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
