@'
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mahsulotlar ro'yxati
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('admin.products.create') }}"
                   class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">
                    + Yangi mahsulot qo'shish
                </a>

                <table class="w-full border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left p-2">#</th>
                            <th class="text-left p-2">Rasm</th>
                            <th class="text-left p-2">Nomi</th>
                            <th class="text-left p-2">Tavsif</th>
                            <th class="text-left p-2">Narx</th>
                            <th class="text-left p-2">Amallar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr class="border-b">
                                <td class="p-2">{{ $loop->iteration }}</td>
                                <td class="p-2">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             class="w-16 h-16 object-cover rounded">
                                    @endif
                                </td>
                                <td class="p-2">{{ $product->name }}</td>
                                <td class="p-2">{{ $product->description }}</td>
                                <td class="p-2">{{ number_format($product->price, 0, '.', ' ') }} so'm</td>
                                <td class="p-2">
                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                          method="POST"
                                          onsubmit="return confirm('O\'chirishni tasdiqlaysizmi?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600">O'chirish</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center text-gray-500">
                                    Hozircha mahsulot yo'q
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
'@ | Out-File -FilePath resources\views\admin\products\index.blade.php -Encoding UTF8
