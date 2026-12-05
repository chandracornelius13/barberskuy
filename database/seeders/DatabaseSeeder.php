<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\Branch;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Cabang ----------
        $kemang = Branch::create([
            'name' => 'Barberskuy Kemang',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Kemang Raya No. 24, Mampang Prapatan, Jakarta Selatan',
            'phone' => '021-7190123',
            'open_time' => '09:00',
            'close_time' => '21:00',
        ]);

        $braga = Branch::create([
            'name' => 'Barberskuy Braga',
            'city' => 'Bandung',
            'address' => 'Jl. Braga No. 88, Sumur Bandung, Bandung',
            'phone' => '022-4203344',
            'open_time' => '10:00',
            'close_time' => '22:00',
        ]);

        // ---------- Akun staf ----------
        // PASSWORD DEMO: ganti sebelum aplikasi dipakai sungguhan.
        $superAdmin = User::create([
            'name' => 'Owner Barberskuy',
            'email' => 'superadmin@barberskuy.com',
            'password' => 'password',
            'role' => User::ROLE_SUPER_ADMIN,
            'email_verified_at' => now(),
        ]);

        $adminKemang = User::create([
            'name' => 'Admin Kemang',
            'email' => 'admin.kemang@barberskuy.com',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'branch_id' => $kemang->id,
            'created_by' => $superAdmin->id,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Admin Braga',
            'email' => 'admin.braga@barberskuy.com',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'branch_id' => $braga->id,
            'created_by' => $superAdmin->id,
            'email_verified_at' => now(),
        ]);

        // ---------- Layanan (harga sama di semua cabang) ----------
        $services = [];
        $serviceData = [
            ['Haircut', 35000, 30, 'Potong rambut klasik dengan konsultasi bentuk wajah dan finishing pomade.'],
            ['Haircut + Wash', 45000, 45, 'Potong rambut dilanjutkan cuci rambut dan pijat kepala ringan.'],
            ['Haircut + Styling', 50000, 50, 'Potong rambut plus penataan akhir dengan wax dan hairspray premium.'],
            ['Haircut + Beard Trim', 60000, 60, 'Potong rambut dan perapihan jenggot dengan hot towel.'],
            ['Beard Trim', 25000, 20, 'Perapihan jenggot dan kumis, termasuk hot towel dan after shave.'],
            ['Hair Wash & Massage', 20000, 20, 'Cuci rambut dengan shampoo premium dan pijat relaksasi 10 menit.'],
        ];

        foreach ($serviceData as [$name, $price, $duration, $description]) {
            $services[$name] = Service::create([
                'name' => $name,
                'price' => $price,
                'duration_minutes' => $duration,
                'description' => $description,
            ]);
        }

        // ---------- Barber ----------
        $barbers = [];
        $barberData = [
            ['andi', $kemang, 'Andi Pratama', 'Classic & Pompadour', 4.9, '09:00', '17:00'],
            ['rizky', $kemang, 'Rizky Maulana', 'Fade & Taper', 4.8, '11:00', '21:00'],
            ['bayu', $kemang, 'Bayu Saputra', 'Textured Crop', 4.7, '10:00', '19:00'],
            ['dimas', $braga, 'Dimas Aryo', 'Pompadour & Undercut', 4.9, '10:00', '20:00'],
            ['fajar', $braga, 'Fajar Nugroho', 'Beard Sculpting', 4.6, '12:00', '22:00'],
        ];

        foreach ($barberData as [$key, $branch, $name, $specialty, $rating, $start, $end]) {
            $barbers[$key] = Barber::create([
                'branch_id' => $branch->id,
                'name' => $name,
                'specialty' => $specialty,
                'photo' => "images/barbers/{$key}.jpg",
                'rating' => $rating,
                'start_time' => $start,
                'end_time' => $end,
            ]);
        }

        // ---------- Pelanggan + reservasi selesai + ulasan (untuk testimoni) ----------
        $makeReviewedReservation = function (
            string $customerName,
            string $email,
            Barber $barber,
            Service $service,
            int $rating,
            string $comment,
            int $daysAgo,
        ) use ($adminKemang): void {
            $customer = User::create([
                'name' => $customerName,
                'email' => $email,
                'password' => 'password',
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
            ]);

            $endTime = date('H:i', strtotime('10:00 +'.$service->duration_minutes.' minutes'));

            $reservation = Reservation::create([
                'branch_id' => $barber->branch_id,
                'customer_id' => $customer->id,
                'barber_id' => $barber->id,
                'customer_name' => $customer->name,
                'type' => Reservation::TYPE_ONLINE,
                'reservation_date' => now()->subDays($daysAgo)->toDateString(),
                'start_time' => '10:00',
                'end_time' => $endTime,
                'status' => Reservation::STATUS_COMPLETED,
                'total_price' => $service->price,
            ]);

            $reservation->details()->create([
                'service_id' => $service->id,
                'price' => $service->price,
            ]);

            Payment::create([
                'reservation_id' => $reservation->id,
                'processed_by' => $adminKemang->id,
                'method' => Payment::METHOD_QRIS,
                'amount' => $service->price,
                'status' => Payment::STATUS_PAID,
                'paid_at' => now()->subDays($daysAgo),
                'receipt_number' => 'INV-'.str_pad((string) $reservation->id, 6, '0', STR_PAD_LEFT),
            ]);

            Review::create([
                'reservation_id' => $reservation->id,
                'customer_id' => $customer->id,
                'rating' => $rating,
                'comment' => $comment,
            ]);
        };

        $makeReviewedReservation(
            'Hendra Gunawan', 'hendra@example.com',
            $barbers['andi'], $services['Haircut'], 5,
            'Booking lewat Barberskuy bikin hidup lebih gampang. Datang langsung dilayani, nggak perlu nunggu kursi kosong lagi.',
            14,
        );

        $makeReviewedReservation(
            'Yoga Saputra', 'yoga@example.com',
            $barbers['rizky'], $services['Haircut + Wash'], 5,
            'Barber-nya paham betul bentuk wajah saya. Hasil fade-nya bersih, dan riwayat booking tersimpan rapi di aplikasi.',
            9,
        );

        $makeReviewedReservation(
            'Fikri Ramadhan', 'fikri@example.com',
            $barbers['dimas'], $services['Haircut + Styling'], 4,
            'Suka karena bisa pilih jam dan barber sendiri. Bayar pakai QRIS, struknya langsung tercatat di riwayat.',
            4,
        );
    }
}
