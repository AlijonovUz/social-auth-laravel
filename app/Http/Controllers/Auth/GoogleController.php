<?php

namespace App\Http\Controllers\Auth;

use App\Support\UsernameGenerator;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;


class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->redirect();
    }

    public function callback()
    {
        $google = Socialite::driver('google')->user();

        $user = User::firstOrCreate(
            ['google_id' => $google->getId()],
                [
                    'name' => $google->getName() ?? 'Google User',
                    'username' => UsernameGenerator::fromName($google->getName() ?? 'google-user'),
                    'email' => $google->getEmail(),
                    'avatar' => $google->getAvatar(),
            ]
        );

        $user->update([
            'name' => $google->getName() ?? $user->name,
            'email' => $google->getEmail() ?? $user->email,
            'avatar' => $google->getAvatar() ?? $user->avatar,
        ]);

        Auth::login($user);

        return redirect()->route('home');
    }
}
