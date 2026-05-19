<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Halaman Kasir
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="rounded bg-green-100 p-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded bg-red-100 p-3 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-xl p-6">
                <h1 class="text-2xl font-bold mb-6">
                    Daftar Produk
                </h1>

                <form action="{{ route('transaksi') }}" method="GET" class="mb-4 flex gap-3">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Cari produk..."
                        class="border rounded px-3 py-2 w-full md:w-80"
                    >

                    <button type="submit"
                        class="bg-indigo-500 hover:bg-indigo-600 text-white px-5 py-2 rounded">
                        Cari
                    </button>

                    <a href="{{ route('transaksi') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded">
                        Reset
                    </a>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 border text-left">Nama Produk</th>
                                <th class="p-3 border text-left">Harga</th>
                                <th class="p-3 border text-left">Stok</th>
                                <th class="p-3 border text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td class="p-3 border">{{ $product->nama_produk }}</td>
                                    <td class="p-3 border">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                    <td class="p-3 border">{{ $product->stok }}</td>
                                    <td class="p-3 border">
                                        <form action="{{ route('transaksi.add', $product->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                                                tambah
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-3 border text-center text-gray-500">
                                        Belum ada produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-2xl font-bold mb-4">
                    Keranjang
                </h2>

                @if (empty($cart))
                    <p class="text-gray-500">Keranjang masih kosong.</p>
                @else
                    <div class="overflow-x-auto mb-6">
                        <table class="w-full border">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-3 border text-left">Nama Produk</th>
                                    <th class="p-3 border text-left">Harga</th>
                                    <th class="p-3 border text-left">Qty</th>
                                    <th class="p-3 border text-left">Subtotal</th>
                                    <th class="p-3 border text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cart as $item)
                                    <tr>
                                        <td class="p-3 border">{{ $item['nama_produk'] }}</td>
                                        <td class="p-3 border">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                        <td class="p-3 border">{{ $item['qty'] }}</td>
                                        <td class="p-3 border">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                        <td class="p-3 border">
                                            <div class="flex items-center gap-2">
                                                <form action="{{ route('transaksi.decrease', $item['id']) }}" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                                        Kurang
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="text-xl font-bold">
                            Total: Rp {{ number_format($total, 0, ',', '.') }}
                        </div>

                        <form action="{{ route('transaksi.checkout') }}" method="POST" class="flex items-center gap-3">
                            @csrf
                            <input
                                type="text"
                                name="bayar"
                                id="bayar"
                                placeholder="Bayar"
                                class="border rounded px-3 py-2 w-56"
                                required
                            >
                            <button type="submit"
                                class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded">
                                Checkout
                            </button>
                        </form>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <script>
        const bayarInput = document.getElementById('bayar');

        if (bayarInput) {
            bayarInput.addEventListener('input', function (e) {
                let value = e.target.value.replace(/,/g, '');
                value = value.replace(/\D/g, '');
                e.target.value = new Intl.NumberFormat('en-US').format(value);
            });

            bayarInput.form.addEventListener('submit', function () {
                bayarInput.value = bayarInput.value.replace(/,/g, '');
            });
        }
    </script>
</x-app-layout>