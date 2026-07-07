<?php

namespace App\Http\Controllers;

use App\Models\Memory;
use App\Models\Setting;
use Illuminate\Http\Request;

class ScrapbookController extends Controller
{
    public function index()
    {
        // Mengambil semua memori diurutkan berdasarkan tanggal / bobot custom
        $memories = Memory::orderBy('memory_date', 'asc')->get();

        // Memadatkan setting key-value agar mudah diakses di Blade
        $settings = Setting::pluck('value', 'key')->all();

        return view('scrapbook.index', compact('memories', 'settings'));
    }
}
