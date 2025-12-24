<?php

namespace App\Service;


use App\Models\Profile;


class ProfileService
{

    public static function update(Profile $profile, array $data): Profile
    {

        $profile->user()->update([
            'name' => $data['user']['name'],
            'email' => $data['user']['email'],
            ]);
        unset($data['user']);

        $profile->update($data);
        return $profile->fresh();
    }

}
