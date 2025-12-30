<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post; 
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // 1. ສ່ວນສະແດງ Dashboard (ທີ່ເຈົ້າຂາດໄປ)
    public function showDashboard() {
        $notices = Post::where('type', 'notice')->latest()->get();
        $ads = Post::where('type', 'ads')->latest()->first();
        return view('dashboard', compact('notices', 'ads'));
    }

    // 2. ສ່ວນສະແດງໜ້າ Admin
    public function index() {
        if (auth()->user()->role !== 'admin') {
            return redirect('/dashboard')->with('error', 'ທ່ານບໍ່ມີສິດເຂົ້າເຖິງ');
        }
        $users = User::all();
        return view('admin.manage', compact('users'));
    }

    // 3. ສ່ວນບັນທຶກຂໍ້ມູນ (store, storeNotice, storeAds)
    public function store(Request $request) { /* ... */ }
    public function storeNotice(Request $request) { /* ... */ }
    public function storeAds(Request $request) { /* ... */ }
}