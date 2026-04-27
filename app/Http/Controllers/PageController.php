<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function dashboard()
    {
        $username = "Budi Pekerti";

        $activities = [
            ['date' => '27 April 2026', 'title' => 'Input Aset Lab Komputer', 'status' => 'Selesai'],
            ['date' => '26 April 2026', 'title' => 'Update Maintenance Server', 'status' => 'Proses'],
            ['date' => '25 April 2026', 'title' => 'Audit Barang Elektronik', 'status' => 'Selesai'],
        ];

        return view('dashboard', compact('username', 'activities'));
    }

    public function pengelolaan()
    {
        return view('pengelolaan');
    }

    public function profile()
    {
        $username = "Budi Pekerti";
        return view('profile', compact('username'));
    }
}
