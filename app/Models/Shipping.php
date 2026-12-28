<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipping extends Model
{
    use HasFactory;

    protected $table = 'shipping';

    public const COURIERS = [
        'JNE REG' => ['courier' => 'JNE', 'service' => 'REG', 'cost' => 18000, 'eta' => '2-3 hari'],
        'JNE YES' => ['courier' => 'JNE', 'service' => 'YES', 'cost' => 32000, 'eta' => '1 hari'],
        'J&T Express' => ['courier' => 'J&T', 'service' => 'EZ', 'cost' => 20000, 'eta' => '2-3 hari'],
        'SiCepat REG' => ['courier' => 'SiCepat', 'service' => 'REG', 'cost' => 17000, 'eta' => '2-3 hari'],
        'SiCepat BEST' => ['courier' => 'SiCepat', 'service' => 'BEST', 'cost' => 29000, 'eta' => '1 hari'],
    ];

    public const STATUS_LABELS = [
        'belum_dikirim' => 'Belum Dikirim',
        'dikemas' => 'Dikemas',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'order_id',
        'courier',
        'service_type',
        'tracking_number',
        'shipping_cost',
        'status',
        'shipped_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'decimal:2',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }
}
