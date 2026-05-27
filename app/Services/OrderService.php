<?php
namespace App\Services;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Layanan;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function getAll($userId)
    {
        return Transaksi::with([
            'pelanggan',
            'user',
            'detailTransaksis.layanan'
        ])
        ->where('user_id', $userId)
        ->latest()
        ->get();
    }

    public function findById($id)
    {
        return Transaksi::with([
            'pelanggan',
            'user',
            'detailTransaksis.layanan'
        ])->findOrFail($id);
    }

    public function create(array $data, $userId)
    {
        return DB::transaction(function () use ($data, $userId) {
            $totalPrice = 0;
            $totalItem = 0;

            foreach ($data['details'] as $detail) {
                $layanan = Layanan::findOrFail($detail['layanan_id']);
                $subtotal = $layanan->harga * $detail['jumlah'];
                $totalPrice += $subtotal;
                $totalItem += $detail['jumlah'];
            }

            $transaksi = Transaksi::create([
                'user_id'           => $userId,
                'pelanggan_id'      => $data['pelanggan_id'] ?? null,
                'invoice'           => 'INV-' . strtoupper(uniqid()),
                'total_price'       => $totalPrice,
                'total_item'        => $totalItem,
                'nama_pelanggan'    => $data['nama_pelanggan'] ?? null,
                'nomor_hp'          => $data['nomor_hp'] ?? null,
                'alamat'            => $data['alamat'] ?? null,
                'status_pembayaran' => 'pending',
                'status_laundry'    => 'process',
                'tanggal_order'     => now(),
                'tanggal_terima'    => $data['tanggal_terima'],
            ]);

            foreach ($data['details'] as $detail) {
                $layanan = Layanan::findOrFail($detail['layanan_id']);
                $subtotal = $layanan->harga * $detail['jumlah'];

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'layanan_id'   => $layanan->id,
                    'jumlah'       => $detail['jumlah'],
                    'harga'        => $layanan->harga,
                    'subtotal'     => $subtotal,
                ]);
            }

            return $this->findById($transaksi->id);
        });
    }

    public function updateStatus(int $id, string $status)
    {
        $order = Transaksi::findOrFail($id);
        $order->update(['status_laundry' => $status]);
        return $order;
    }

    public function updateStatusPembayaran(int $id, string $status)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update(['status_pembayaran' => $status]);
        return $transaksi;
    }

    public function delete($id)
    {
        $order = Transaksi::findOrFail($id);
        $order->delete();
        return true;
    }
}