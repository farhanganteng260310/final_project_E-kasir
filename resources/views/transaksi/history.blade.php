<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Histori Transaksi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-xl p-6">
                <h1 class="text-2xl font-bold mb-6">
                    Daftar Histori Transaksi
                </h1>

                @if (session('success'))
                    <div class="mb-4 rounded bg-green-100 p-3 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($transactions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full border">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-3 border text-left">No</th>
                                    <th class="p-3 border text-left">Tanggal</th>
                                    <th class="p-3 border text-left">Kasir</th>
                                    <th class="p-3 border text-left">Total</th>
                                    <th class="p-3 border text-left">Bayar</th>
                                    <th class="p-3 border text-left">Kembalian</th>
                                    <th class="p-3 border text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $transaction)
                                    <tr>
                                        <td class="p-3 border">{{ $loop->iteration }}</td>
                                        <td class="p-3 border">{{ $transaction->tanggal }}</td>
                                        <td class="p-3 border">{{ $transaction->user->name ?? '-' }}</td>
                                        <td class="p-3 border">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                        <td class="p-3 border">Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</td>
                                        <td class="p-3 border text-green-600">
                                            Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}
                                        </td>
                                        <td class="p-3 border">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('transaksi.show', $transaction->id) }}"
                                                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                                                    Show Detail
                                                </a>

                                                <form action="{{ route('transaksi.destroy', $transaction->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin mau hapus transaksi ini?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $transactions->links() }}
                    </div>
                @else
                    <p class="text-gray-500">
                        Belum ada histori transaksi.
                    </p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>