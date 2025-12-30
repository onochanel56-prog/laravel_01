<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Management</title>
</head>
<body class="bg-gray-100 flex min-h-screen font-sans">
    
    <div class="w-64 bg-emerald-950 text-white p-6 shadow-xl">
        <h2 class="text-2xl font-bold mb-10 text-emerald-400 italic">ADMIN PANEL</h2>
        <nav class="space-y-4">
            <a href="#user-section" class="block p-3 bg-emerald-800 rounded shadow-md">👤 ສ້າງ Account User</a>
            <a href="#notice-section" class="block p-3 hover:bg-emerald-800 rounded transition">📢 ຈັດການແຈ້ງການ</a>
            <a href="#ads-section" class="block p-3 hover:bg-emerald-800 rounded transition">🖼️ ຈັດການໂຄສະນາ</a>
            <div class="pt-10">
                <a href="/dashboard" class="block p-2 text-sm text-emerald-300 border border-emerald-800 rounded text-center hover:bg-emerald-900">⬅️ ກັບໜ້າ Dashboard</a>
            </div>
        </nav>
    </div>

    <div class="flex-1 p-10 overflow-y-auto h-screen">
        
        @if(session('success'))
            <div class="bg-green-500 text-white p-4 rounded-xl mb-6 font-bold text-center shadow-lg animate-bounce">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div id="user-section" class="mb-16">
            <h3 class="text-2xl font-bold text-emerald-900 mb-6 flex items-center gap-2">
                <span class="bg-emerald-100 p-2 rounded-lg">👤</span> ສ້າງ Account ພະນັກງານໃໝ່
            </h3>
            <form action="/admin/create-user" method="POST" class="bg-white p-8 rounded-2xl shadow-lg grid grid-cols-2 gap-6 text-left border-t-4 border-emerald-500">
                @csrf 
                <div class="space-y-1">
                    <label class="font-bold text-gray-700">1. Code Staff:</label>
                    <input type="text" name="staff_code" class="w-full border-2 border-gray-100 p-3 rounded-xl focus:border-emerald-500 outline-none" placeholder="STF001" required>
                </div>
                <div class="space-y-1">
                    <label class="font-bold text-gray-700">2. Full Name:</label>
                    <input type="text" name="full_name" class="w-full border-2 border-gray-100 p-3 rounded-xl focus:border-emerald-500 outline-none" required>
                </div>
                <div class="space-y-1">
                    <label class="font-bold text-gray-700">3. Department:</label>
                    <select name="department" class="w-full border-2 border-gray-100 p-3 rounded-xl focus:border-emerald-500 outline-none">
                        <option value="IT">IT</option>
                        <option value="Sales">Sales</option>
                        <option value="Accounting">Accounting</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="font-bold text-gray-700">4. User (Login):</label>
                    <input type="text" name="username" class="w-full border-2 border-gray-100 p-3 rounded-xl focus:border-emerald-500 outline-none" required>
                </div>
                <div class="col-span-2 space-y-1">
                    <label class="font-bold text-gray-700">5. Password:</label>
                    <input type="password" name="password" class="w-full border-2 border-gray-100 p-3 rounded-xl focus:border-emerald-500 outline-none" required>
                </div>
                <button type="submit" class="col-span-2 bg-emerald-700 text-white py-4 rounded-xl font-bold hover:bg-emerald-800 shadow-lg transition duration-300 transform hover:scale-[1.01]">
                    🚀 ຢືນຢັນການສ້າງ Account
                </button>
            </form>
        </div>

        <div id="notice-section" class="mb-16">
            <h3 class="text-2xl font-bold text-blue-900 mb-6 flex items-center gap-2">
                <span class="bg-blue-100 p-2 rounded-lg">📢</span> ຈັດການແຈ້ງການ (Notice)
            </h3>
            <form action="/admin/create-notice" method="POST" class="bg-white p-8 rounded-2xl shadow-lg space-y-4 border-t-4 border-blue-500">
                @csrf
                <div class="text-left">
                    <label class="font-bold text-gray-700 uppercase text-sm">ຫົວຂໍ້ແຈ້ງການ:</label>
                    <input type="text" name="title" class="w-full border-2 border-gray-100 p-3 rounded-xl focus:border-blue-500 outline-none" placeholder="ປະກາດມື້ພັກ, ແຈ້ງການປະຊຸມ..." required>
                </div>
                <div class="text-left">
                    <label class="font-bold text-gray-700 uppercase text-sm">ລາຍລະອຽດ:</label>
                    <textarea name="content" rows="4" class="w-full border-2 border-gray-100 p-3 rounded-xl focus:border-blue-500 outline-none" placeholder="ເນື້ອຫາແຈ້ງການທັງໝົດ..." required></textarea>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-md">
                    📤 ໂພສແຈ້ງການທັນທີ
                </button>
            </form>
        </div>

        <div id="ads-section" class="mb-16">
            <h3 class="text-2xl font-bold text-orange-900 mb-6 flex items-center gap-2">
                <span class="bg-orange-100 p-2 rounded-lg">🖼️</span> ຈັດການໂຄສະນາ (Ads)
            </h3>
            <form action="/admin/create-ads" method="POST" class="bg-white p-8 rounded-2xl shadow-lg space-y-4 border-t-4 border-orange-500">
                @csrf
                <div class="text-left">
                    <label class="font-bold text-gray-700 uppercase text-sm">ຊື່ໂຄສະນາ / ຄຳບັນຍາຍ:</label>
                    <input type="text" name="title" class="w-full border-2 border-gray-100 p-3 rounded-xl focus:border-orange-500 outline-none" placeholder="ໂປຣໂມຊັ່ນສິນຄ້າໃໝ່, Banner ງານລ້ຽງ..." required>
                </div>
                <div class="bg-orange-50 p-6 rounded-xl border-2 border-dashed border-orange-200 text-center">
                    <p class="text-orange-800 text-sm">ໃນຂັ້ນຕອນນີ້ ລະບົບຈະບັນທຶກເປັນຂໍ້ຄວາມກ່ອນ</p>
                </div>
                <button type="submit" class="w-full bg-orange-500 text-white py-3 rounded-xl font-bold hover:bg-orange-600 transition shadow-md">
                    💾 ບັນທຶກໂຄສະນາ
                </button>
            </form>
        </div>

        <div class="mt-12 bg-white rounded-2xl shadow-xl overflow-hidden border-t-8 border-emerald-900">
            <div class="p-4 bg-emerald-900 text-white font-bold flex justify-between items-center">
                <span>ລາຍຊື່ Account ທັງໝົດ</span>
                <span class="bg-emerald-700 px-3 py-1 rounded text-xs">Total: {{ count($users) }}</span>
            </div>
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-emerald-900 border-b">
                    <tr>
                        <th class="p-4">Staff Code</th>
                        <th class="p-4">Name</th>
                        <th class="p-4">Dept</th>
                        <th class="p-4">User</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($users as $user)
                    <tr class="hover:bg-emerald-50 transition">
                        <td class="p-4 font-bold text-emerald-700">{{ $user->staff_code }}</td>
                        <td class="p-4">{{ $user->name }}</td>
                        <td class="p-4 font-medium">{{ $user->department }}</td>
                        <td class="p-4 text-gray-500 italic">{{ $user->username }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>