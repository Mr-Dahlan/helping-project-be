<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Layanan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    /*
    |--------------------------------------------------------------------------
    | GET ALL ORDERS
    |--------------------------------------------------------------------------
    */
    public function getAll($userId)
    {
        $user = Auth::user();

        $query = Transaksi::with([
            'pelanggan',
            'user',
            'detailTransaksis.layanan'
        ]);

        // ✅ kalau user login bukan admin
        // maka hanya ambil transaksi miliknya sendiri
        if ($user && $user->role !== 'admin') {
            $query->where('user_id', $userId);
        }

        // ✅ admin otomatis ambil semua transaksi
        return $query
            ->latest()
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | GET ORDER BY ID
    |--------------------------------------------------------------------------
    */
    public function findById($id)
    {
        return Transaksi::with([
            'pelanggan',
            'user',
            'detailTransaksis.layanan'
        ])->findOrFail($id);
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE ORDER
    |--------------------------------------------------------------------------
    */
    public function create(array $data, $userId)
    {
        return DB::transaction(function () use ($data, $userId) {

            $totalPrice = 0;
            $totalItem = 0;

            /*
            |--------------------------------------------------------------------------
            | HITUNG TOTAL
            |--------------------------------------------------------------------------
            */
            foreach ($data['details'] as $detail) {

                $layanan = Layanan::findOrFail(
                    $detail['layanan_id']
                );

                $subtotal =
                    (float) $layanan->harga *
                    (int) $detail['jumlah'];

                $totalPrice += $subtotal;
                $totalItem += (int) $detail['jumlah'];
            }

            /*
            |--------------------------------------------------------------------------
            | CREATE TRANSACTION
            |--------------------------------------------------------------------------
            */
            $transaksi = Transaksi::create([
                'user_id' => $userId,

                'pelanggan_id' =>
                    $data['pelanggan_id'] ?? null,

                'invoice' =>
                    'INV-' . strtoupper(uniqid()),

                'total_price' => $totalPrice,

                'total_item' => $totalItem,

                'nama_pelanggan' =>
                    $data['nama_pelanggan'] ?? null,

                'nomor_hp' =>
                    $data['nomor_hp'] ?? null,

                'alamat' =>
                    $data['alamat'] ?? null,

                'status_pembayaran' => 'pending',

                'status_laundry' => 'process',

                'tanggal_order' => now(),

                'tanggal_terima' =>
                    $data['tanggal_terima'],
            ]);

            /*
            |--------------------------------------------------------------------------
            | CREATE DETAIL TRANSAKSI
            |--------------------------------------------------------------------------
            */
            foreach ($data['details'] as $detail) {

                $layanan = Layanan::findOrFail(
                    $detail['layanan_id']
                );

                $subtotal =
                    (float) $layanan->harga *
                    (int) $detail['jumlah'];

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,

                    'layanan_id' => $layanan->id,

                    'jumlah' => (int) $detail['jumlah'],

                    'harga' => $layanan->harga,

                    'subtotal' => $subtotal,
                ]);
            }

            return $this->findById(
                $transaksi->id
            );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS LAUNDRY
    |--------------------------------------------------------------------------
    */
    public function updateStatus(
        int $id,
        string $status
    ) {
        $order = Transaksi::findOrFail($id);

        $order->update([
            'status_laundry' => $status
        ]);

        return $order;
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS PEMBAYARAN
    |--------------------------------------------------------------------------
    */
    public function updateStatusPembayaran(
        int $id,
        string $status
    ) {
        $transaksi = Transaksi::findOrFail($id);

        $transaksi->update([
            'status_pembayaran' => $status
        ]);

        return $transaksi;
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE ORDER
    |--------------------------------------------------------------------------
    */
    public function delete($id)
    {
        $order = Transaksi::findOrFail($id);

        // hapus detail transaksi dulu
        DetailTransaksi::where(
            'transaksi_id',
            $order->id
        )->delete();

        $order->delete();

        return true;
    }
}