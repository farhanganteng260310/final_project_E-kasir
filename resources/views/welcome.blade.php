<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Kasir - Sistem Kasir</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-slate-950 text-white antialiased">
    <div class="relative overflow-hidden">
        <!-- Background Glow -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(59,130,246,0.25),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(168,85,247,0.18),_transparent_35%)]"></div>

        <!-- Navbar -->
        <header class="relative z-10">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <a href="/" class="flex items-center gap-3">
                        <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/25">
                            <span class="text-xl font-black">K</span>
                        </div>
                        <div>
                            <p class="text-lg font-bold leading-tight">KasirPro</p>
                            <p class="text-xs text-slate-400">Simple • Fast • Clean</p>
                        </div>
                    </a>

                    <nav class="hidden md:flex items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="px-5 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/10 transition">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="px-5 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/10 transition">
                                Login
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="px-5 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 transition shadow-lg shadow-blue-500/20">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </nav>
                </div>
            </div>
        </header>

        <!-- Hero -->
        <main class="relative z-10">
            <section class="max-w-7xl mx-auto px-6 pt-10 pb-20">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm text-slate-200 mb-6">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Sistem kasir modern untuk usaha kecil dan sekolah
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black leading-tight">
                            Kelola transaksi dengan
                            <span class="bg-gradient-to-r from-sky-400 via-blue-400 to-indigo-400 bg-clip-text text-transparent">
                                cepat, rapi, dan profesional
                            </span>
                        </h1>

                        <p class="mt-6 text-lg text-slate-300 max-w-xl leading-8">
                            KasirPro membantu kamu mengelola produk, kategori, transaksi, stok, kembalian, dan histori penjualan dalam satu dashboard yang simpel dan enak dipakai.
                        </p>

                        <div class="mt-8 flex flex-col sm:flex-row gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}"
                                   class="inline-flex justify-center items-center px-7 py-4 rounded-2xl bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 font-semibold shadow-xl shadow-blue-500/25 transition">
                                    Masuk ke Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                   class="inline-flex justify-center items-center px-7 py-4 rounded-2xl bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 font-semibold shadow-xl shadow-blue-500/25 transition">
                                    Mulai Login
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                       class="inline-flex justify-center items-center px-7 py-4 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/10 font-semibold transition">
                                        Daftar Akun
                                    </a>
                                @endif
                            @endauth
                        </div>

                        <div class="mt-8 flex items-center gap-8 text-sm text-slate-400">
                            <div>
                                <p class="text-white font-bold text-xl">+4</p>
                                <p>Menu utama</p>
                            </div>
                            <div>
                                <p class="text-white font-bold text-xl">100%</p>
                                <p>Responsive</p>
                            </div>
                            <div>
                                <p class="text-white font-bold text-xl">Live</p>
                                <p>Transaksi real-time</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="absolute -inset-4 bg-gradient-to-r from-blue-500/20 to-purple-500/20 blur-3xl rounded-full"></div>

                        <div class="relative rounded-3xl border border-white/10 bg-white/10 backdrop-blur-xl shadow-2xl overflow-hidden">
                            <div class="p-6 border-b border-white/10">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-slate-300">Dashboard Overview</p>
                                        <h2 class="text-2xl font-bold mt-1">Sistem Kasir</h2>
                                    </div>
                                    <div class="px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-300 text-sm border border-emerald-400/20">
                                        Online
                                    </div>
                                </div>
                            </div>

                            <div class="p-6 space-y-5">
                                <div class="grid grid-cols-3 gap-4">
                                    <div class="rounded-2xl bg-slate-900/70 border border-white/10 p-4">
                                        <p class="text-slate-400 text-sm">Produk</p>
                                        <p class="text-2xl font-bold mt-2">110</p>
                                    </div>
                                    <div class="rounded-2xl bg-slate-900/70 border border-white/10 p-4">
                                        <p class="text-slate-400 text-sm">Transaksi</p>
                                        <p class="text-2xl font-bold mt-2">10</p>
                                    </div>
                                    <div class="rounded-2xl bg-slate-900/70 border border-white/10 p-4">
                                        <p class="text-slate-400 text-sm">Pendapatan</p>
                                        <p class="text-2xl font-bold mt-2">Rp 230K</p>
                                    </div>
                                </div>

                                <div class="rounded-2xl bg-slate-900/70 border border-white/10 p-4">
                                    <div class="flex items-center justify-between mb-4">
                                        <p class="font-semibold">Transaksi Terbaru</p>
                                        <p class="text-xs text-slate-400">Today</p>
                                    </div>

                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="text-slate-300">Sari Gandum</span>
                                            <span class="text-emerald-400">+ Rp 6.000</span>
                                        </div>
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="text-slate-300">Chocolatos</span>
                                            <span class="text-emerald-400">+ Rp 16.000</span>
                                        </div>
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="text-slate-300">Minyak Kita</span>
                                            <span class="text-emerald-400">+ Rp 25.000</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div class="rounded-2xl bg-blue-500/15 border border-blue-400/20 p-4">
                                        <p class="text-blue-300 text-sm">Stok</p>
                                        <p class="text-2xl font-bold mt-2">Realtime</p>
                                    </div>
                                    <div class="rounded-2xl bg-purple-500/15 border border-purple-400/20 p-4">
                                        <p class="text-purple-300 text-sm">Histori</p>
                                        <p class="text-2xl font-bold mt-2">Lengkap</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features -->
            <section class="max-w-7xl mx-auto px-6 pb-20">
                <div class="text-center mb-12">
                    <p class="text-sky-400 font-semibold">Fitur Utama</p>
                    <h2 class="text-3xl sm:text-4xl font-black mt-3">Semua yang kamu butuhkan dalam satu tempat</h2>
                </div>

                <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">
                    <div class="rounded-3xl bg-white/10 border border-white/10 p-6 backdrop-blur">
                        <div class="text-3xl mb-4">🛒</div>
                        <h3 class="text-xl font-bold mb-2">Transaksi Cepat</h3>
                        <p class="text-slate-300 text-sm leading-7">Tambah produk ke keranjang, hitung total, bayar, lalu simpan transaksi dengan mudah.</p>
                    </div>

                    <div class="rounded-3xl bg-white/10 border border-white/10 p-6 backdrop-blur">
                        <div class="text-3xl mb-4">📦</div>
                        <h3 class="text-xl font-bold mb-2">Kelola Produk</h3>
                        <p class="text-slate-300 text-sm leading-7">Atur stok, harga, dan data produk lewat halaman admin yang simpel.</p>
                    </div>

                    <div class="rounded-3xl bg-white/10 border border-white/10 p-6 backdrop-blur">
                        <div class="text-3xl mb-4">📄</div>
                        <h3 class="text-xl font-bold mb-2">Histori Transaksi</h3>
                        <p class="text-slate-300 text-sm leading-7">Lihat riwayat penjualan, detail barang, total, bayar, dan kembalian.</p>
                    </div>

                    <div class="rounded-3xl bg-white/10 border border-white/10 p-6 backdrop-blur">
                        <div class="text-3xl mb-4">📊</div>
                        <h3 class="text-xl font-bold mb-2">Dashboard Realtime</h3>
                        <p class="text-slate-300 text-sm leading-7">Pantau total produk, transaksi, dan pendapatan langsung dari dashboard.</p>
                    </div>
                </div>
            </section>

            <!-- CTA -->
            <section class="max-w-7xl mx-auto px-6 pb-24">
                <div class="rounded-3xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 p-8 sm:p-12 shadow-2xl shadow-blue-500/20 border border-white/10">
                    <div class="max-w-3xl">
                        <h2 class="text-3xl sm:text-4xl font-black">
                            Siap dipakai untuk kasir dan usaha kecil kamu
                        </h2>
                        <p class="mt-4 text-slate-100/90 leading-8">
                            Tampilan ini dibuat dengan desain yang modern dan responsif, sehingga cocok untuk digunakan di berbagai perangkat.
                        </p>

                        <div class="mt-8 flex flex-col sm:flex-row gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}"
                                   class="inline-flex justify-center items-center px-7 py-4 rounded-2xl bg-white text-slate-950 font-semibold hover:bg-slate-100 transition">
                                    Buka Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                   class="inline-flex justify-center items-center px-7 py-4 rounded-2xl bg-white text-slate-950 font-semibold hover:bg-slate-100 transition">
                                    Login Sekarang
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                       class="inline-flex justify-center items-center px-7 py-4 rounded-2xl bg-black/20 border border-white/15 font-semibold hover:bg-black/25 transition">
                                        Buat Akun
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>