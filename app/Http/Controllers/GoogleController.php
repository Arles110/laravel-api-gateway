<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    // Arahkan user ke halaman login Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Tangkap data user dari Google
   public function handleGoogleCallback()
{
// Tambahkan ->stateless() sebelum ->user()
    $user = Socialite::driver('google')->stateless()->user();
    // Cari berdasarkan EMAIL, bukan google_id
    $finduser = User::updateOrCreate(
        ['email' => $user->email], // Kunci pencarian
        [
            'google_id' => $user->id,
            'name' => $user->name,
            'avatar' => $user->avatar,
            // Password hanya dibuat jika user benar-benar baru
            'password' => bcrypt('12345678'), 
        ]
    );

    Auth::login($finduser);

    return redirect('/dashboard');
}
    public function logout()
{
    Auth::logout(); // Menghapus session user
    request()->session()->invalidate(); // Mematikan session saat ini
    request()->session()->regenerateToken(); // Mencegah serangan CSRF

    return redirect('/'); // Balikkan user ke halaman utama atau login
}
}