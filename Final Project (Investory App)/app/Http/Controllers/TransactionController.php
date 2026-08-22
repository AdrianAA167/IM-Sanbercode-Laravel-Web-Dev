<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * GET /transaction
     * Menampilkan list transaksi barang masuk (in) dan keluar (out).
     */
    public function index()
    {
        $transactions = Transaction::with(['product', 'user'])->latest()->get();

        return view('pages.transaction.index', compact('transactions'));
    }

    /**
     * GET /transaction/create
     * Bisa diakses langsung, atau dengan query ?product_id=xx supaya product sudah terpilih.
     */
    public function create(Request $request)
    {
        $products = Product::all();
        $selectedProductId = $request->query('product_id');

        return view('pages.transaction.create', compact('products', 'selectedProductId'));
    }

    /**
     * POST /transaction
     * Menyimpan transaksi baru sekaligus menyesuaikan stock product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out',
            'amount'     => 'required|integer|min:1',
            'notes'      => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($validated['type'] === 'out' && $validated['amount'] > $product->stock) {
            return back()->withErrors([
                'amount' => 'Jumlah keluar melebihi stok yang tersedia (stok saat ini: ' . $product->stock . ').',
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $product) {
            Transaction::create([
                'product_id' => $validated['product_id'],
                'user_id'    => auth()->id(),
                'type'       => $validated['type'],
                'amount'     => $validated['amount'],
                'notes'      => $validated['notes'] ?? null,
            ]);

            if ($validated['type'] === 'in') {
                $product->increment('stock', $validated['amount']);
            } else {
                $product->decrement('stock', $validated['amount']);
            }
        });

        return redirect()->route('transaction.index')
            ->with('success', 'Transaksi berhasil disimpan dan stok product sudah diperbarui.');
    }
}
