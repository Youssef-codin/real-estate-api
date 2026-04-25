<?php

namespace App\Services;

use App\Models\Role;

class RoleService
{
    public function getAll(int $perPage = 15)
    {
        return Role::withCount('users')->latest()->paginate($perPage);
    }

    public function find(int $id)
    {
        $role = Role::with('users')->find($id);

        if (! $role) {
            throw new \App\Exceptions\AppException('Role not found', 404);
        }

        return $role;
    }

    public function create(array $data)
    {
        return Role::create($data);
    }

    public function update(int $id, array $data)
    {
        $role = Role::find($id);

        if (! $role) {
            throw new \App\Exceptions\AppException('Role not found', 404);
        }

        $role->update($data);
        return $role;
    }

    public function destroy(int $id)
    {
        $role = Role::find($id);

        if (! $role) {
            throw new \App\Exceptions\AppException('Role not found', 404);
        }

        if ($role->users()->exists()) {
            throw new \App\Exceptions\AppException('Cannot delete role with assigned users', 409);
        }

        $role->delete();
        return $role;
    }
}