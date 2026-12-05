<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            // Admin yang memproses; kosong kalau dibayar online
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            // cash | qris | transfer
            $table->string('method', 20);
            $table->unsignedInteger('amount');
            // pending | paid | failed | refunded
            $table->string('status', 20)->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->string('receipt_number')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
