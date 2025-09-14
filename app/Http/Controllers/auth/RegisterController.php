<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // แสดงฟอร์ม
    public function show()
    {
        return view('auth.system'); 
    }

    // รับข้อมูลจากฟอร์ม
    public function store(Request $request)
    {
        // ตรวจสอบข้อมูล
        $request->validate([
            'nationality' => 'required',
            'idnumber'    => 'required',
            'title'       => 'required',
            'firstname'   => 'required',
            'lastname'    => 'required',
            'day'         => 'required|integer',
            'month'       => 'required|integer',
            'year'        => 'required|integer',
        ]);

        // สร้าง birth_date จากวัน เดือน ปี
        $birthDate = sprintf('%04d-%02d-%02d', $request->year, $request->month, $request->day);

        // สร้าง user ใหม่
        $user = User::create([
            'nationality'    => $request->nationality,
            'id_number'      => $request->idnumber,
            'title'          => $request->title,
            'first_name'     => $request->firstname,
            'last_name'      => $request->lastname,
            'birth_day'      => $request->day,
            'birth_month'    => $request->month,
            'birth_year'     => $request->year,
            'birth_date'     => $birthDate,
            'password'       => Hash::make($request->idnumber),
        ]);

        return redirect()->route('login')->with('success', 'ลงทะเบียนสำเร็จ! กรุณาเข้าสู่ระบบด้วยรหัสผ่านที่กำหนด.');
    }
}
