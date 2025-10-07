<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Uts;

class UtsController extends Controller
{
    /**
     * Menampilkan halaman utama UTS dengan dua menu.
     */
    public function index()
    {
        return view('uts.index');
    }

    /**
     * Menampilkan halaman untuk menu UTS Pemrograman Web.
     */
    public function pemrogramanWeb()
    {
        return view('uts.pemrograman-web');
    }

    /**
     * Menampilkan halaman untuk menu UTS Database.
     */
    public function database()
    {
        $dataUts = Uts::all();

        return view('uts.database', compact('dataUts'));
    }
}
