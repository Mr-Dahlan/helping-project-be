<?php

namespace App\Services;

use App\Models\Layanan;
use Illuminate\Support\Facades\Auth;

class ServiceService
{
    public function getAll()
    {
        $user = Auth::user();

        $query = Layanan::query();

        // ✅ cashier hanya miliknya
        if ($user->role !== 'admin') {
            $query->where(
                'user_id',
                $user->id
            );
        }

        return $query
            ->latest()
            ->get();
    }

    public function findById($id)
    {
        $user = Auth::user();

        $query = Layanan::query();

        if ($user->role !== 'admin') {
            $query->where(
                'user_id',
                $user->id
            );
        }

        return $query->findOrFail($id);
    }

    public function create(array $data)
    {
        return Layanan::create([
            'user_id' => Auth::id(),

            'nama_layanan' =>
                $data['nama_layanan'],

            'kategori' =>
                $data['kategori'],

            'harga' =>
                $data['harga'],

            'satuan' =>
                $data['satuan'],

            'deskripsi' =>
                $data['deskripsi'] ?? null,
        ]);
    }

    public function update($id, array $data)
    {
        $service = $this->findById($id);

        $service->update([
            'nama_layanan' =>
                $data['nama_layanan'],

            'kategori' =>
                $data['kategori'],

            'harga' =>
                $data['harga'],

            'satuan' =>
                $data['satuan'],

            'deskripsi' =>
                $data['deskripsi'] ?? null,
        ]);

        return $service;
    }

    public function delete($id)
    {
        $service = $this->findById($id);

        $service->delete();

        return true;
    }
}