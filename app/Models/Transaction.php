<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Transaction extends Model
{
    protected $fillable = [
        'date',
        'type',
        'source',
        'category_id',
        'amount',
        'description',
        'proof',
        'status',
        'user_id',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($transaction) {

            $year = now()->year;

            $category = DB::table('categories')
                ->where('id', $transaction->category_id)
                ->first();

            $prefixMap = [
                'income'  => 'INC',
                'expense' => 'EXP',
                'aid'     => 'AID',
            ];

            $prefix = $prefixMap[$category->slug] ?? 'TRX';

            // nomor urut per prefix + tahun
            $count = DB::table('transactions')
                ->where('code', 'like', "#{$prefix}-{$year}-%")
                ->count() + 1;

            $transaction->code = sprintf(
                '#%s-%d-%04d',
                $prefix,
                $year,
                $count
            );
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
