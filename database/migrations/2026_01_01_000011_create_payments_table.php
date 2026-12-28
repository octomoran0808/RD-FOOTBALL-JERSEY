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
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->enum('payment_method', ['bca', 'bri', 'mandiri', 'bni', 'ewallet'])->default('bca');
            $table->string('sender_name', 120)->nullable();
            $table->string('sender_account', 60)->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('proof_image')->nullable();
            $table->enum('status', [
                'menunggu_pembayaran',
                'menunggu_verifikasi',
                'berhasil',
                'ditolak',
                'kedaluwarsa',
            ])->default('menunggu_pembayaran')->index();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('uploaded_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
