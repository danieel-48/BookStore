<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use HasFactory;

    protected $appends = ['sale_number', 'bill_number'];

    protected $fillable = [
        'client_id',
        'user_id',
        'total',
        'sold_at',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'sold_at' => 'datetime',
    ];

    public function getSaleNumberAttribute(): string
    {
        $soldAt = $this->attributes['sold_at'] ?? null;
        $date = $soldAt ? date('Ymd', strtotime((string) $soldAt)) : now()->format('Ymd');

        return sprintf('SALE-%d-%s', (int) ($this->attributes['id'] ?? 0), $date);
    }

    public function getBillNumberAttribute(): string
    {
        $soldAt = $this->attributes['sold_at'] ?? null;
        $date = $soldAt ? date('Ymd', strtotime((string) $soldAt)) : now()->format('Ymd');

        return sprintf('BILL-%d-%s', (int) ($this->attributes['id'] ?? 0), $date);
    }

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
        return $this->hasMany(SaleItem::class);
    }
}
