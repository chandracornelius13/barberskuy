<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $reservations = Reservation::with(['branch', 'barber', 'details.service'])
            ->where('customer_id', $user->id)
            ->get();

        // Kunci pengurutan: gabungan tanggal + jam mulai.
        $when = fn (Reservation $r) => $r->reservation_date->toDateString().' '.$r->start_time;

        // Booking aktif yang waktunya belum lewat, urut dari yang paling dekat.
        $upcoming = $reservations
            ->whereIn('status', [Reservation::STATUS_PENDING, Reservation::STATUS_CONFIRMED])
            ->filter(fn (Reservation $r) => \Illuminate\Support\Carbon::parse($when($r))->isFuture())
            ->sortBy($when)
            ->values();

        $completed = $reservations->where('status', Reservation::STATUS_COMPLETED);

        $hour = now()->hour;
        $greeting = match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        return view('dashboard', [
            'user' => $user,
            'greeting' => $greeting,
            'next' => $upcoming->first(),
            'recent' => $reservations->sortByDesc($when)->take(3),
            'stats' => [
                'total' => $reservations->count(),
                'upcoming' => $upcoming->count(),
                'completed' => $completed->count(),
                'spent' => $completed->sum('total_price'),
            ],
        ]);
    }
}