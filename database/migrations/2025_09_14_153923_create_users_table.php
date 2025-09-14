<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void  
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nationality');             // สัญชาติ
            $table->string('id_number')->unique();     // เลขบัตรประชาชน (ใช้ login)
            $table->string('title');                   // คำนำหน้า
            $table->string('first_name');
            $table->string('last_name');
            $table->string('first_name_en')->nullable();
            $table->string('last_name_en')->nullable();
            $table->integer('birth_day');
            $table->integer('birth_month');
            $table->integer('birth_year');
            $table->date('birth_date');                // วันเกิดรวม
            $table->string('password');                // รหัสผ่าน (hash จากเลขบัตร)
            $table->rememberToken();                   // สำหรับ "จำฉันไว้"
            $table->timestamps();                      // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
