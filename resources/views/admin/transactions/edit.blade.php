@extends('layouts.main')

@section('title', 'Edit Transaksi')

@section('content')
<div class="col-span-12 mt-8">
    <h2 class="text-lg font-medium intro-y">Edit Transaksi #{{ $transaction->code }}</h2>

    <div class="intro-y box mt-5 p-5">
        <form action="{{ route('admin.transactions.update', $transaction) }}" method="POST"
            enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="date" value="{{ old('date', $transaction->date->format('Y-m-d')) }}"
                        class="input w-full border mt-2" required>
                </div>
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="input w-full border mt-2" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id', $transaction->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                @if($transaction->type == 'in')
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Sumber Dana</label>
                    <input type="text" name="source" value="{{ old('source', $transaction->source) }}"
                        class="input w-full border mt-2" required>
                </div>
                @endif
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Nominal</label>
                    <div class="input-group mt-2">
                        <div class="input-group-text">Rp</div>
                        <input type="number" name="amount" value="{{ old('amount', $transaction->amount) }}"
                            class="input w-full border" required>
                    </div>
                </div>
                <div class="col-span-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="description" rows="4"
                        class="input w-full border mt-2">{{ old('description', $transaction->description) }}</textarea>
                </div>
                <div class="col-span-12">
                    <label class="form-label">Ganti Bukti (opsional)</label>
                    <input type="file" name="proof" accept="image/*,application/pdf" class="input w-full border mt-2">
                    @if($transaction->proof)
                    <p class="mt-2 text-sm">Bukti saat ini: <a href="{{ asset('storage/' . $transaction->proof) }}"
                            target="_blank" class="text-theme-1">Lihat</a></p>
                    @endif
                </div>
            </div>

            <div class="text-right mt-8">
                <a href="{{ route('admin.transactions.index') }}" class="button border text-gray-700 mr-3">Batal</a>
                <button type="submit" class="button bg-theme-1 text-white">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
