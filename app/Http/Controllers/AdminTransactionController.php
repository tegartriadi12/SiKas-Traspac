<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminTransactionController extends Controller
{
    /**
     * Display a listing of all transactions.
     */
    public function index()
    {
        $transactions = Transaction::with(['user', 'category'])
            ->latest()
            ->paginate(20);

        return view('admin.transactions.index', compact('transactions'));
    }

    /**
     * Display pending transactions for validation.
     */
    public function pending()
    {
        $transactions = Transaction::where('status', 'pending')
            ->with(['user', 'category'])
            ->latest()
            ->paginate(20);

        return view('admin.transactions.pending', compact('transactions'));
    }

    /**
     * Show the detail of a transaction.
     */
    public function show(Transaction $transaction)
    {
        $transaction->loadMissing('user', 'category');
        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing a transaction.
     */
    public function edit(Transaction $transaction)
    {
        // Admin boleh edit transaksi apa pun, tapi beri warning jika sudah approved
        if ($transaction->status === 'approved') {
            return redirect()->back()->with('warning', 'Transaksi sudah disetujui. Edit hanya untuk koreksi kecil.');
        }

        $categories = Category::all();

        return view('admin.transactions.edit', compact('transaction', 'categories'));
    }

    /**
     * Update the specified transaction.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'date'         => 'required|date',
            'category_id'  => 'required|exists:categories,id',
            'amount'       => 'required|numeric|min:0',
            'description'  => 'nullable|string',
            'proof'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Validasi khusus untuk pendapatan
        if ($transaction->type === 'in') {
            $request->validate([
                'source' => 'required|string|max:255',
            ]);
            $transaction->source = $request->source;
        }

        // Update data utama
        $transaction->update([
            'date'        => $validated['date'],
            'category_id' => $validated['category_id'],
            'amount'      => $validated['amount'],
            'description' => $validated['description'],
        ]);

        // Handle upload bukti baru
        if ($request->hasFile('proof')) {
            // Hapus bukti lama jika ada
            if ($transaction->proof && Storage::disk('public')->exists($transaction->proof)) {
                Storage::disk('public')->delete($transaction->proof);
            }

            $transaction->proof = $request->file('proof')->store('proofs', 'public');
            $transaction->save();
        }

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified transaction.
     */
    public function destroy(Transaction $transaction)
    {
        // Cegah hapus transaksi yang sudah approved (untuk integritas laporan)
        if ($transaction->status === 'approved') {
            return back()->with('error', 'Transaksi yang sudah disetujui tidak dapat dihapus karena memengaruhi laporan keuangan. Batalkan terlebih dahulu jika diperlukan.');
        }

        // Hapus file bukti jika ada
        if ($transaction->proof && Storage::disk('public')->exists($transaction->proof)) {
            Storage::disk('public')->delete($transaction->proof);
        }

        $transaction->delete();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Approve a pending transaction.
     */
    public function approve(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Hanya transaksi dengan status pending yang dapat disetujui.');
        }

        $transaction->update([
            'status' => 'approved',
        ]);

        return back()->with('success', 'Transaksi berhasil disetujui dan sekarang tercatat dalam laporan keuangan desa.');
    }

    /**
     * Cancel / Reject a pending transaction.
     */
    public function reject(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Hanya transaksi dengan status pending yang dapat dibatalkan.');
        }

        $transaction->update([
            'status' => 'cancel',
        ]);

        return back()->with('success', 'Transaksi berhasil dibatalkan dan tidak akan memengaruhi saldo atau laporan keuangan.');
    }
}
