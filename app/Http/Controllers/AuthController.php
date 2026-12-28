<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public static function home()
    {
        return Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard');
    }

    public function showLogin() { return view('auth.login'); }

    public function login(Request $r)
    {
        $r->validate(['login' => 'required', 'password' => 'required']);
        $field = filter_var($r->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$field => $r->login, 'password' => $r->password], $r->boolean('remember'))) {
            $r->session()->regenerate();
            return redirect(self::home()); // admin -> admin panel, user -> user panel
        }
        return back()->withErrors(['login' => 'Invalid username/email or password.'])->onlyInput('login');
    }

    public function showRegister() { return view('auth.register'); }

    public function register(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|alpha_dash|max:50|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'contact_number' => 'nullable|digits_between:7,15',
            'password' => 'required|min:6|confirmed',
        ]);
        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'], 'username' => $data['username'],
                'email' => $data['email'], 'password' => $data['password'], 'role' => 'user',
            ]);

            // skip references already used by patients the admin added
            $number = 1000 + $user->id;
            while (Patient::where('patient_reference', 'PT-' . $number)->exists()) {
                $number++;
            }

            Patient::create([
                'user_id' => $user->id,
                'patient_reference' => 'PT-' . $number,
                'patient_name' => $data['name'],
                'contact_number' => $data['contact_number'] ?? null,
                'email' => $data['email'],
            ]);

            return $user;
        });
        Auth::login($user);
        return redirect(self::home());
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
