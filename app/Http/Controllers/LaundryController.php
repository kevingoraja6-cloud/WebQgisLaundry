<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LaundryController extends Controller
{
public function index()
{
    $laundries = \Illuminate\Support\Facades\DB::table('laundries')
        ->select(
            'id',
            'nama_laundry',
            'alamat',
            'jenis_laundry',
            'jam_buka',
            'jam_tutup',
            'harga_per_kg',
            'status',
            \Illuminate\Support\Facades\DB::raw('ST_Y(geom::geometry) as latitude'),
            \Illuminate\Support\Facades\DB::raw('ST_X(geom::geometry) as longitude')
        )
        ->orderBy('nama_laundry')
        ->get();

    return view('welcome', compact('laundries'));
}
}