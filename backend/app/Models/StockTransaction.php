<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'type',
    'reason',
    'supplier_name',
    'note',
    'total_quantity',
    'total_amount',
    'created_by',
    'transaction_at',
])]
class StockTransaction extends Model
{
    public const TYPE_IMPORT = 'import';
    public const TYPE_EXPORT = 'export';

    protected function casts(): array
    {
        return [
            'total_quantity' => 'integer',
            'total_amount' => 'decimal:2',
            'transaction_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockTransactionItem::class);
    }
}
