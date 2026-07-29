<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('item')->latest('transaction_date')->latest('id')->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $items = Item::orderBy('name')->get();
        return view('transactions.create', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            $item = Item::lockForUpdate()->findOrFail($validated['item_id']);

            if ($validated['type'] === 'out' && $item->stock < $validated['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak mencukupi. Stok {$item->name} saat ini: {$item->stock}.",
                ]);
            }

            if ($validated['type'] === 'in') {
                $item->increment('stock', $validated['quantity']);
            } else {
                $item->decrement('stock', $validated['quantity']);
            }

            Transaction::create($validated);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan dan stok diperbarui.');
    }

    public function show(Transaction $transaction)
    {
        return redirect()->route('transactions.index');
    }

    public function edit(Transaction $transaction)
    {
        $transaction->load('item');
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        DB::transaction(function () use ($validated, $transaction) {
            $item = Item::lockForUpdate()->findOrFail($transaction->item_id);

            // Batalkan dulu efek transaksi lama ke stok
            if ($transaction->type === 'in') {
                $item->decrement('stock', $transaction->quantity);
            } else {
                $item->increment('stock', $transaction->quantity);
            }

            $item->refresh();

            if ($validated['type'] === 'out' && $item->stock < $validated['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak mencukupi untuk perubahan ini. Stok {$item->name} saat ini: {$item->stock}.",
                ]);
            }

            // Terapkan efek transaksi baru
            if ($validated['type'] === 'in') {
                $item->increment('stock', $validated['quantity']);
            } else {
                $item->decrement('stock', $validated['quantity']);
            }

            $transaction->update($validated);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui dan stok disesuaikan.');
    }

    public function destroy(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            $item = Item::lockForUpdate()->findOrFail($transaction->item_id);

            // Balikkan efek transaksi ke stok sebelum dihapus
            if ($transaction->type === 'in') {
                $item->decrement('stock', $transaction->quantity);
            } else {
                $item->increment('stock', $transaction->quantity);
            }

            $transaction->delete();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus dan stok disesuaikan.');
    }
}
