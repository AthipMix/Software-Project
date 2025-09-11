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
        .key-icon {
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
            color: #d1d5db; /* Gray shade */
            transform: scaleX(-1);
            width: 200px;
            height: 200px;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-b from-teal-400 to-teal-500">
    <header class="bg-cover bg-center shadow-sm" style="background-image: url('https://png.pngtree.com/thumb_back/fh260/background/20231019/pngtree-vibrant-corrugated-paper-texture-in-shades-of-red-and-yellow-image_13690479.png');">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="https://www.npru.ac.th/2019/img/Npru-logo.png" alt="NPRU Logo" class="h-20 w-auto">
                <div>
                    <h1 class="text-2xl font-bold text-black">มหาวิทยาลัยราชภัฏนครปฐม</h1>
                    <p class="text-2xl font-bold text-outline">Nakhon Pathom Rajabhat University</p>
                </div>
            </div>
            <div class="text-4xl font-bold text-black">Admission</div>
        </div>
    </header>

    <div class="flex min-h-screen">

        <aside class="w-64 bg-gray-700">
            <div class="p-4">
                <h2 class="text-white font-bold mb-4">เมนูหลัก</h2>
                <nav class="space-y-2">
                    <a href="{{ url('/admission') }}" class="block text-white hover:bg-gray-600 px-3 py-2 rounded">หน้าเริ่มต้น</a>
                </nav>
            </div>
        </aside>
        <main class="flex-1 flex items-start justify-center p-6 mt-16">

            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-auto overflow-hidden">

                <div class="bg-blue-100 text-center py-4 px-6 border-b-2 border-blue-200">
                    <h1 class="text-xl text-blue-800 font-semibold">กรุณาป้อนรหัสประจำตัวและรหัสผ่าน</h1>
                </div>
                
                <div class="flex flex-col md:flex-row items-center justify-center p-8">

                    <div class="flex-shrink-0 md:mr-8 mb-6 md:mb-0">
                        <svg class="key-icon" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12.65,10.65L5.7,17.6c-0.2,0.2-0.2,0.5,0,0.7l0.7,0.7c0.2,0.2,0.5,0.2,0.7,0L14,12.05L12.65,10.65 M21.75,7.35l-1.4-1.4c-0.2-0.2-0.5-0.2-0.7,0l-6.2,6.2l-1.4-1.4l6.2-6.2c0.2-0.2,0.2-0.5,0-0.7l-0.7-0.7c-0.2-0.2-0.5-0.2-0.7,0l-6.2,6.2l-1.4-1.4l6.2-6.2c0.2-0.2,0.2-0.5,0-0.7l-0.7-0.7c-0.2-0.2-0.5-0.2-0.7,0l-6.2,6.2L4.5,9.45l-1.4,1.4l1.4,1.4L10,18.5L8.6,19.9l-1.4-1.4L5.8,19.9l1.4,1.4c0.2,0.2,0.2,0.5,0,0.7l-0.7,0.7c-0.2,0.2-0.5,0.2-0.7,0l-1.4-1.4c-0.2-0.2-0.2-0.5,0-0.7l1.4-1.4l-1.4-1.4l-1.4,1.4c-0.2,0.2-0.5,0.2-0.7,0l-0.7-0.7c-0.2-0.2-0.2-0.5,0-0.7l1.4-1.4l-1.4-1.4l-1.4,1.4c-0.2,0.2-0.5,0.2-0.7,0l-0.7-0.7c-0.2-0.2-0.2-0.5,0-0.7l1.4-1.4l-1.4-1.4L0.8,5.4l1.4-1.4l1.4,1.4L6.9,3.3l1.4,1.4l-1.4,1.4l1.4,1.4l1.4-1.4l1.4,1.4L18.6,5.4l1.4,1.4l1.75,1.75l-1.4,1.4L19.3,9.45l1.4,1.4l1.4-1.4L21.75,7.35z"></path>
                        </svg>
                    </div>

                    <div class="w-full">
                        <form class="space-y-4">
                            <div>
                                <label for="username" class="block text-sm font-medium text-gray-700">เลขบัตรประชาชน</label>
                                <input type="text" id="username" name="username" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700">รหัสผ่าน</label>
                                <input type="password" id="password" name="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div class="pt-4">
                                 <a href="{{ url('/web') }}" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    เข้าระบบ
                                </a>
                            </div>
                        </form>

                        <div class="mt-4 text-center text-sm space-y-2">
                            <a href="{{ url('/system') }}" class="text-blue-600 hover:text-blue-500 block">ลงทะเบียน/สมัคร</a>
                            <a href="{{ url('/forgot')}}" class="text-blue-600 hover:text-blue-500 block">ลืมรหัสผ่าน/ขอรหัสผ่านใหม่</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
