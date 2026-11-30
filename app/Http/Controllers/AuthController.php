<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\WelcomeUser;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function index()
    {
        // Kalau sudah login, tidak perlu lihat halaman login lagi
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Data tambahan ini terpisah dari status autentikasi
            session(['last_login' => now()]);

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->onlyInput('email');
    }

    public function registerForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);
        // Role SELALU 'pasien', tidak diambil dari form
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'], // otomatis di-hash oleh model
            'role'     => 'pasien',
        ]);

        // Kirim notifikasi email selamat datang
        $user->notify(new WelcomeUser());

        // Langsung login setelah daftar
        Auth::login($user);
        $request->session()->regenerate();
        session(['last_login' => now()]);
        return redirect()->route('dashboard')
            ->with('success', 'Registrasi berhasil!');
    }

    public function forgotPasswordForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.exists' => 'Email tidak terdaftar.',
        ]);
        $user           = User::where('email', $data['email'])->first();
        $user->password = $data['password']; // otomatis di-hash oleh model
        $user->save();
        return redirect()->route('login')
            ->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        $googleUser = Socialite::driver('google')
            ->setHttpClient(new Client(['verify' => false]))
            ->stateless()
            ->user();

        // Cari user di database berdasarkan email Google, jika belum ada maka buat akun pasien baru
        $user = User::firstOrCreate(
            ['email' => $googleUser->email],
            [
                'name'     => $googleUser->name,
                'password' => Str::random(16), // otomatis di-hash oleh model User
                'role'     => 'pasien',
            ]
        );

        // Kirim notifikasi jika akun baru saja dibuat lewat Google
        if ($user->wasRecentlyCreated) {
            $user->notify(new WelcomeUser());
        }

        Auth::login($user);
        $request->session()->regenerate();
        session(['last_login' => now()]);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Login dengan Google berhasil!');
    }
}

