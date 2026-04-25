<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;

class UserService
{
    public function getAll(int $perPage = 15)
    {
        return User::with('role')->latest()->paginate($perPage);
    }

    public function find(int $id)
    {
        $user = User::with('role')->find($id);

        if (! $user) {
            throw new \App\Exceptions\AppException('User not found', 404);
        }

        return $user;
    }

    public function create(array $data)
    {
        if (empty($data['role_id'])) {
            $defaultRole = Role::where('name', 'user')->first();
            if ($defaultRole) {
                $data['role_id'] = $defaultRole->id;
            }
        }

        return User::create($data);
    }

    public function update(int $id, array $data)
    {
        $user = User::find($id);

        if (! $user) {
            throw new \App\Exceptions\AppException('User not found', 404);
        }

        $user->update($data);
        return $user;
    }

    public function destroy(int $id)
    {
        $user = User::find($id);

        if (! $user) {
            throw new \App\Exceptions\AppException('User not found', 404);
        }

        $user->delete();
        return $user;
    }
}