<?php

namespace App\Services;

use App\Models\Layanan;
use Illuminate\Support\Facades\Auth;

class ServiceService
{
    public function getAll()
    {
        return Layanan::where('user_id', Auth::id())
            ->latest()
            ->get();
    }

    public function findById($id)
    {
        return Layanan::where('user_id', Auth::id())
            ->findOrFail($id);
    }

    public function create(array $data)
    {
        return Layanan::create([
            'user_id' => Auth::id(),

            'nama_layanan' => $data['nama_layanan'],
            'kategori' => $data['kategori'],
            'harga' => $data['harga'],
            'satuan' => $data['satuan'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);
    }

    public function update($id, array $data)
    {
        $service = Layanan::where('user_id', Auth::id())
            ->findOrFail($id);

        $service->update([
            'nama_layanan' => $data['nama_layanan'],
            'kategori' => $data['kategori'],
            'harga' => $data['harga'],
            'satuan' => $data['satuan'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        return $service;
    }

    public function delete($id)
    {
        $service = Layanan::where('user_id', Auth::id())
            ->findOrFail($id);

        $service->delete();

        return true;
    }
}