<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบงานรับสมัคร</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .text-outline {
            color: white;
            text-shadow:
                -1px -1px 0 #808080,
                1px -1px 0 #808080,
                -1px 1px 0 #808080,
                1px 1px 0 #808080;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-b from-teal-400 to-teal-500">
    <header class="bg-cover bg-center shadow-sm" style="background-image: url('https://png.pngtree.com/thumb_back/fh260/background/20231019/pngtree-vibrant-corrugated-paper-texture-in-shades-of-red-and-yellow-image_13690479.png');">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="https://www.npru.ac.th/2019/img/Npru-logo.png"
                    alt="NPRU Logo" class="h-20 w-auto">
                <div>
                    <h1 class="text-2xl font-bold text-black-900">มหาวิทยาลัยราชภัฏนครปฐม</h1>
                    <p class="text-2xl font-bold text-outline">Nakhon Pathom Rajabhat University</p>
                </div>
            </div>
            <div class="text-4xl font-bold text-black-600">Admission</div>
        </div>
    </header>
    <div class="flex">
        <aside class="w-64 bg-gray-700 min-h-screen">
            <div class="p-4">
                <h2 class="text-white font-bold mb-4">เมนูหลัก</h2>
                <nav class="space-y-2">
                    <a href="{{ url('/admission') }}" class="block text-white hover:bg-gray-600 px-3 py-2 rounded">ถอยกลับ</a>
                </nav>
            </div>
        </aside>
        <main class="flex-1 p-8">
            <div class="max-w-4xl mx-auto p-6 bg-white shadow-md rounded-lg">
                <h2 class="text-orange-600 font-bold text-xl mb-4">ลงทะเบียนผู้สมัคร</h2>
                <p class="mb-4 text-gray-700">กรุณากรอกข้อมูลที่มีเครื่องหมาย <span class="text-red-600">*</span> ให้ครบถ้วนแล้วกดปุ่มลงทะเบียน</p>
                
                <form class="space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center">
                        <label class="w-full md:w-1/3 font-semibold mb-2 md:mb-0" for="nationality">สัญชาติ <span class="text-red-600">*</span></label>
                        <select id="nationality" class="w-full md:w-2/3 border border-gray-300 rounded px-2 py-1">
                            <option>ไทย</option>
                            <option>อื่น ๆ</option>
                        </select>
                    </div>

                    <div class="flex flex-col md:flex-row md:items-center">
                        <label class="w-full md:w-1/3 font-semibold mb-2 md:mb-0" for="idnumber">เลขประจำตัวประชาชน/หนังสือเดินทาง <span class="text-red-600">*</span></label>
                        <input type="text" id="idnumber" class="w-full md:w-2/3 border border-gray-300 rounded px-2 py-1">
                    </div>

                    <div class="flex flex-col md:flex-row md:items-center">
                        <label class="w-full md:w-1/3 font-semibold mb-2 md:mb-0" for="title">คำนำหน้า <span class="text-red-600">*</span></label>
                        <select id="title" class="w-full md:w-2/3 border border-gray-300 rounded px-2 py-1">
                            <option>-</option>
                            <option>นาย</option>
                            <option>นาง</option>
                            <option>นางสาว</option>
                        </select>
                    </div>

                    <div class="flex flex-col md:flex-row md:items-center md:space-x-4 space-y-4 md:space-y-0">
                        <div class="flex flex-col md:flex-row md:items-center flex-1">
                            <label class="w-full md:w-1/3 font-semibold mb-2 md:mb-0" for="firstname">ชื่อ <span class="text-red-600">*</span></label>
                            <input type="text" id="firstname" class="w-full md:w-2/3 border border-gray-300 rounded px-2 py-1">
                        </div>
                        <div class="flex flex-col md:flex-row md:items-center flex-1">
                            <label class="w-full md:w-1/3 font-semibold mb-2 md:mb-0" for="lastname">นามสกุล <span class="text-red-600">*</span></label>
                            <input type="text" id="lastname" class="w-full md:w-2/3 border border-gray-300 rounded px-2 py-1">
                        </div>
                    </div>
                    
                    <div class="flex flex-col md:flex-row md:items-center md:space-x-4 space-y-4 md:space-y-0">
                        <div class="flex flex-col md:flex-row md:items-center flex-1">
                            <label class="w-full md:w-1/3 font-semibold mb-2 md:mb-0" for="firstname_en">ชื่อภาษาอังกฤษ ตัวพิมพ์ใหญ่</label>
                            <input type="text" id="firstname_en" class="w-full md:w-2/3 border border-gray-300 rounded px-2 py-1">
                        </div>
                        <div class="flex flex-col md:flex-row md:items-center flex-1">
                            <label class="w-full md:w-1/3 font-semibold mb-2 md:mb-0" for="lastname_en">นามสกุลภาษาอังกฤษ</label>
                            <input type="text" id="lastname_en" class="w-full md:w-2/3 border border-gray-300 rounded px-2 py-1">
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row md:items-center">
                        <label class="w-full md:w-1/3 font-semibold mb-2 md:mb-0" for="birthdate">วันเดือนปีเกิด <span class="text-red-600">*</span></label>
                        <div class="flex space-x-2 w-full md:w-2/3">
                            <select class="flex-1 border border-gray-300 rounded px-2 py-1">
                                <option>วัน</option>
                            </select>
                            <select class="flex-1 border border-gray-300 rounded px-2 py-1">
                                <option>เดือน</option>
                            </select>
                            <select class="flex-1 border border-gray-300 rounded px-2 py-1">
                                <option>ปี</option>
                            </select>
                        </div>
                    </div>

                    <div class="text-center pt-4">
                        <a href="{{ url('/login') }}" class="bg-green-500 hover:bg-green-600 text-white font-bold px-6 py-2 rounded">
                            ลงทะเบียน
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>