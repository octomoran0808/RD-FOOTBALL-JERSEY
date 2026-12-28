<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('courier', 60);
            $table->string('service_type', 60);
            $table->string('tracking_number', 80)->nullable()->index();
            $table->decimal('shipping_cost', 12, 2);
            $table->enum('status', [
                'belum_dikirim',
                'dikemas',
                'dikirim',
                'selesai',
            ])->default('belum_dikirim')->index();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping');
    }
};
