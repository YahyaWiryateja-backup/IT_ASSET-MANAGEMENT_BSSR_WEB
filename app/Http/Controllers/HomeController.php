<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    // public function index()
    // {
    //     $storageData = DB::table('last_storage_data_per_department')->get();
    //     return view('monitoring', ['storageData' => $storageData]);
    // }

    public function index()
    {
        $deviceCounts = DB::table('cctv')
        ->select('lokasi', DB::raw('COUNT(*) as count'))
        ->groupBy('lokasi')
        ->union(
            DB::table('local')
                ->select('lokasi', DB::raw('COUNT(*) as count'))
                ->groupBy('lokasi')
        )
        ->get()
        ->groupBy('lokasi')
        ->map(function($item) {
            return $item->sum('count');
        })
        ->map(function($count, $lokasi) {
            return ['lokasi' => $lokasi, 'count' => $count];
        })
        ->values()
        ->toArray();


        $storageData = DB::table('last_storage_data_per_department')->get();
        return view('monitoring', compact('storageData', 'deviceCounts'));
    }
    

    
}
