<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Lhk;
use Illuminate\Http\Request;
use App\Models\SK;
use App\Models\MOU;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $skCount = SK::count();
        $mouCount = MOU::count();
        $suratMasukCount = SuratMasuk::count();
        $suratKeluarCount = SuratKeluar::count();
        $userCount = User::count();
        $lhkCount=Lhk::count();
        return view('dashboard', compact('lhkCount','skCount', 'mouCount', 'suratMasukCount', 'suratKeluarCount', 'userCount'));
    }
}
