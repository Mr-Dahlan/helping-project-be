<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function getAllUsers()
    {
        return User::latest()->get();
    }

    public function getUserById(int $id)
    {
        return User::findOrFail($id);
    }

    public function createUser(array $data)
    {
        return User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'phone'     => $data['phone'] ?? null,
            'password'  => Hash::make($data['password']),
            'role'      => $data['role'] ?? 'user',
            'is_active' => $data['is_active'] ?? true,
        ]);
    }

    public function updateUser(int $id, array $data)
    {
        $user = User::findOrFail($id);

        $user->update([
            'name'      => $data['name'] ?? $user->name,
            'email'     => $data['email'] ?? $user->email,
            'phone'     => $data['phone'] ?? $user->phone,
            'role'      => $data['role'] ?? $user->role,
            'is_active' => $data['is_active'] ?? $user->is_active,
        ]);

        if (!empty($data['password'])) {
            $user->update([
                'password' => Hash::make($data['password'])
            ]);
        }

        return $user;
    }

    public function deleteUser(int $id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return true;
    }
}