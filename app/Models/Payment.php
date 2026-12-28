<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const METHODS = [
        'bca' => [
            'label' => 'Transfer Bank BCA',
            'account_number' => '8830-1945-2026',
            'account_holder' => 'PT RD Football Store Indonesia',
        ],
        'bri' => [
            'label' => 'Transfer Bank BRI',
            'account_number' => '0341-01-009812-50-9',
            'account_holder' => 'PT RD Football Store Indonesia',
        ],
        'mandiri' => [
            'label' => 'Transfer Bank Mandiri',
            'account_number' => '124-00-0991827-4',
            'account_holder' => 'PT RD Football Store Indonesia',
        ],
        'bni' => [
            'label' => 'Transfer Bank BNI',
            'account_number' => '0821-4490-1120',
            'account_holder' => 'PT RD Football Store Indonesia',
        ],
        'ewallet' => [
            'label' => 'E-Wallet (QRIS / GoPay / OVO / DANA)',
            'account_number' => '0812-8800-2026',
            'account_holder' => 'RD Football Store Official',
        ],
    ];

    public const STATUS_LABELS = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'berhasil' => 'Berhasil',
        'ditolak' => 'Ditolak',
        'kedaluwarsa' => 'Kedaluwarsa',
    ];

    protected $fillable = [
        'order_id',
        'payment_method',
        'sender_name',
        'sender_account',
        'amount',
        'proof_image',
        'status',
        'rejection_reason',
        'verified_by',
        'uploaded_at',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'uploaded_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getMethodLabelAttribute(): string
    {
        return self::METHODS[$this->payment_method]['label'] ?? strtoupper($this->payment_method);
    }

    public function getMethodDetailsAttribute(): array
    {
        return self::METHODS[$this->payment_method] ?? self::METHODS['bca'];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }
}
