<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Senyawa;
use App\Models\Unsur;

class ReaksiController extends Controller
{
    public function index(Request $request)
    {
        $unsurs = Unsur::orderBy('nama_unsur')->get();
        $hasil = collect();
        $fotos = [];

        if ($request->isMethod('post')) {
            $unsur1 = $request->input('unsur1');
            $unsur2 = $request->input('unsur2');

            $hasil = Senyawa::whereHas('unsurs', function($q) use ($unsur1, $unsur2) {
                $q->whereIn('id_unsur', [$unsur1, $unsur2]);
            }, '=', 2)->get();

            foreach ($hasil as $s) {
                if ($s->foto) $fotos[] = $s->foto;
            }
        }

        return view('reaksi.index', compact('unsurs','hasil','fotos'));
    }
}
