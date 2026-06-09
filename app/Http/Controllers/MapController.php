<?php

namespace App\Http\Controllers;

use App\Models\Laundry;
use Illuminate\Support\Facades\DB;

class MapController extends Controller
{
    public function index()
    {
        $laundries = DB::table('laundries')
            ->select(
                'id',
                'nama_laundry',
                'alamat',
                DB::raw('ST_Y(geom::geometry) as latitude'),
                DB::raw('ST_X(geom::geometry) as longitude')
            )
            ->get();

        return view('map', compact('laundries'));
    }
}