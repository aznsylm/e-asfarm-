<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;

trait AdminAuthTrait
{
    protected function getAuthUser(): object
    {
        $role   = session()->get('role') ?? 'pengguna';
        $userId = (int) (session()->get('user_id') ?? 0);

        if ($role === 'superadmin') {
            return (object) [
                'id'           => 0,
                'username'     => session()->get('username') ?? 'SuperAdmin',
                'email'        => session()->get('email') ?? '',
                'role'         => 'superadmin',
                'padukuhan_id' => null,
            ];
        }

        if ($userId > 0) {
            $userData = (new UserModel())->find($userId);
            if ($userData) {
                return (object) [
                    'id'           => (int) $userData['id'],
                    'username'     => $userData['username'],
                    'email'        => $userData['email'],
                    'role'         => $userData['role'],
                    'padukuhan_id' => $userData['padukuhan_id'] ?? null,
                ];
            }
        }

        return (object) [
            'id'           => $userId,
            'username'     => session()->get('username') ?? 'Admin',
            'email'        => session()->get('email') ?? '',
            'role'         => $role,
            'padukuhan_id' => session()->get('padukuhan_id'),
        ];
    }
}
