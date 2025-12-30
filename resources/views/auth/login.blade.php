<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>ເຂົ້າສູ່ລະບົບ</title>
</head>
<body class="bg-emerald-950 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-96 border-t-8 border-emerald-600">
        <h2 class="text-2xl font-bold text-emerald-900 mb-6 text-center">Login System</h2>
        
        @if($errors->any())
            <div class="bg-red-100 text-red-600 p-2 mb-4 rounded text-sm text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf <div class="mb-4">
                <label class="block text-emerald-800 text-sm font-bold mb-2 text-left">User:</label>
                <input type="text" name="username" class="w-full px-4 py-2 border border-emerald-200 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none" required>
            </div>
            <div class="mb-6">
                <label class="block text-emerald-800 text-sm font-bold mb-2 text-left">Password:</label>
                <input type="password" name="password" class="w-full px-4 py-2 border border-emerald-200 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none" required>
            </div>
            <button type="submit" class="w-full bg-emerald-700 text-white font-bold py-2 rounded-lg hover:bg-emerald-800 transition shadow-lg">
                ເຂົ້າສູ່ລະບົບ
            </button>
        </form>
    </div>
</body>
</html>