<?php

namespace App\Http\Controllers;
use App\Models\Local;
use App\Models\LocalPerformance;
use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\Facades\DataTables;

class LocalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('Network.local');
    }

    public function store(Request $request)
    {
        DB::table('local')->insert([
            'local' => $request->local,
            'type'=> $request->type,
            'lokasi'=> $request->lokasi,
        ]);

        return response()->json(['status' => true, 'message' => 'Data Save Success']);
    }

    public function store2(Request $request)
    {
        DB::table('local_performance')->insert([
            'local_id' => $request->local_id,
            'start_date' => $request->datetime,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return response()->json(['status' => true, 'message' => 'Data Save Success']);
    }

    public function dataTable(Request $request)
    {
        if ($request->ajax()) {
            $data = Local::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('local', function ($row) {
                    return $row->local;
                })
                ->addColumn('type', function ($row) {
                    return $row->type;
                })
                ->addColumn('lokasi', function ($row) {
                    return $row->lokasi;
                })
                ->addColumn('action', function($row){  
                    $btn = '<button class="view btn btn-sm btn-primary" onclick="view('.$row->id.')"> <i class="fas fa-eye"></i></button> 
                            <button class="add btn btn-sm btn-success" onclick="addlocal('.$row->id.')"> <i class="fas fa-plus"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->toJson();
        }
    }

    public function dataTable2(Request $request)
    {
        if ($request->ajax()) {
            $local_id = $request->id;
            $data = LocalPerformance::select('local_performance.*', 'local.local')
                ->join('local', 'local.id', '=', 'local_performance.local_id')
                ->where('local_performance.local_id', $local_id)
                ->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('local', function ($row) {
                    return $row->local;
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
                    $btn = '<button class="edit btn btn-sm btn-primary" onclick="editLocalPerformance('.$row->id.')"> <i class="fas fa-edit"></i></button> 
                            <button class="delete btn btn-sm btn-danger" onclick="deleteLocal('.$row->id.')"> <i class="fas fa-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->toJson();
        }
    }


    public function getData()
    {
        $durasiData = DB::table('durasi_down_up_local')->get()->groupBy('local_name');

        $allLocal = DB::table('local')->pluck('local', 'id');

        $data = [];
        foreach ($allLocal as $id => $name) {
            $data[$name] = isset($durasiData[$name]) ? $durasiData[$name] : collect([]);
        }

        return response()->json($data);
    }

    public function getLocal($id)
    {
        $local = Local::find($id);
        return response()->json($local);
    }

    public function delete(Request $request)
    {
   
        LocalPerformance::find($request->iddelete)->delete();
      
        return response()->json([
            'success' => 'Record deleted successfully!'
        ]);
    }

    public function show(Request $request)
    {
        $localPerformance = LocalPerformance::find($request->id);
        return response()->json($localPerformance);
    }

    public function update(Request $request)
    {
        $localPerformance = LocalPerformance::find($request->id);
    
        if ($localPerformance) {
            $localPerformance->start_date = $request->input('start_date');
            $localPerformance->status = $request->input('status');
            $localPerformance->keterangan = $request->input('keterangan');
            $localPerformance->save();
            
            return response()->json(['success' => 'Local performance updated successfully']);
        } else {
            return response()->json(['error' => 'Local performance not found'], 404);
        }
    }
}
