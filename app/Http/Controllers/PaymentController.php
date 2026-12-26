<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Throwable;

class PaymentController extends Controller
{
    /** Minta Snap token untuk sebuah booking, dipanggil dari tombol "Bayar Sekarang". */
    public function pay(Request $request, Reservation $reservation): JsonResponse
    {
        // Hanya pemilik booking yang boleh membayar.
        abort_unless($reservation->customer_id === $request->user()->id, 403);

        if (! in_array($reservation->status, [Reservation::STATUS_PENDING, Reservation::STATUS_CONFIRMED], true)) {
            return response()->json(['message' => 'Booking ini tidak bisa dibayar.'], 422);
        }

        if ($reservation->payments()->where('status', Payment::STATUS_PAID)->exists()) {
            return response()->json(['message' => 'Booking ini sudah dibayar.'], 422);
        }

        $payment = $this->pendingPayment($reservation);

        if (! $payment->snap_token) {
            try {
                $payment->update([
                    'snap_token' => $this->requestSnapToken($reservation, $payment, $request->user()->name, $request->user()->email),
                ]);
            } catch (Throwable $e) {
                Log::error('Midtrans gagal membuat token: '.$e->getMessage());

                return response()->json(['message' => 'Gagal terhubung ke Midtrans. Coba lagi.'], 500);
            }
        }

        return response()->json(['token' => $payment->snap_token]);
    }

    /** Pakai ulang pembayaran pending yang ada, atau buat yang baru. */
    private function pendingPayment(Reservation $reservation): Payment
    {
        $payment = $reservation->payments()
            ->where('status', Payment::STATUS_PENDING)
            ->whereNotNull('order_id')
            ->latest('id')
            ->first();

        // Token Snap berlaku 24 jam. Yang sudah tua diganti transaksi baru.
        if ($payment && $payment->created_at->lt(now()->subHours(20))) {
            $payment->update(['status' => Payment::STATUS_FAILED]);
            $payment = null;
        }

        return $payment ?? $reservation->payments()->create([
            'method' => Payment::METHOD_ONLINE,
            'amount' => $reservation->total_price,
            'status' => Payment::STATUS_PENDING,
            'order_id' => 'BK'.$reservation->id.'-'.Str::upper(Str::random(8)),
        ]);
    }

    private function requestSnapToken(Reservation $reservation, Payment $payment, string $name, string $email): string
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $reservation->load('details.service');

        return Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => $payment->order_id,
                'gross_amount' => $payment->amount,
            ],
            'customer_details' => [
                'first_name' => $name,
                'email' => $email,
            ],
            'item_details' => $reservation->details->map(fn ($detail) => [
                'id' => 'SVC-'.$detail->service_id,
                'price' => (int) $detail->price,
                'quantity' => 1,
                'name' => Str::limit($detail->service->name, 45, ''),
            ])->values()->all(),
        ]);
    }
}