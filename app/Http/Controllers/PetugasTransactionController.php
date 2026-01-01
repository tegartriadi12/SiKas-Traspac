<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PetugasTransactionController extends Controller
{
    /**
     * Riwayat transaksi milik petugas sendiri
     */
    public function index()
    {
        $transactions = Transaction::where('user_id', auth()->id())
            ->with('category')
            ->latest()
            ->paginate(15);

        return view('petugas.transactions.index', compact('transactions'));
    }

    /**
     * Form Input Pendapatan
     */
    public function createIncome()
    {
        $categories = Category::all(); // bisa difilter khusus income jika ada kolom type
        return view('petugas.transactions.income_create', compact('categories'));
    }

    /**
     * Simpan Pendapatan
     */
    public function storeIncome(Request $request)
    {
        $request->validate([
            'date'        => 'required|date',
            'source'      => 'required|string|max:255', // Sumber dana: DD, ADD, PAD, dll.
            'category_id' => 'required|exists:categories,id',
            'amount'      => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'proof'       => 'required|mimes:jpg,jpeg,png,pdf|max:5120', // bukti wajib, max 5MB
        ]);

        $proofPath = $request->file('proof')->store('proofs/transactions', 'public');

        Transaction::create([
            'date'        => $request->date,
            'code'        => 'INC-' . date('Y') . '-' . strtoupper(Str::random(6)),
            'type'        => 'in',
            'source'      => $request->source,
            'category_id' => $request->category_id,
            'amount'      => $request->amount,
            'description' => $request->description,
            'proof'       => $proofPath,
            'status'      => 'pending',
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('petugas.transactions.index')
                         ->with('success', 'Pendapatan berhasil diinput dan menunggu persetujuan admin.');
    }

    /**
     * Form Input Belanja
     */
    public function createExpense()
    {
        $categories = Category::all();
        return view('petugas.transactions.expense_create', compact('categories'));
    }

    /**
     * Simpan Belanja
     */
    public function storeExpense(Request $request)
    {
        $request->validate([
            'date'        => 'required|date',
            'category_id' => 'required|exists:categories,id',
            'amount'      => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'proof'       => 'required|mimes:jpg,jpeg,png,pdf|max:5120', // kwitansi wajib
        ]);

        $proofPath = $request->file('proof')->store('proofs/transactions', 'public');

        Transaction::create([
            'date'        => $request->date,
            'code'        => 'EXP-' . date('Y') . '-' . strtoupper(Str::random(6)),
            'type'        => 'out',
            'source'      => null,
            'category_id' => $request->category_id,
            'amount'      => $request->amount,
            'description' => $request->description,
            'proof'       => $proofPath,
            'status'      => 'pending',
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('petugas.transactions.index')
                         ->with('success', 'Belanja berhasil diinput dan menunggu persetujuan admin.');
    }

    /**
     * Form Edit Transaksi (hanya jika pending & milik sendiri)
     */
    public function edit(Transaction $transaction)
    {
        $this->authorizeTransaction($transaction);

        $categories = Category::all();

        return view('petugas.transactions.edit', compact('transaction', 'categories'));
    }

    /**
     * Update Transaksi
     */
    public function update(Request $request, Transaction $transaction)
    {
        $this->authorizeTransaction($transaction);

        $rules = [
            'date'        => 'required|date',
            'category_id' => 'required|exists:categories,id',
            'amount'      => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'proof'       => 'nullable|mimes:jpg,jpeg,png,pdf|max:5120',
        ];

        if ($transaction->type === 'in') {
            $rules['source'] = 'required|string|max:255';
        }

        $request->validate($rules);

        $data = $request->only(['date', 'category_id', 'amount', 'description']);

        if ($transaction->type === 'in') {
            $data['source'] = $request->source;
        }

        // Ganti bukti jika upload baru
        if ($request->hasFile('proof')) {
            if ($transaction->proof) {
                Storage::disk('public')->delete($transaction->proof);
            }
            $data['proof'] = $request->file('proof')->store('proofs/transactions', 'public');
        }

        $transaction->update($data);

        return redirect()->route('petugas.transactions.index')
                         ->with('success', 'Transaksi berhasil diperbarui (masih menunggu persetujuan).');
    }

    /**
     * Detail Transaksi
     */
    public function show(Transaction $transaction)
    {
        $this->authorizeTransaction($transaction, allowApproved: true);

        return view('petugas.transactions.show', compact('transaction'));
    }

    /**
     * Otorisasi akses transaksi petugas
     */
    private function authorizeTransaction(Transaction $transaction, bool $allowApproved = false)
    {
        // Harus milik sendiri
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        // Untuk edit/update: hanya boleh jika status pending
        $action = request()->route()->getActionMethod();
        if (in_array($action, ['edit', 'update']) && $transaction->status !== 'pending') {
            abort(403, 'Transaksi sudah disetujui atau dibatalkan, tidak dapat diubah.');
        }
    }

    public function previewReport()
    {
        $userId = auth()->id();

        // Realisasi Pendapatan per Sumber Dana (hanya yang approved)
        $incomeBySource = Transaction::where('user_id', $userId)
            ->where('type', 'in')
            ->where('status', 'approved')
            ->selectRaw('source, SUM(amount) as total')
            ->groupBy('source')
            ->orderByDesc('total')
            ->get();

        // Realisasi Belanja per Kategori (hanya yang approved)
        $expenseByCategory = Transaction::where('user_id', $userId)
            ->where('type', 'out')
            ->where('status', 'approved')
            ->with('category')
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->get();

        return view('petugas.reports.preview', compact('incomeBySource', 'expenseByCategory'));
    }
}
