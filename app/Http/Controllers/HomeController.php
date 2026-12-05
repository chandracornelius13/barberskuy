<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Branch;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $branches = Branch::where('is_active', true)->orderBy('id')->get();
        $barbers = Barber::where('is_active', true)->orderBy('id')->get();

        return view('welcome', [
            'services' => Service::where('is_active', true)->orderBy('id')->get(),
            'barbers' => $barbers,
            'branches' => $branches,

            // 3 ulasan terbaru, ditampilkan urut dari yang paling lama ke terbaru
            'testimonials' => Review::with(['customer', 'reservation.branch'])
                ->latest('id')
                ->take(3)
                ->get()
                ->reverse()
                ->values(),

            'stats' => [
                'branches' => $branches->count(),
                'barbers' => $barbers->count(),
                'served' => Reservation::where('status', Reservation::STATUS_COMPLETED)->count(),
                'rating' => (float) Review::avg('rating'),
                'review_count' => Review::count(),
            ],
        ]);
    }
}
