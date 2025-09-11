<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');   // หน้าแรก
});

Route::get('/admission', function () {
    return view('admission');   // หน้าสมัครเรียน
});

Route::get('/system', function () {
    return view('system');   // กรองข้อมูลลงทะเบียน
});

Route::get('/login', function () {
    return view('login');   // เข้าสู่ระบบ
});

Route::get('/forgot', function () {
    return view('forgot');   // ลืมรหัสผ่าน
});

Route::get('/web', function () {
    return view('web');   // ลืมรหัสผ่าน
});