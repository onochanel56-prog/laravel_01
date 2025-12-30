<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ເພີ່ມຕົວນີ້ເພື່ອແກ້ Error Class Auth not found

class AuthController extends Controller
{
    public function login(Request $request) {
        // ກວດສອບຂໍ້ມູນທີ່ປ້ອນເຂົ້າມາ
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // ກວດສອບ User ແລະ Password ໃນ Database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        // ຖ້າ Login ບໍ່ຜ່ານ
        return back()->withErrors(['msg' => 'User ຫຼື Password ບໍ່ຖືກຕ້ອງ']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}