<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use App\Models\Buku;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:user')->except([
            'loginForm', 'login', 'registerForm', 'register', 'forgotForm', 'sendResetLink', 'resetForm', 'resetPassword', 'landing'
        ]);
    }

    // LANDING PAGE (public - sebelum login)
    public function landing()
    {
        $testimonials = Testimonial::with('user')->latest()->take(6)->get();

        $bukuRekomendasi = Buku::with('kategoris')
            ->withCount('likes')
            ->where('stok', '>', 0)
            ->orderBy('likes_count', 'desc')
            ->take(8)
            ->get();

        return view('landing', compact('testimonials', 'bukuRekomendasi'));
    }

    public function registerForm()
    {
        return view('user.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'no_tlpn' => 'required',
            'password' => 'required|min:6'
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'no_tlpn' => $request->no_tlpn,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        return redirect('/login')->with('success', 'Register berhasil, silakan login');
    }

    public function loginForm()
    {
        if (Auth::check()) {
            return redirect('/home');
        }
        return view('user.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $login = $request->login;
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $field => $login,
            'password' => $request->password,
            'role' => 'user'
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/home');
        }

        return back()->with('error', 'Login gagal');
    }

    public function home()
    {
        $testimonials = Testimonial::with('user')->latest()->get();
        $myTesti = Testimonial::where('user_id', auth()->id())->first();

        $bukuRekomendasi = Buku::with('kategoris')
            ->withCount('likes')
            ->where('stok', '>', 0)
            ->orderBy('likes_count', 'desc')
            ->take(4)
            ->get();

        return view('user.home', compact('testimonials', 'myTesti', 'bukuRekomendasi'));
    }

    public function getRekomendasi()
    {
        try {
            $bukuRekomendasi = Buku::with('kategoris')
                ->withCount('likes')
                ->where('stok', '>', 0)
                ->orderBy('likes_count', 'desc')
                ->take(4)
                ->get();

            return response()->json($bukuRekomendasi);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function forgotForm()
    {
        return view('user.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Link reset password sudah dikirim ke email')
            : back()->with('error', 'Email tidak ditemukan');
    }

    public function resetForm($token)
    {
        return view('user.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required'
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect('/login')->with('success', 'Password berhasil diubah')
            : back()->with('error', 'Token tidak valid');
    }
}