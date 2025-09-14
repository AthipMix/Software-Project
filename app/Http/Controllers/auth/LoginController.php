<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    // แสดงฟอร์ม login
    public function show()
    {
        return view('auth.login'); // resources/views/login.blade.php
    }

    // ทำการ login
    public function login(Request $request)
    {
        // ตรวจสอบข้อมูล
        $credentials = $request->validate([
            'idnumber' => 'required',
            'password' => 'required',
        ]);

        // ดึง user จาก idnumber
        $user = User::where('id_number', $request->idnumber)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate(); // ป้องกัน session fixation
            return redirect()->intended('/'); // กลับไปหน้าที่ต้องการ หรือหน้า index
        }

        return back()->withErrors([
            'idnumber' => 'เลขบัตรประชาชนหรือรหัสผ่านไม่ถูกต้อง',
        ])->withInput();
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admission'); 
    }
}
