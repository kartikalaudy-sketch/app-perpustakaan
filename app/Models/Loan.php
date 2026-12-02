<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
    'member_id',
    'user_id',
    'tanggal_pinjam',
    'tanggal_kembali',
    'due_date',
    'status',
    'fine_book',
];

public function getIsOverdueAttribute(): bool
{
    if ($this->status === 'dikembalikan') {
        return false;
    }

    $batas = \Carbon\Carbon::parse($this->due_date ?? \Carbon\Carbon::parse($this->tanggal_pinjam)->addDays(7));

    return \Carbon\Carbon::now()->startOfDay()->gt($batas->startOfDay());
}

    public function member(): BelongsTo
{
    return $this->belongsTo(Member::class);
}

public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

public function loanItems(): HasMany
{
    return $this->hasMany(LoanItem::class);
}
}
