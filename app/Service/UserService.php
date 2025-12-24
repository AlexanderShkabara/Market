<?php

namespace App\Service;

use App\Models\User;

class UserService
{
    public static function store(array $data): User
    {
        $roleId = $data['role_id'];
        unset($data['role_id']);
        $user = User::create($data);
        $user->roles()->syncWithoutDetaching($roleId);
        return $user;
    }

    public static function update(User $user, array $data): User
    {
        $roleId = $data['role_id'];
        $user->roles()->sync($roleId);
        unset($data['role_id']);
        $user->update($data);
        return $user->fresh();
    }
}
