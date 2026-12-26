<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Branch;
use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    /** Halaman form booking. */
    public function create(): View
    {
        return view('booking.create', [
            'branches' => Branch::where('is_active', true)->orderBy('id')->get(),
            'barbers' => Barber::where('is_active', true)->orderBy('id')->get(),
            'services' => Service::where('is_active', true)->orderBy('id')->get(),
        ]);
    }

    /** Jam kosong (JSON), dipanggil dari form saat barber, tanggal, atau layanan berubah. */
    public function slots(Request $request): JsonResponse
    {
        $data = $request->validate([
            'barber_id' => ['required', 'exists:barbers,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['integer', 'exists:services,id'],
        ]);

        $minutes = (int) Service::whereIn('id', $data['services'])->sum('duration_minutes');
        $barber = Barber::findOrFail($data['barber_id']);

        return response()->json([
            'slots' => Reservation::availableSlots($barber, $data['date'], $minutes),
        ]);
    }

    /** Simpan booking. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'barber_id' => ['required', 'exists:barbers,id'],
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['integer', 'exists:services,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'payment_option' => ['required', Rule::in([Reservation::PAY_CASH, Reservation::PAY_ONLINE])],
        ]);

        // Barber harus aktif dan benar-benar bekerja di cabang yang dipilih.
        $barber = Barber::where('id', $data['barber_id'])
            ->where('branch_id', $data['branch_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $serviceIds = array_unique($data['services']);
        $services = Service::whereIn('id', $serviceIds)->where('is_active', true)->get();
        abort_if($services->count() !== count($serviceIds), 422);

        $minutes = (int) $services->sum('duration_minutes');

        if (Carbon::parse($data['date'].' '.$data['start_time'])->isPast()) {
            return back()->withErrors(['start_time' => 'Jam yang dipilih sudah lewat.'])->withInput();
        }

        $reservation = DB::transaction(function () use ($request, $data, $barber, $services, $minutes) {
            // Kunci baris barber supaya dua pelanggan tidak bisa memesan slot yang sama bersamaan.
            Barber::whereKey($barber->id)->lockForUpdate()->first();

            $problem = Reservation::slotProblem($barber->id, $data['date'], $data['start_time'], $minutes);

            if ($problem) {
                return $problem;
            }

            $reservation = Reservation::create([
                'branch_id' => $barber->branch_id,
                'customer_id' => $request->user()->id,
                'barber_id' => $barber->id,
                'customer_name' => $request->user()->name,
                'type' => Reservation::TYPE_ONLINE,
                'reservation_date' => $data['date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['start_time'],
                'status' => Reservation::STATUS_PENDING,
                'payment_option' => $data['payment_option'],
                'total_price' => 0,
            ]);

            foreach ($services as $service) {
                $reservation->details()->create([
                    'service_id' => $service->id,
                    'price' => $service->price,
                ]);
            }

            $reservation->recalculate();

            return $reservation;
        });

        if (is_string($reservation)) {
            return back()->withErrors(['start_time' => $reservation])->withInput();
        }

        return redirect()
            ->route('booking.index')
            ->with('status', 'Booking berhasil dibuat. Menunggu konfirmasi dari admin.');
    }

    /** Riwayat booking milik pelanggan yang login. */
    public function index(Request $request): View
    {
        $reservations = Reservation::with(['branch', 'barber', 'details.service', 'payments'])
            ->where('customer_id', $request->user()->id)
            ->orderByDesc('reservation_date')
            ->orderByDesc('start_time')
            ->get();

        return view('booking.index', ['reservations' => $reservations]);
    }
}