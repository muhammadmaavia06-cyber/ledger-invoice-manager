<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'number', 'issued_on', 'due_on', 'status', 'total'];

    protected $casts = [
        'issued_on' => 'date',
        'due_on' => 'date',
        'total' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function recalculateTotal(): void
    {
        $this->total = $this->items->sum(fn ($item) => $item->quantity * $item->rate);
        $this->save();
    }

    public function isOverdue(): bool
    {
        return $this->status !== 'paid' && $this->due_on->isPast();
    }
}
