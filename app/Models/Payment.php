<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const METHOD_CASH = 'cash';
    public const METHOD_QRIS = 'qris';
    public const METHOD_TRANSFER = 'transfer';
    public const METHOD_ONLINE = 'online';

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';
    public const STATUS_REFUNDED = 'refunded';

    public const METHOD_LABELS = [
        self::METHOD_CASH => 'Tunai',
        self::METHOD_QRIS => 'QRIS',
        self::METHOD_TRANSFER => 'Transfer',
        self::METHOD_ONLINE => 'Online (Midtrans)',
    ];

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Menunggu',
        self::STATUS_PAID => 'Dibayar',
        self::STATUS_FAILED => 'Gagal',
        self::STATUS_REFUNDED => 'Dikembalikan',
    ];

    protected $fillable = [
        'reservation_id',
        'processed_by',
        'method',
        'amount',
        'status',
        'paid_at',
        'receipt_number',
        'order_id',
        'snap_token',
        'gateway_payload',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'gateway_payload' => 'array',
        ];
    }

    protected static function booted(): void
    {
        // Saat pembayaran dibuat oleh staf, catat siapa yang memprosesnya.
        static::creating(function (Payment $payment) {
            if (auth()->user()?->isStaff()) {
                $payment->processed_by ??= auth()->id();
            }
        });
    
        // Nomor struk dibuat otomatis dari id pembayaran.
        static::created(function (Payment $payment) {
            if (! $payment->receipt_number) {
                $payment->updateQuietly([
                    'receipt_number' => 'INV-'.str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT),
                ]);
            }
        });
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
