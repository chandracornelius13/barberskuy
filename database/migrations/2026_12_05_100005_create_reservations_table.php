<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            // Kosong untuk pelanggan walk-in yang tidak punya akun
            $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('barber_id')->constrained('barbers')->restrictOnDelete();
            $table->string('customer_name');
            // online | walk_in
            $table->string('type', 20)->default('online');
            $table->date('reservation_date');
            $table->time('start_time');
            $table->time('end_time');
            // pending | confirmed | completed | cancelled
            $table->string('status', 20)->default('pending');
            $table->unsignedInteger('total_price')->default(0);
            $table->timestamps();

            // Mempercepat pengecekan jadwal bentrok per barber
            $table->index(['barber_id', 'reservation_date', 'start_time']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
