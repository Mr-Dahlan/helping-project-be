<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('pelanggan_id')
                ->nullable()
                ->constrained('pelanggans')
                ->nullOnDelete();

            $table->string('invoice')->unique();

            $table->decimal('total_price', 15, 2);

            $table->decimal('total_item', 10, 2);

            $table->string('nama_pelanggan')->nullable();
            $table->string('nomor_hp')->nullable();
            $table->text('alamat')->nullable();

            $table->enum('status_pembayaran', [
                'pending',
                'paid'
            ])->default('pending');

            $table->date('tanggal_order');
            $table->date('tanggal_terima');

            $table->enum('status_laundry', [
                'received',
                'process',
                'ready',
                'taken'
            ])->default('process');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};