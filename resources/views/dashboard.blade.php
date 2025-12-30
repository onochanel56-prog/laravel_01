<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Dashboard</title>
</head>
<body class="bg-gray-100 font-sans">
    <nav class="bg-emerald-900 text-white p-4 shadow-lg flex justify-between items-center">
        <div class="text-xl font-bold text-emerald-400 italic">GREEN SYSTEM</div>
        <div class="flex items-center space-x-6">
            @if(Auth::user()->role === 'admin')
                <a href="/admin/manage-users" class="text-sm bg-emerald-700 hover:bg-emerald-600 px-3 py-1 rounded transition">⚙️ ຈັດການລະບົບ</a>
            @endif
            <button class="relative hover:text-emerald-300">🔔 
                <span class="absolute -top-2 -right-2 bg-red-600 text-[10px] px-1.5 rounded-full">{{ count($notices) }}</span>
            </button>
            <span class="text-sm">ສະບາຍດີ, {{ Auth::user()->name }}</span>
            <a href="/logout" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-sm transition">ອອກຈາກລະບົບ</a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto mt-10 p-6">
        
        <div class="bg-emerald-800 text-white p-12 rounded-3xl mb-10 shadow-2xl relative overflow-hidden">
            <div class="relative z-10">
                @if($notices->isNotEmpty())
                    <h1 class="text-4xl font-extrabold mb-2 uppercase italic">📢 {{ $notices->first()->title }}</h1>
                    <p class="text-emerald-100 text-lg italic">{{ $notices->first()->content }}</p>
                    <p class="text-xs mt-4 text-emerald-400">ໂພສເມື່ອ: {{ $notices->first()->created_at->diffForHumans() }}</p>
                @else
                    <h1 class="text-4xl font-extrabold mb-2">📢 ປະກາດສຳຄັນ!</h1>
                    <p class="text-emerald-100 text-lg italic">ຍິນດີຕ້ອນຮັບພະນັກງານທຸກທ່ານເຂົ້າສູ່ລະບົບໃໝ່.</p>
                @endif
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 text-9xl">🌿</div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                <a href="index_stock.php" class="bg-white p-10 rounded-2xl shadow-md border-b-8 border-emerald-600 hover:-translate-y-2 transition duration-300 group text-center">
                    <span class="text-5xl block mb-4">📦</span>
                    <h3 class="text-2xl font-bold text-emerald-900 group-hover:text-emerald-600">ຈັດການ Stock</h3>
                    <p class="text-gray-400 mt-2 italic text-sm text-gray-400">link: index_stock.php</p>
                </a>
                
                <a href="sellout.php" class="bg-white p-10 rounded-2xl shadow-md border-b-8 border-emerald-600 hover:-translate-y-2 transition duration-300 group text-center">
                    <span class="text-5xl block mb-4">💰</span>
                    <h3 class="text-2xl font-bold text-emerald-900 group-hover:text-emerald-600">ແຈ້ງ Sell Out</h3>
                    <p class="text-gray-400 mt-2 italic text-sm text-gray-400">link: sellout.php</p>
                </a>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-orange-500">
                <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                    <span class="text-orange-500">📰</span> ຂ່າວສານທັງໝົດ
                </h3>
                <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2">
                    @forelse($notices as $item)
                        <div class="border-b border-gray-100 pb-3 last:border-0 hover:bg-orange-50 p-2 rounded transition">
                            <h4 class="font-bold text-orange-700 text-sm italic">📌 {{ $item->title }}</h4>
                            <p class="text-xs text-gray-600 mt-1 line-clamp-2">{{ $item->content }}</p>
                            <span class="text-[10px] text-gray-400 block mt-1">{{ $item->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm italic text-center py-10">ບໍ່ມີແຈ້ງການອື່ນໆ</p>
                    @endforelse
                </div>

                @if($ads)
                    <div class="mt-6 p-4 bg-orange-100 rounded-xl border border-orange-200">
                        <span class="text-[10px] font-bold text-orange-500 uppercase">Featured Ads</span>
                        <p class="text-sm font-bold text-orange-900 italic mt-1">{{ $ads->title }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>