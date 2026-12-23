<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tiket extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'tipe_tiket_id',
        'harga',
        'stok',
    ];

    protected $with = ['tipeTiket'];

    public function tipeTiket(): BelongsTo
    {
        return $this->belongsTo(TipeTiket::class, 'tipe_tiket_id');
    }

    public function getTipeAttribute(): ?string
    {
        return $this->tipeTiket?->nama;
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function detailOrders()
    {
        return $this->hasMany(DetailOrder::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'detail_orders')
            ->withPivot('jumlah', 'subtotal_harga');
    }
}