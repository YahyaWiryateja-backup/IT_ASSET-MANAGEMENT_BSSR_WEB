<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Storage;
use App\Models\StorageHistory;
use DB;
class StorageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('Storage.storage');
    }

    public function index2()
    {
        
        $allData = DB::select("
            SELECT a.id as id, departemen, kapasitas, used, (kapasitas - used) as available, tanggal
            FROM storage a
            ORDER BY tanggal ASC
        ");
        
        return view('Storage.storagechart', ['data' => $allData]);
    }

    public function countCapacity()
    {
        $totalCapacity = (int) DB::table('last_storage_data_per_department')->sum('kapasitas');
        return response()->json(['total_capacity' => $totalCapacity]);
    }


    // public function dataTable(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $data = Storage::all();
    //         $userRole = auth()->user()->role;

    //         return DataTables::of($data)
    //             ->addIndexColumn()
    //             ->addColumn('departemen', function ($row) {
    //                 return $row->departemen;
    //             })
    //             ->addColumn('kapasitas', function ($row) {
    //                 return $row->kapasitas . ' GB';
    //             })
    //             ->addColumn('used', function ($row) {
    //                 return $row->used . ' GB';
    //             })
    //             ->addColumn('tanggal', function ($row) {
    //                 return \Carbon\Carbon::parse($row->tanggal)->format('M Y');
    //             })
    //             ->addColumn('action', function($row){  
    //                 $btn = '<button class="view btn btn-sm btn-primary" onclick="view('.$row->id.')"> <i class="fas fa-eye"></i></button> 
    //                         <button class="add btn btn-sm btn-success" onclick="add('.$row->id.', \''.$row->departemen.'\', '.$row->kapasitas.')"> <i class="fas fa-plus"></i></button>';
    //                 return $btn;
    //             })
                
    //             ->rawColumns(['action'])
    //             ->toJson();
    //     }
    // }

    public function dataTable(Request $request)
    {
        if ($request->ajax()) {
            $data = Storage::all();
            $userRole = auth()->user()->role; // Ambil role pengguna yang sedang login

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('departemen', function ($row) {
                    return $row->departemen;
                })
                ->addColumn('kapasitas', function ($row) {
                    return $row->kapasitas . ' GB';
                })
                ->addColumn('used', function ($row) {
                    return $row->used . ' GB';
                })
                ->addColumn('tanggal', function ($row) {
                    return \Carbon\Carbon::parse($row->tanggal)->format('M Y');
                })
                ->addColumn('action', function ($row) use ($userRole) {  
                    $btn = '<button class="view btn btn-sm btn-primary" onclick="view('.$row->id.')"> <i class="fas fa-eye"></i></button>';
                    
                    if ($userRole === 'admin' || $userRole === 'staff') {
                        $btn .= ' <button class="add btn btn-sm btn-success" onclick="add('.$row->id.', \''.$row->departemen.'\', '.$row->kapasitas.')" style="margin-left: 2px;"> <i class="fas fa-plus"></i></button>';
                    }
                
                    return $btn;
                })
                ->rawColumns(['action'])
                ->toJson();
        }
    }


    public function store(Request $request)
    {
        DB::table('storage')->insert([
            'departemen' => $request->departemen,
            'kapasitas' => $request->kapasitas,
            'used' => $request->used,
            'tanggal' => $request->tanggal,
        ]);

        return response()->json(['status' => true, 'message' => 'Data Save Success']);
    }

    // public function store2(Request $request)
    // {

    //     DB::table('storage_history')->insert([
    //         'departemen_id' => $request->departemen_id,
    //         'kapasitas' => $request->kapasitas,
    //         'used' => $request->used,
    //         'available' => $request->available,
    //         'tanggal' => $request->tanggal,
    //     ]);

    //     return response()->json(['status' => true, 'message' => 'Data Save Success']);
    // }

    // public function store2(Request $request)
    // {

    //     $existingEntry = DB::table('storage_history')
    //                         ->where('departemen_id', $request->departemen_id)
    //                         ->whereYear('tanggal', date('Y', strtotime($request->tanggal)))
    //                         ->whereMonth('tanggal', date('m', strtotime($request->tanggal)))
    //                         ->first();

    //     if ($existingEntry) {
    //         return response()->json(['status' => false, 'message' => 'Bulan dan tahun sudah ada. Hapus data terlebih dahulu untuk mengiput data baru.']);
    //     }

        
    //     DB::table('storage_history')->insert([
    //         'departemen_id' => $request->departemen_id,
    //         'kapasitas' => $request->kapasitas,
    //         'used' => $request->used,
    //         'available' => $request->available,
    //         'tanggal' => $request->tanggal,
    //     ]);

    //     return response()->json(['status' => true, 'message' => 'Data Save Success']);
    // }

    public function store2(Request $request)
    {
        $existingEntry = DB::table('storage_history')
                            ->where('departemen_id', $request->departemen_id)
                            ->whereYear('tanggal', date('Y', strtotime($request->tanggal)))
                            ->whereMonth('tanggal', date('m', strtotime($request->tanggal)))
                            ->first();

        if ($existingEntry) {
            return response()->json(['status' => false, 'message' => 'Bulan dan tahun sudah ada. Hapus data terlebih dahulu untuk mengiput data baru.']);
        }

       
        DB::table('storage_history')->insert([
            'departemen_id' => $request->departemen_id,
            'kapasitas' => $request->kapasitas,
            'used' => $request->used,
            'available' => $request->available,
            'tanggal' => $request->tanggal,
        ]);

        return response()->json(['status' => true, 'message' => 'Data Save Success']);
    }




    public function deleteStorageHistory($id)
    {
        try {
            DB::table('storage_history')->where('id', $id)->delete();

            return response()->json(['message' => 'Record deleted successfully!']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error deleting record: ' . $e->getMessage()], 500);
        }
    }



    // public function dataTable2(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $data=DB::select("SELECT a.id as id, departemen,b.kapasitas as kapasitas,b.used as used,available,b.tanggal as tanggal
    //          FROM storage a inner join storage_history b on a.id=b.departemen_id where a.id = '".$request->id."'");
    //         return DataTables::of($data)
    //             ->addIndexColumn()
    //             ->addColumn('departemen', function ($row) {
    //                 return $row->departemen;
    //             })
    //             ->addColumn('kapasitas', function ($row) {
    //                 return $row->kapasitas . ' GB';
    //             })
    //             ->addColumn('used', function ($row) {
    //                 return $row->used . ' GB';
    //             })
    //             ->addColumn('available', function ($row) {
    //                 return $row->available . ' GB';
    //             })
    //             ->addColumn('tanggal', function ($row) {
    //                 return \Carbon\Carbon::parse($row->tanggal)->format('M Y');
    //             })
    //             ->addColumn('action', function($row){  
    //                 $btn = '<button class="add btn btn-sm btn-danger" onclick="deleteStorage('.$row->id.')"> <i class="fas fa-trash"></i></button>';
    //                 return $btn;
    //             })
    //             ->toJson();
    //     }
    // }

    // public function dataTable2(Request $request)
    // {
    //     if ($request->ajax()) {
            
    //         $initialData = DB::table('storage')
    //             ->select('id', 'departemen', 'kapasitas', 'used', 'available', 'tanggal')
    //             ->where('id', $request->id)
    //             ->orderBy('tanggal', 'ASC')
    //             ->get();

            
    //         $historyData = DB::table('storage_history')
    //             ->select('storage_history.id', 'storage.departemen', 'storage_history.kapasitas', 'storage_history.used', 'storage_history.available', 'storage_history.tanggal')
    //             ->join('storage', 'storage.id', '=', 'storage_history.departemen_id')
    //             ->where('storage.id', $request->id)
    //             ->orderBy('storage_history.tanggal', 'ASC')
    //             ->get();

           
    //         $data = $initialData->merge($historyData)->sortBy('tanggal');

            
    //         $previousUsed = null;

    //         foreach ($data as $index => $row) {
    //             if ($index == 0) {
                    
    //                 $previousUsed = $row->used;
    //                 $row->persen = 0;
    //                 $row->move = '+0,0%';
    //             } else {
                    
    //                 $row->persen = ($row->used / $row->kapasitas) * 100;

                  
    //                 if ($previousUsed != 0) {
    //                     $movePercentage = (($row->used - $previousUsed) / $previousUsed) * 100;
    //                     $row->move = ($movePercentage >= 0 ? '+' : '') . number_format($movePercentage, 1, ',', '.') . '%';
    //                 } else {
    //                     $row->move = '+0,0%'; 
    //                 }

                    
    //                 $previousUsed = $row->used;
    //             }

                
    //             $row->kapasitas = number_format($row->kapasitas, 1, ',', '.') . ' GB';
    //             $row->used = number_format($row->used, 1, ',', '.') . ' GB';
    //             $row->available = number_format($row->available, 1, ',', '.') . ' GB';
    //             $row->persen = number_format($row->persen, 1, ',', '.') . '%';
    //             $row->tanggal = \Carbon\Carbon::parse($row->tanggal)->format('M Y');
    //         }

    //         return DataTables::of($data)
    //             ->addIndexColumn()
    //             ->addColumn('departemen', function ($row) {
    //                 return $row->departemen;
    //             })
    //             ->addColumn('kapasitas', function ($row) {
    //                 return $row->kapasitas;
    //             })
    //             ->addColumn('used', function ($row) {
    //                 return $row->used;
    //             })
    //             ->addColumn('available', function ($row) {
    //                 return $row->available;
    //             })
    //             ->addColumn('persen', function ($row) {
    //                 return $row->persen;
    //             })
    //             ->addColumn('move', function ($row) {
    //                 return $row->move;
    //             })
    //             ->addColumn('tanggal', function ($row) {
    //                 return $row->tanggal;
    //             })
    //             ->addColumn('action', function ($row) {
    //                 return '<button class="hapus btn btn-sm btn-danger" onclick="deleteStorageHistory(' . $row->id . ')"> <i class="fas fa-trash"></i></button>';
    //             })
    //             ->toJson();
    //     }
    // }

    public function dataTable2(Request $request)
    {
        if ($request->ajax()) {
            // Mengambil data awal dari tabel storage
            $initialData = DB::table('storage')
                ->select('id', 'departemen', 'kapasitas', 'used', 'available', 'tanggal')
                ->where('id', $request->id)
                ->orderBy('tanggal', 'ASC')
                ->get();

            // Mengambil data dari tabel storage_history
            $historyData = DB::table('storage_history')
                ->select('storage_history.id', 'storage.departemen', 'storage.kapasitas as original_kapasitas', 'storage_history.kapasitas', 'storage_history.used', 'storage_history.available', 'storage_history.tanggal')
                ->join('storage', 'storage.id', '=', 'storage_history.departemen_id')
                ->where('storage.id', $request->id)
                ->orderBy('storage_history.tanggal', 'ASC')
                ->get();

            
            $data = $initialData->merge($historyData)->sortBy('tanggal');

            
            $previousUsed = null;
            $originalKapasitas = $initialData->first()->kapasitas;

            foreach ($data as $index => $row) {
                if ($index == 0) {
                    // Untuk data awal
                    $previousUsed = $row->used;
                    $row->persen = ($row->used / $originalKapasitas) * 100;
                    $row->move = '+0,0%';
                } else {
                    
                    $row->persen = ($row->used / $originalKapasitas) * 100;

                    
                    if ($previousUsed != 0) {
                        $movePercentage = (($row->used - $previousUsed) / $previousUsed) * 100;
                        $row->move = ($movePercentage >= 0 ? '+' : '') . number_format($movePercentage, 1, ',', '.') . '%';
                    } else {
                        $row->move = '+0,0%';
                    }

                   
                    $previousUsed = $row->used;
                }

                $row->kapasitas = number_format($row->kapasitas, 1, ',', '.') . ' GB';
                $row->used = number_format($row->used, 1, ',', '.') . ' GB';
                $row->available = number_format($row->available, 1, ',', '.') . ' GB';
                $row->persen = number_format($row->persen, 1, ',', '.') . '%';
                $row->tanggal = \Carbon\Carbon::parse($row->tanggal)->format('M Y');
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('departemen', function ($row) {
                    return $row->departemen;
                })
                ->addColumn('kapasitas', function ($row) {
                    return $row->kapasitas;
                })
                ->addColumn('used', function ($row) {
                    return $row->used;
                })
                ->addColumn('available', function ($row) {
                    return $row->available;
                })
                ->addColumn('persen', function ($row) {
                    return $row->persen;
                })
                ->addColumn('move', function ($row) {
                    return $row->move;
                })
                ->addColumn('tanggal', function ($row) {
                    return $row->tanggal;
                })
                ->addColumn('action', function ($row) {
                    return '<button class="hapus btn btn-sm btn-danger" onclick="deleteStorageHistory(' . $row->id . ')"> <i class="fas fa-trash"></i></button>';
                })
                ->toJson();
        }
    }


    // public function dataTable3(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $id = $request->id;

    //         $initialData = DB::select("
    //             SELECT a.id as id, departemen, kapasitas, used, (kapasitas - used) as available, tanggal
    //             FROM storage a
    //             WHERE a.id = ?
    //             ORDER BY tanggal ASC
    //         ", [$id]);

    //         $historyData = DB::select("
    //             SELECT a.id as id, departemen, b.kapasitas as kapasitas, b.used as used, (b.kapasitas - b.used) as available, b.tanggal as tanggal
    //             FROM storage a
    //             INNER JOIN storage_history b ON a.id = b.departemen_id
    //             WHERE a.id = ?
    //             ORDER BY b.tanggal ASC
    //         ", [$id]);

    //         $data = array_merge($initialData, $historyData);
    //         $previousAvailable = null;
    //         $previousUsed = null;
    //         foreach ($data as $index => $row) {
    //             if ($index == 0) {
    //                 $previousAvailable = $row->available;
    //                 $previousUsed = $row->used;
    //                 $data[$index]->persen = 0; 
    //                 $data[$index]->move = 0; 
    //             } else {
    //                 $data[$index]->persen = ($row->used / $previousAvailable) * 100;

    //                 // Calculate move percentage
    //                 if ($previousUsed != 0) {
    //                     $data[$index]->move = (($row->used - $previousUsed) / $previousUsed) * 100;
    //                 } else {
    //                     $data[$index]->move = 0; 
    //                 }

    //                 $previousAvailable = $row->available;
    //                 $previousUsed = $row->used;
    //             }
    //             $row->tanggal = \Carbon\Carbon::parse($row->tanggal)->format('M Y');
    //         }

    //         return response()->json($data);
    //     }
    // }

    public function dataTable4(Request $request)
    {
        if ($request->ajax()) {
            $initialData = DB::table('storage')
                ->select('id', 'departemen', 'kapasitas', 'used', 'available', 'tanggal')
                ->where('id', $request->id)
                ->orderBy('tanggal', 'ASC')
                ->get();

            $historyData = DB::table('storage_history')
                ->select('storage_history.id', 'storage.departemen', 'storage_history.kapasitas', 'storage_history.used', 'storage_history.available', 'storage_history.tanggal')
                ->join('storage', 'storage.id', '=', 'storage_history.departemen_id')
                ->where('storage.id', $request->id)
                ->orderBy('storage_history.tanggal', 'ASC')
                ->get();

            $data = $initialData->merge($historyData)->sortBy('tanggal');
            
            $previousUsed = null;

            foreach ($data as $index => $row) {
                if ($index == 0) {
                    $previousUsed = $row->used;
                    $row->persen = 0;
                    $row->move = 0;
                } else {
                    $row->persen = ($row->used / $row->kapasitas) * 100;

                    if ($previousUsed != 0) {
                        $movePercentage = (($row->used - $previousUsed) / $previousUsed) * 100;
                        $row->move = $movePercentage;
                    } else {
                        $row->move = 0; 
                    }

                    $previousUsed = $row->used;
                }
                $row->tanggal = \Carbon\Carbon::parse($row->tanggal)->format('M Y');
            }

            return response()->json($data);
        }
    }


    public function latestAvailable(Request $request)
    {
        $latestAvailable = DB::table('storage_history')
            ->where('departemen_id', $request->departemen_id)
            ->orderBy('tanggal', 'desc')
            ->value('available');

        if ($latestAvailable === null) {
            $latestAvailable = DB::table('storage')
                ->where('id', $request->departemen_id)
                ->value('available');
        }

        return response()->json(['status' => true, 'available' => $latestAvailable]);
    }

    public function latestAvailable2(Request $request)
    {
        $kapasitas = DB::table('storage')
            ->where('id', $request->departemen_id)
            ->value('kapasitas');

        if ($kapasitas === null) {
            return response()->json(['status' => false, 'message' => 'Kapasitas tidak ditemukan untuk departemen ini.']);
        }

        return response()->json(['status' => true, 'kapasitas' => $kapasitas]);
    }

    public function getStorageChartData()
{
    $data = DB::table('combined_storage_view')
        ->select(DB::raw('departemen, used, DATE_FORMAT(tanggal, "%Y-%m") as month_year'))
        ->get();

    return response()->json($data);
}






    
}


