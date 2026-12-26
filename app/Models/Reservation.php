<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Reservation extends Model
{
    public const TYPE_ONLINE = 'online';
    public const TYPE_WALK_IN = 'walk_in';

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Menunggu',
        self::STATUS_CONFIRMED => 'Dikonfirmasi',
        self::STATUS_COMPLETED => 'Selesai',
        self::STATUS_CANCELLED => 'Batal',
    ];

    public const TYPE_LABELS = [
        self::TYPE_ONLINE => 'Online',
        self::TYPE_WALK_IN => 'Walk-in',
    ];

    public const PAY_CASH = 'cash';
    public const PAY_ONLINE = 'online';

    public const PAYMENT_OPTION_LABELS = [
        self::PAY_CASH => 'Bayar di tempat',
        self::PAY_ONLINE => 'Bayar online',
    ];

    protected $fillable = [
        'branch_id',
        'customer_id',
        'barber_id',
        'customer_name',
        'type',
        'reservation_date',
        'start_time',
        'end_time',
        'status',
        'payment_option',
        'total_price',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'total_price' => 'integer',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(ReservationDetail::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'reservation_details')
            ->withPivot('price')
            ->withTimestamps();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /**
    * Hitung ulang total harga dan jam selesai dari layanan yang dipesan.
    */
    public function recalculate(): void
    {
        $this->load('details.service');

        $total = $this->details->sum('price');
        $minutes = $this->details->sum(fn ($detail) => $detail->service->duration_minutes ?? 0);

        $this->update([
            'total_price' => $total,
            'end_time' => Carbon::parse($this->start_time)->addMinutes($minutes)->format('H:i:s'),
        ]);
    }

    /**
     * Cek apakah slot waktu bisa dipakai. Mengembalikan pesan masalah, atau null kalau aman.
     */
    public static function slotProblem(
        int $barberId,
        string $date,
        string $start,
        int $minutes,
        ?int $ignoreId = null,
    ): ?string {
        $startAt = Carbon::parse($start);
        $endAt = $startAt->copy()->addMinutes($minutes);

        if (! $endAt->isSameDay($startAt)) {
            return 'Durasi layanan melewati tengah malam.';
        }

        $startTime = $startAt->format('H:i:s');
        $endTime = $endAt->format('H:i:s');

        // 1) Harus di dalam jam kerja barber.
        $barber = Barber::find($barberId);

        if ($barber && ($startTime < $barber->start_time || $endTime > $barber->end_time)) {
            return 'Di luar jam kerja barber ('.substr($barber->start_time, 0, 5).' - '.substr($barber->end_time, 0, 5).').';
        }

        // 2) Tidak boleh tumpang tindih dengan reservasi lain milik barber yang sama.
        $conflict = static::query()
            ->where('barber_id', $barberId)
            ->whereDate('reservation_date', $date)
            ->where('status', '!=', self::STATUS_CANCELLED)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->first();

        if ($conflict) {
            return 'Bentrok dengan reservasi '.$conflict->customer_name
                .' ('.substr($conflict->start_time, 0, 5).' - '.substr($conflict->end_time, 0, 5).').';
        }

        return null;
    }

    /**
     * Daftar jam mulai yang masih kosong untuk barber di tanggal tertentu.
     *
     * @return list<string>  contoh: ['09:00', '09:30', '10:30']
     */
    public static function availableSlots(Barber $barber, string $date, int $minutes, int $step = 30): array
    {
        $slots = [];
        $cursor = Carbon::parse($date.' '.$barber->start_time);
        $closing = Carbon::parse($date.' '.$barber->end_time);
    
        while ($cursor->copy()->addMinutes($minutes)->lte($closing)) {
            $isFree = ! $cursor->isPast()
                && static::slotProblem($barber->id, $date, $cursor->format('H:i'), $minutes) === null;
    
            if ($isFree) {
                $slots[] = $cursor->format('H:i');
            }
    
            $cursor->addMinutes($step);
        }
    
        return $slots;
    }
    }
    