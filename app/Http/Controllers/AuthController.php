<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // FORM REGISTER
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // AKSI REGISTER
    public function registeruser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:5|confirmed',
        ]);

        $userCount = User::count();

        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));
        $user->role = $userCount === 0 ? 'admin' : 'user';
        $user->save();

        return redirect('/')->with('success', 'Registrasi berhasil. Silakan login!');
    }

    // FORM LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    // AKSI LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:5',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'Login Berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // AKSI LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil Logout!');
    }

    // TAMPILKAN PROFIL
    public function getProfile()
    {
        $userId = Auth::id();
        $profile = Profile::where('user_id', $userId)->first();

        if ($profile) {
            return view('profile.show', ['profile' => $profile]);
        } else {
            return view('profile.create');
        }
    }

    // FORM EDIT PROFIL
    public function editProfile($id)
    {
        $profile = Profile::findOrFail($id);
        return view('profile.edit', ['profile' => $profile]);
    }

    // BUAT PROFIL
    public function createProfile(Request $request)
    {
        $request->validate([
            'age' => 'required|integer|min:1',
            'address' => 'required|string|max:255',
            'photo' => 'nullable|mimes:jpeg,png,jpg|max:2048',
        ]);

        $userId = Auth::id();

        $profile = new Profile();
        $profile->age = $request->input('age');
        $profile->address = $request->input('address');
        $profile->user_id = $userId;

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('profile_photos'), $photoName);
            $profile->photo = $photoName;
        }

        $profile->save();

        return redirect('/profile')->with('success', 'Profil berhasil dibuat!');
    }

    // UPDATE PROFIL
    public function updateProfile(Request $request, $id)
    {
        $request->validate([
            'age' => 'required|integer|min:1',
            'address' => 'required|string|max:255',
            'photo' => 'nullable|mimes:jpeg,png,jpg|max:2048',
        ]);

        $profile = Profile::findOrFail($id);
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($profile->photo && file_exists(public_path('profile_photos/' . $profile->photo))) {
                unlink(public_path('profile_photos/' . $profile->photo));
            }
            
            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('profile_photos'), $photoName);
            $profile->photo = $photoName;
        }
        
        $profile->age = $request->input('age');
        $profile->address = $request->input('address');
        $profile->save();

        return redirect('/profile')->with('success', 'Profil berhasil diperbarui!');
    }
}
