<?php

namespace App\Http\Controllers;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Isp;
use App\Models\IspPerformance;
use DB;
use Illuminate\Http\Request;

class IspController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('Network.isp');
    }

    public function dataTable(Request $request)
    {
        if ($request->ajax()) {
            $data = Isp::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('isp', function ($row) {
                    return $row->isp;
                })
                ->addColumn('action', function($row){  
                    $btn = '<button class="view btn btn-sm btn-primary" onclick="view('.$row->id.')"> <i class="fas fa-eye"></i></button> 
                            <button class="add btn btn-sm btn-success" onclick="addisp('.$row->id.')"> <i class="fas fa-plus"></i></button>';
                            // <button class="delete btn btn-sm btn-danger" onclick="deleteIsp(' . $row->id . ')"> <i class="fas fa-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->toJson();
        }
    }

    public function dataTable2(Request $request)
    {
        if ($request->ajax()) {
            $isp_id = $request->id;
            $data = IspPerformance::select('isp_performance.*', 'isp.isp')
                ->join('isp', 'isp.id', '=', 'isp_performance.isp_id')
                ->where('isp_performance.isp_id', $isp_id)
                ->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('isp', function ($row) {
                    return $row->isp;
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
                    $btn = '<button class="edit btn btn-sm btn-primary" onclick="editIspPerformance('.$row->id.')"> <i class="fas fa-edit"></i></button> 
                            <button class="delete btn btn-sm btn-danger" onclick="deleteIsp('.$row->id.')"> <i class="fas fa-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->toJson();
        }
    }


    public function store2(Request $request)
    {
        DB::table('isp_performance')->insert([
            'isp_id' => $request->isp_id,
            'start_date' => $request->datetime,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return response()->json(['status' => true, 'message' => 'Data Save Success']);
    }


    public function getData()
    {
        
        $durasiData = DB::table('Durasi_Disconnect_Connect')->get()->groupBy('isp_name');

       
        $allIsp = DB::table('isp')->pluck('isp', 'id');

       
        $data = [];
        foreach ($allIsp as $id => $name) {
            $data[$name] = isset($durasiData[$name]) ? $durasiData[$name] : collect([]);
        }

        return response()->json($data);
    }
    
    public function getIsp($id)
    {
        $isp = Isp::find($id);
        return response()->json($isp);
    }


    public function delete(Request $request)
    {
   
        IspPerformance::find($request->iddelete)->delete();
      
        return response()->json([
            'success' => 'Record deleted successfully!'
        ]);
    }

    public function show(Request $request)
    {
        $ispPerformance = IspPerformance::find($request->id);
        return response()->json($ispPerformance);
    }

    public function update(Request $request)
    {
        $ispPerformance = IspPerformance::find($request->id);
    
        if ($ispPerformance) {
            $ispPerformance->start_date = $request->input('start_date');
            $ispPerformance->status = $request->input('status');
            $ispPerformance->keterangan = $request->input('keterangan');
            $ispPerformance->save();
            
            return response()->json(['success' => 'ISP performance updated successfully']);
        } else {
            return response()->json(['error' => 'ISP performance not found'], 404);
        }
    }
        





}
