<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class OAuthService
{
    public function handleSocialUser($socialUser, $provider)
    {
        $user = User::updateOrCreate(
            [
                'email' => $socialUser->getEmail(),
            ],
            [
                'name' => $socialUser->getName(),
                'provider_id' => $socialUser->getId(),
                'provider_name' => $provider,
                'password' => Hash::make(str()->random(24)),
            ]
        );

        $role = Role::firstOrCreate(
            ['name' => 'employee', 'guard_name' => 'api']
        );
        $user->assignRole($role);
        $token = $user->createToken('myapptoken')->plainTextToken;
        return [$user, $token];
    }
}