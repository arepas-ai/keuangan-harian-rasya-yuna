<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        $data = Transaksi::all();

        $saldo = 0;
        foreach ($data as $t) {
            if ($t->jenis == 'masuk') {
                $saldo += $t->jumlah;
            } else {
                $saldo -= $t->jumlah;
            }
        }

        return view('transaksi.index', compact('data', 'saldo'));
    }

    public function create()
    {
        return view('transaksi.create');
    }

    public function store(Request $request)
    {
        Transaksi::create([
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah,
            'jenis' => $request->jenis
        ]);

        return redirect('/transaksi');
    }
}