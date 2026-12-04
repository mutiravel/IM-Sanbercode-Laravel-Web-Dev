<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $transactions = Transaction::with(['product', 'user'])
        ->latest()
        ->get();

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();

         return view('transactions.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    
public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'type' => 'required|in:in,out',
        'amount' => 'required|integer|min:1',
        'notes' => 'nullable|string',
    ]);

    DB::transaction(function () use ($request) {

        $product = Product::where('id', $request->product_id)
            ->lockForUpdate()
            ->firstOrFail();

        // Barang keluar
        if ($request->type == 'out') {

            if ($request->amount > $product->stock) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'Stok produk tidak mencukupi.',
                ]);
            }

            $product->decrement('stock', $request->amount);

        } else {

            // Barang masuk
            $product->increment('stock', $request->amount);
        }

        // Simpan transaksi
        Transaction::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'type' => $request->type,
            'amount' => $request->amount,
            'notes' => $request->notes,
        ]);
    });

    return redirect()->route('transactions.index')
        ->with('success', 'Transaksi berhasil ditambahkan!');
}


    /**
     * Display the specified resource.
     */
   public function show(string $id)
{
    $transaction = Transaction::with(['product', 'user'])
        ->findOrFail($id);

    return view('transactions.show', compact('transaction'));
}

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(string $id)
{
    $transaction = Transaction::findOrFail($id);
    $products = Product::all();

    return view('transactions.edit', compact('transaction', 'products'));
}

    /**
     * Update the specified resource in storage.
     */
   
public function update(Request $request, string $id)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'type' => 'required|in:in,out',
        'amount' => 'required|integer|min:1',
        'notes' => 'nullable|string',
    ]);

    DB::transaction(function () use ($request, $id) {

        $transaction = Transaction::findOrFail($id);

        $productIds = collect([
            $transaction->product_id,
            (int) $request->product_id,
        ])->unique()->sort()->values();

        $products = Product::whereIn('id', $productIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $oldProduct = $products[$transaction->product_id];

        // Kembalikan efek transaksi lama
        if ($transaction->type == 'in') {
            $oldProduct->stock -= $transaction->amount;
        } else {
            $oldProduct->stock += $transaction->amount;
        }

        $newProduct = $products[$request->product_id];

        // Terapkan transaksi baru
        if ($request->type == 'out') {
            if ($newProduct->stock < $request->amount) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'Stok produk tidak mencukupi!',
                ]);
            }

            $newProduct->stock -= $request->amount;
        } else {
            $newProduct->stock += $request->amount;
        }

        foreach ($products as $product) {
            if ($product->stock < 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'Stok produk tidak mencukupi untuk perubahan transaksi!',
                ]);
            }

            $product->save();
        }

        $transaction->update([
            'product_id' => $request->product_id,
            'type' => $request->type,
            'amount' => $request->amount,
            'notes' => $request->notes,
        ]);
    });

    return redirect()->route('transactions.index')
        ->with('success', 'Transaction successfully updated!');
}

    /**
     * Remove the specified resource from storage.
     */
    
public function destroy(string $id)
{
    DB::transaction(function () use ($id) {

        $transaction = Transaction::findOrFail($id);

        $product = Product::where('id', $transaction->product_id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($transaction->type == 'in') {

            if ($product->stock < $transaction->amount) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'transaction' => 'Transaksi tidak dapat dihapus karena stok sudah digunakan.',
                ]);
            }

            $product->stock -= $transaction->amount;

        } else {

            $product->stock += $transaction->amount;

        }

        $product->save();

        $transaction->delete();
    });

    return redirect()->route('transactions.index')
        ->with('success', 'Transaction successfully deleted!');
}

}
