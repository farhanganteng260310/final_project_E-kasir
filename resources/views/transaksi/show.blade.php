<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Transaksi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-xl p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl font-bold">
                            Transaksi #{{ $transaction->id }}
                        </h1>
                        <p class="text-sm text-gray-500">Tanggal: {{ $transaction->tanggal }}</p>
                        <p class="text-sm text-gray-500">Kasir: {{ $transaction->user->name ?? '-' }}</p>
                    </div>

                    <div class="text-right">
                        <p class="text-sm text-gray-500">Total</p>
                        <p class="text-lg font-bold">
                            Rp {{ number_format($transaction->total, 0, ',', '.') }}
                        </p>

                        <p class="text-sm text-gray-500 mt-2">Bayar</p>
                        <p class="font-semibold">
                            Rp {{ number_format($transaction->bayar, 0, ',', '.') }}
                        </p>

                        <p class="text-sm text-gray-500 mt-2">Kembalian</p>
                        <p class="font-semibold text-green-600">
                            Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 border text-left">Nama Produk</th>
                                <th class="p-3 border text-left">Harga</th>
                                <th class="p-3 border text-left">Qty</th>
                                <th class="p-3 border text-left">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaction->details as $detail)
                                <tr>
                                    <td class="p-3 border">
                                        {{ $detail->product->nama_produk ?? '-' }}
                                    </td>
                                    <td class="p-3 border">
                                        Rp {{ number_format($detail->product->harga ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3 border">
                                        {{ $detail->qty }}
                                    </td>
                                    <td class="p-3 border">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

               <div class="mt-6 flex items-center gap-3">

                        <button onclick="window.print()"
                            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                            Print
                        </button>

                        <a href="{{ route('transaksi.history') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            Kembali
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>