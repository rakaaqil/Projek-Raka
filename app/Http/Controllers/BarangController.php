<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = [
            ['id' => 'K001', 'nama' => 'Canon EOS 80D'],
            ['id' => 'C001', 'nama' => 'Tenda Dome 4 Orang']
        ];

        return view('barang.index', compact('barang'));
    }
}