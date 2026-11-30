<?php

namespace App\Services;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class Operations
{

    public static function decryptId($value)
    {
        try {
            return Crypt::decrypt($value);
        } catch (DecryptException $e) {
            return redirect('/');
        }
    }

    public static function encryptId($value)
    {
        return Crypt::encrypt($value);
    }

    public static function updateSession(User $user) {
        session([
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'permission' => $user->permission,
                'name' => $user->name,
                'image' => $user->image
            ]
        ]);
    }

}