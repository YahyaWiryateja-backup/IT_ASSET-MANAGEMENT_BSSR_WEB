<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AssetsImport;

use DB;

class AssetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('Asset.asset');
    }

    public function showimport()
    {
        return view('import.importasset');
    }

    public function dataTable(Request $request)
    {
        if ($request->ajax()) {
            $data = Asset::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('no_asset', function ($row) {
                    return $row->no_asset;
                })
                ->addColumn('kode_sn', function ($row) {
                    return $row->kode_sn;
                })
                ->addColumn('nama_barang', function ($row) {
                    return $row->nama_barang;
                })
                ->addColumn('jenis', function ($row) {
                    return $row->jenis;
                })
                ->addColumn('status', function ($row) {
                    return $row->status;
                })
                ->addColumn('user', function ($row) {
                    return $row->user;
                })
                ->addColumn('opu', function ($row) {
                    return $row->opu;
                })
                ->addColumn('lokasi', function ($row) {
                    return $row->lokasi;
                })
                ->addColumn('departemen', function ($row) {
                    return $row->departemen;
                })
                ->addColumn('keterangan', function ($row) {
                    return $row->keterangan;
                })
                ->addColumn('tanggal', function ($row) {
                    return $row->tanggal;
                })
                ->addColumn('action', function($row){  
                    $btn = '<button class="edit btn btn-sm btn-primary" onclick="edit('.$row->id.')"> <i class="fas fa-edit"></i></button>
                            <button class="hapus btn btn-sm btn-danger" onclick="edit2('.$row->id.')"> <i class="fas fa-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->toJson();
        }
    }

    public function store(Request $request)
    {
        DB::table('asset')->insert([
            'no_asset' => $request->no_asset,
            'kode_sn' => $request->kode_sn,
            'nama_barang' => $request->nama_barang,
            'jenis' => $request->jenis,
            'status' => $request->status,
            'user' => $request->user,
            'opu' => $request->opu,
            'lokasi' => $request->lokasi,
            'departemen' => $request->departemen,
            'keterangan' => $request->keterangan,
            'tanggal' => $request->tanggal,
            'created_by_user_id' => $request->user()->id,
        ]);

        return response()->json(['status' => true, 'message' => 'Data Save Success']);
    }

    public function edit(Request $request)
    {
        Asset::where('id', $request->edit_id)->update([
            'no_asset' => $request->edit_no_asset,
            'kode_sn' => $request->edit_kode_sn,
            'nama_barang' => $request->edit_nama_barang,
            'jenis' => $request->edit_jenis,
            'status' => $request->edit_status,
            'user' => $request->edit_user,
            'opu' => $request->edit_opu,
            'lokasi' => $request->edit_lokasi,
            'departemen' => $request->edit_departemen,
            'keterangan' => $request->edit_keterangan,
            'tanggal' => $request->edit_tanggal,
        ]);

        return response()->json(['status' => true, 'message' => 'Data Edit Success']);
    }

    public function get(Request $request)
    {
        $where = array('id' => $request->id);
        $hasil = DB::table('asset')
            ->select('*')
            ->where($where)
            ->get();
        return response()->json($hasil);
    }

    public function destroy(Request $request)
    {
   
        Asset::find($request->iddelete)->delete();
      
        return response()->json([
            'success' => 'Record deleted successfully!'
        ]);
    }

    public function count()
    {
        $totalAssets = Asset::count();
        return response()->json(['total_assets' => $totalAssets]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new AssetsImport, $request->file('file')->store('temp'));

           
            return redirect()->route('asset.index')->with('success', 'File successfully imported!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();

            $errors = [];
            foreach ($failures as $failure) {
                $row = $failure->row();
                $errors[] = "Row {$row}: " . implode(", ", $failure->errors());
            }

            
            return redirect()->back()->withInput()->withErrors(['error' => 'Error importing file: ' . implode("; ", $errors)]);
        } catch (\Exception $e) {
           
            return redirect()->back()->withInput()->withErrors(['error' => 'Error importing file: ' . $e->getMessage()]);
        }
    }

    public function search()
    {
        $hasil = DB::table('karyawan')
            ->select('*')
            ->get();      
        return Response()->json($hasil);
    }

    public function generateUniqueNumber(Request $request)
    {
        
        $lastAsset = Asset::orderBy('id', 'desc')->first();

        if ($lastAsset) {
            $lastNumber = intval(substr($lastAsset->no_asset, -4)); 
        } else {
            $lastNumber = 0;
        }

        $uniqueNumber = $lastNumber + 1;

        if ($uniqueNumber > 9999) {
            $uniqueNumber = 1; 
        }
        return response()->json(['unique_number' => $uniqueNumber]);
    }


    

}
