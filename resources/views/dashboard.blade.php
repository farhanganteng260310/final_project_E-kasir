<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Sistem Kasir
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl p-8 text-white shadow mb-8">
                <h1 class="text-4xl font-bold mb-2">
                    Selamat Datang 👋
                </h1>

                <p class="text-lg opacity-90">
                    Kelola transaksi kasir dengan mudah dan cepat.
                </p>
            </div>

            {{-- CARD STATISTIK --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                {{-- TOTAL PRODUK --}}
                <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-blue-500">
                    <p class="text-gray-500 mb-2">
                        Total Produk
                    </p>

                    <h1 class="text-4xl font-bold text-gray-800">
                        {{ $totalProduk }}
                    </h1>
                </div>

                {{-- TOTAL TRANSAKSI --}}
                <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-green-500">
                    <p class="text-gray-500 mb-2">
                        Total Transaksi
                    </p>

                    <h1 class="text-4xl font-bold text-gray-800">
                        {{ $totalTransaksi }}
                    </h1>
                </div>

                {{-- PENDAPATAN --}}
                <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-yellow-500">
                    <p class="text-gray-500 mb-2">
                        Pendapatan
                    </p>

                    <h1 class="text-4xl font-bold text-gray-800">
                        Rp {{ number_format($pendapatan, 0, ',', '.') }}
                    </h1>
                </div>

            </div>

            {{-- MENU --}}
            <div class="bg-white rounded-2xl shadow p-8">

                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Menu Utama
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                    {{-- TRANSAKSI --}}
                    <a href="{{ route('transaksi') }}"
                        class="bg-blue-500 hover:bg-blue-600 transition duration-300 rounded-2xl p-6 text-white shadow-lg">

                        <div class="text-5xl mb-4">
                            🛒
                        </div>

                        <h3 class="text-2xl font-bold mb-2">
                            Transaksi
                        </h3>

                        <p class="opacity-90">
                            Mulai transaksi dan tambah produk ke keranjang.
                        </p>

                    </a>

                    {{-- PRODUK --}}
                    <a href="/admin/products"
                        class="bg-green-500 hover:bg-green-600 transition duration-300 rounded-2xl p-6 text-white shadow-lg">

                        <div class="text-5xl mb-4">
                            📦
                        </div>

                        <h3 class="text-2xl font-bold mb-2">
                            Produk
                        </h3>

                        <p class="opacity-90">
                            Kelola data produk dan stok barang.
                        </p>

                    </a>

                    {{-- KATEGORI --}}
                    <a href="/admin/categories"
                        class="bg-yellow-500 hover:bg-yellow-600 transition duration-300 rounded-2xl p-6 text-white shadow-lg">

                        <div class="text-5xl mb-4">
                            🗂️
                        </div>

                        <h3 class="text-2xl font-bold mb-2">
                            Kategori
                        </h3>

                        <p class="opacity-90">
                            Atur kategori produk kasir.
                        </p>

                    </a>

                    {{-- HISTORI --}}
                    <a href="{{ route('transaksi.history') }}"
                        class="bg-purple-500 hover:bg-purple-600 transition duration-300 rounded-2xl p-6 text-white shadow-lg">

                        <div class="text-5xl mb-4">
                            📄
                        </div>

                        <h3 class="text-2xl font-bold mb-2">
                            Histori
                        </h3>

                        <p class="opacity-90">
                            Lihat riwayat transaksi yang sudah dilakukan.
                        </p>

                    </a>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>