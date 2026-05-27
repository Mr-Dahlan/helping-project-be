<?php

namespace App\Services;

use App\Models\Pelanggan;

class CustomerService
{
    public function getAll()
    {
        return Pelanggan::latest()->get();
    }

    public function findById($id)
    {
        return Pelanggan::findOrFail($id);
    }

    public function create(array $data)
    {
        return Pelanggan::create([
            'nama' => $data['nama'],
            'nomor_hp' => $data['nomor_hp'] ?? null,
            'alamat' => $data['alamat'] ?? null,
        ]);
    }

    public function update($id, array $data)
    {
        $customer = Pelanggan::findOrFail($id);

        $customer->update([
            'nama' => $data['nama'],
            'nomor_hp' => $data['nomor_hp'] ?? null,
            'alamat' => $data['alamat'] ?? null,
        ]);

        return $customer;
    }

    public function delete($id)
    {
        $customer = Pelanggan::findOrFail($id);

        $customer->delete();

        return true;
    }
}