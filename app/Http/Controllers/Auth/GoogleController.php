<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();

            $findUser = User::where('google_id', $user->getId())
                ->orWhere('email', $user->getEmail())
                ->first();

            if ($findUser) {
                if (!$findUser->google_id) {
                    $findUser->update(['google_id' => $user->getId()]);
                }

                Auth::login($findUser);
                return redirect()->intended('/');
            } else {
                $newUser = User::create([
                    'name' => $user->getName(),
                    'email' => $user->getEmail(),
                    'google_id' => $user->getId(),
                    'avatar' => $user->getAvatar(),
                    'password' => Hash::make(Str::random(16)),
                    'role' => 'buyer',
                ]);

                Auth::login($newUser);
                return redirect()->intended('/');
            }

        } catch (Exception $e) {
            return redirect('login')->with('error', 'Gagal login dengan Google.');
        }
    }
}
