<?php

namespace App\Http\Controllers;
use DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\Cctv;
use App\Models\CctvPerformance;
class CctvController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('Network.cctv');
    }

    public function store(Request $request)
    {
        DB::table('cctv')->insert([
            'cctv' => $request->cctv,
            'lokasi'=> $request->lokasi,
        ]);

        return response()->json(['status' => true, 'message' => 'Data Save Success']);
    }

    public function store2(Request $request)
    {
        DB::table('cctv_performance')->insert([
            'cctv_id' => $request->cctv_id,
            'start_date' => $request->datetime,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return response()->json(['status' => true, 'message' => 'Data Save Success']);
    }

    public function dataTable(Request $request)
    {
        if ($request->ajax()) {
            $data = Cctv::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('cctv', function ($row) {
                    return $row->cctv;
                })
                ->addColumn('lokasi', function ($row) {
                    return $row->lokasi;
                })
                ->addColumn('action', function($row){  
                    $btn = '<button class="view btn btn-sm btn-primary" onclick="view('.$row->id.')"> <i class="fas fa-eye"></i></button> 
                            <button class="add btn btn-sm btn-success" onclick="addcctv('.$row->id.')"> <i class="fas fa-plus"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->toJson();
        }
    }

    public function dataTable2(Request $request)
    {
        if ($request->ajax()) {
            $cctv_id = $request->id;
            $data = CctvPerformance::select('cctv_performance.*', 'cctv.cctv')
                ->join('cctv', 'cctv.id', '=', 'cctv_performance.cctv_id')
                ->where('cctv_performance.cctv_id', $cctv_id)
                ->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('cctv', function ($row) {
                    return $row->cctv;
                })
                ->addColumn('start_date', function ($row) {
                    return $row->start_date;
                })
                ->addColumn('status', function ($row) {
                    return $row->status?? '-';
                })
                ->addColumn('keterangan', function ($row) {
                    return $row->keterangan ?? '-';
                })
                ->addColumn('action', function($row) {
                    $btn = '<button class="edit btn btn-sm btn-primary" onclick="editCctvPerformance('.$row->id.')"> <i class="fas fa-edit"></i></button> 
                            <button class="delete btn btn-sm btn-danger" onclick="deleteCctv('.$row->id.')"> <i class="fas fa-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->toJson();
        }
    }

    public function getData()
    {
        $durasiData = DB::table('durasi_down_up_cctv')->get()->groupBy('cctv_name');

        $allCctv = DB::table('cctv')->pluck('cctv', 'id');

        $data = [];
        foreach ($allCctv as $id => $name) {
            $data[$name] = isset($durasiData[$name]) ? $durasiData[$name] : collect([]);
        }

        return response()->json($data);
    }

    public function getCctv($id)
    {
        $cctv = Cctv::find($id);
        return response()->json($cctv);
    }

    public function delete(Request $request)
    {
   
        CctvPerformance::find($request->iddelete)->delete();
      
        return response()->json([
            'success' => 'Record deleted successfully!'
        ]);
    }

    public function show(Request $request)
    {
        $CctvPerformance = CctvPerformance::find($request->id);
        return response()->json($CctvPerformance);
    }

    public function update(Request $request)
    {
        $CctvPerformance = CctvPerformance::find($request->id);
    
        if ($CctvPerformance) {
            $CctvPerformance->start_date = $request->input('start_date');
            $CctvPerformance->status = $request->input('status');
            $CctvPerformance->keterangan = $request->input('keterangan');
            $CctvPerformance->save();
            
            return response()->json(['success' => 'CCTV performance updated successfully']);
        } else {
            return response()->json(['error' => 'CCTV performance not found'], 404);
        }
    }

    

}
