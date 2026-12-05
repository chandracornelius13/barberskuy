<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // super_admin | admin | customer
            $table->string('role', 20)->default('customer')->after('password');
            // Hanya diisi untuk admin (admin terikat ke satu cabang)
            $table->foreignId('branch_id')->nullable()->after('role')->constrained('branches')->nullOnDelete();
            // Siapa yang membuat akun ini (mis. super admin membuat akun admin)
            $table->foreignId('created_by')->nullable()->after('branch_id')->constrained('users')->nullOnDelete();
            $table->index('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->dropForeign(['branch_id']);
                $table->dropForeign(['created_by']);
            }
            $table->dropIndex(['role']);
            $table->dropColumn(['role', 'branch_id', 'created_by']);
        });
    }
};
