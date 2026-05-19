<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
    $search = $request->query('search');

    $products = Product::when($search, function ($query, $search) {
        $query->where('nama_produk', 'like', '%' . $search . '%');
    })->get();

    $cart = session('cart', []);
    $total = collect($cart)->sum('subtotal');

    return view('transaksi.index', compact('products', 'cart', 'total', 'search'));
    }

    public function add(Product $product)
    {
        $cart = session()->get('cart', []);

        $currentQty = $cart[$product->id]['qty'] ?? 0;

        if ($currentQty >= $product->stok) {
            return back()->with('error', 'Stok produk tidak cukup.');
        }

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += 1;
            $cart[$product->id]['subtotal'] = $cart[$product->id]['qty'] * $product->harga;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'harga' => $product->harga,
                'qty' => 1,
                'subtotal' => $product->harga,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function decrease(Product $product)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$product->id])) {
            return back()->with('error', 'Produk tidak ada di keranjang.');
        }

        if ($cart[$product->id]['qty'] <= 1) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);

            return back()->with('success', 'Produk dihapus dari keranjang.');
        }

        $cart[$product->id]['qty'] -= 1;
        $cart[$product->id]['subtotal'] = $cart[$product->id]['qty'] * $product->harga;

        session()->put('cart', $cart);

        return back()->with('success', 'Qty produk berhasil dikurangi.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'bayar' => ['required', 'integer', 'min:0'],
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        $total = collect($cart)->sum('subtotal');

        if ($request->bayar < $total) {
            return back()->with('error', 'Uang bayar kurang.');
        }

        $kembalian = $request->bayar - $total;

        DB::transaction(function () use ($cart, $total, $request) {
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'total' => $total,
                'bayar' => $request->bayar,
                'kembalian' => $request->bayar - $total,
                'tanggal' => now()->toDateString(),
            ]);

            foreach ($cart as $item) {
                $product = Product::where('id', $item['id'])->lockForUpdate()->first();

                if (!$product || $product->stok < $item['qty']) {
                    abort(400, 'Stok produk tidak cukup saat checkout.');
                }

                $product->decrement('stok', $item['qty']);

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'subtotal' => $item['subtotal'],
                ]);
            }
        });

        session()->forget('cart');

        return redirect()
            ->route('transaksi')
            ->with('success', 'Transaksi berhasil disimpan. Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'));
    }

    public function history()
    {
        $transactions = Transaction::with(['user', 'details.product'])
            ->latest()
            ->paginate(10);

        return view('transaksi.history', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'details.product']);

        return view('transaksi.show', compact('transaction'));
    }

    public function destroy(Transaction $transaction)
    {
    $transaction->details()->delete();
    $transaction->delete();

    return redirect()
        ->route('transaksi.history')
        ->with('success', 'Transaksi berhasil dihapus.');
    }
};