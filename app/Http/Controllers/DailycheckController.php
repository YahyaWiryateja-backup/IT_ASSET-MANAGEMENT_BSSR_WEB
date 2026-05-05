<?php

namespace App\Http\Controllers;
use App\Models\DailycheckLog;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DailyCheck;
use App\Models\Maintenance;
use App\Models\MaintenanceLog;
use PDF;



class DailycheckController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('Daily.dailycheck');
    }

    
    public function index2()
    {
        return view('Daily.maintenance');
    }

    public function index3()
    {
        return view('Daily.checklog');
    }

    public function index4()
    {
        return view('Daily.checkhistory');
    }

    public function getCombinedCount()
    {
        $dailycheckCount = DailycheckLog::count();
        $maintenanceCount = MaintenanceLog::count();

        $combinedCount = $dailycheckCount + $maintenanceCount;

        return response()->json([
            'combinedCount' => $combinedCount,
        ]);
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'server' => 'required|string|max:255',
            'kebersihan' => 'required|string|in:yes,no',
            'update_network_layout' => 'required|string|in:yes,no',
            'update_wiring_diagram' => 'required|string|in:yes,no',
            'update_rack_server_layout' => 'required|string|in:yes,no',
            'update_peripheral_layout' => 'required|string|in:yes,no',
            'keterangan' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        try {
        
            $id = DB::table('dailycheck')->insertGetId($validatedData);

            $latestEntry = DB::table('dailycheck')->where('id', $id)->first();
           
            $data = [
                'server' => $latestEntry->server,
                'date' => $latestEntry->tanggal,
                'checklist' => [
                    ['no' => 1, 'kategori' => 'Kebersihan', 'status' => $latestEntry->kebersihan],
                    ['no' => 2, 'kategori' => 'Update Network Layout', 'status' => $latestEntry->update_network_layout],
                    ['no' => 3, 'kategori' => 'Update Wiring Diagram', 'status' => $latestEntry->update_wiring_diagram],
                    ['no' => 4, 'kategori' => 'Update Rack Server Layout', 'status' => $latestEntry->update_rack_server_layout],
                    ['no' => 5, 'kategori' => 'Update Peripheral Layout', 'status' => $latestEntry->update_peripheral_layout],
                ],
                'keterangan' => $latestEntry->keterangan,
            ];
    
            $pdf = PDF::loadView('pdf', $data);

            
            return $pdf->stream('daily_check.pdf');
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Data Save Failed', 'error' => $e->getMessage()]);
        }
    }

    public function store4(Request $request)
    {
        $validatedData = $request->validate([
            'server' => 'required|string|max:255',
            'kebersihan' => 'required|string|in:yes,no',
            'update_network_layout' => 'required|string|in:yes,no',
            'update_wiring_diagram' => 'required|string|in:yes,no',
            'update_rack_server_layout' => 'required|string|in:yes,no',
            'update_peripheral_layout' => 'required|string|in:yes,no',
            'keterangan' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        try {
        
            $id = DB::table('dailylog')->insertGetId($validatedData);

            $latestEntry = DB::table('dailylog')->where('id', $id)->first();
           
            $data = [
                'server' => $latestEntry->server,
                'date' => $latestEntry->tanggal,
                'checklist' => [
                    ['no' => 1, 'kategori' => 'Kebersihan', 'status' => $latestEntry->kebersihan],
                    ['no' => 2, 'kategori' => 'Update Network Layout', 'status' => $latestEntry->update_network_layout],
                    ['no' => 3, 'kategori' => 'Update Wiring Diagram', 'status' => $latestEntry->update_wiring_diagram],
                    ['no' => 4, 'kategori' => 'Update Rack Server Layout', 'status' => $latestEntry->update_rack_server_layout],
                    ['no' => 5, 'kategori' => 'Update Peripheral Layout', 'status' => $latestEntry->update_peripheral_layout],
                ],
                'keterangan' => $latestEntry->keterangan,
            ];
    
            $pdf = PDF::loadView('pdf', $data);

            
            return $pdf->stream('daily_check.pdf');
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Data Save Failed', 'error' => $e->getMessage()]);
        }
    }


    public function store2(Request $request)
    {
        $validatedData = $request->validate([
            'tanggal' => 'required|date',
            'user' => 'required|string|max:255',
            'departemen' => 'required|string|max:255',
            'computer_name' => 'required|string|max:255',
            'ip_address' => 'nullable|string|max:255',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'merk' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'sn' => 'nullable|string|max:255',
            'sn_status' => 'nullable|string|in:baik,rusak',
            'processor' => 'nullable|string|in:intel,amd',
            'processor_ghz' => 'nullable|string|max:255',
            'processor_status' => 'nullable|string|in:baik,rusak',
            'memory_size' => 'nullable|string|max:255',
            'memory_status' => 'nullable|string|in:baik,rusak',
            'harddisk_size' => 'nullable|string|max:255',
            'harddisk_status' => 'nullable|string|in:baik,rusak',
            'keyboard_merk' => 'nullable|string|max:255',
            'keyboard_sn' => 'nullable|string|max:255',
            'keyboard_status' => 'nullable|string|in:baik,rusak',
            'mouse_merk' => 'nullable|string|max:255',
            'mouse_sn' => 'nullable|string|max:255',
            'mouse_status' => 'nullable|string|in:baik,rusak',
            'monitor_merk' => 'nullable|string|max:255',
            'monitor_model' => 'nullable|string|max:255',
            'monitor_sn' => 'nullable|string|max:255',
            'monitor_status' => 'nullable|string|in:baik,rusak',
            'monitor_size_custom' => 'nullable|string|max:255',
            'product_key' => 'nullable|string|max:255',
            'coa_label' => 'nullable|string|max:255',
            'internet_access' => 'nullable|string|in:yes,no',
            'boot' => 'nullable|string|in:yes,no',
            'bootdisable' => 'nullable|string|in:yes,no',
            'diskclean' => 'nullable|string|in:yes,no',
            'antivirus' => 'nullable|string|in:yes,no',
            'drive' => 'nullable|string|in:yes,no',
            'sticker' => 'nullable|string|in:yes,no',
            'keterangan' => 'required|string',
        ]);

        try {
            $id = DB::table('maintenance')->insertGetId($validatedData);

            return response()->json(['status' => true, 'message' => 'Data saved successfully!', 'id' => $id]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Data Save Failed', 'error' => $e->getMessage()]);
        }
    }

    public function store3(Request $request)
    {
        $validatedData = $request->validate([
            'tanggal' => 'required|date',
            'user' => 'required|string|max:255',
            'departemen' => 'required|string|max:255',
            'computer_name' => 'required|string|max:255',
            'ip_address' => 'nullable|string|max:255',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'merk' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'sn' => 'nullable|string|max:255',
            'sn_status' => 'nullable|string|in:baik,rusak',
            'processor' => 'nullable|string|in:intel,amd',
            'processor_ghz' => 'nullable|string|max:255',
            'processor_status' => 'nullable|string|in:baik,rusak',
            'memory_size' => 'nullable|string|max:255',
            'memory_status' => 'nullable|string|in:baik,rusak',
            'harddisk_size' => 'nullable|string|max:255',
            'harddisk_status' => 'nullable|string|in:baik,rusak',
            'keyboard_merk' => 'nullable|string|max:255',
            'keyboard_sn' => 'nullable|string|max:255',
            'keyboard_status' => 'nullable|string|in:baik,rusak',
            'mouse_merk' => 'nullable|string|max:255',
            'mouse_sn' => 'nullable|string|max:255',
            'mouse_status' => 'nullable|string|in:baik,rusak',
            'monitor_merk' => 'nullable|string|max:255',
            'monitor_model' => 'nullable|string|max:255',
            'monitor_sn' => 'nullable|string|max:255',
            'monitor_status' => 'nullable|string|in:baik,rusak',
            'monitor_size_custom' => 'nullable|string|max:255',
            'product_key' => 'nullable|string|max:255',
            'coa_label' => 'nullable|string|max:255',
            'internet_access' => 'nullable|string|in:yes,no',
            'boot' => 'nullable|string|in:yes,no',
            'bootdisable' => 'nullable|string|in:yes,no',
            'diskclean' => 'nullable|string|in:yes,no',
            'antivirus' => 'nullable|string|in:yes,no',
            'drive' => 'nullable|string|in:yes,no',
            'sticker' => 'nullable|string|in:yes,no',
            'keterangan' => 'required|string',
        ]);

        try {
            $id = DB::table('maintenancelog')->insertGetId($validatedData);

            return response()->json(['status' => true, 'message' => 'Data saved successfully!', 'id' => $id]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Data Save Failed', 'error' => $e->getMessage()]);
        }
    }



    public function show($id)
    {
        $maintenance = Maintenance::find($id);

        if (!$maintenance) {
            return redirect()->route('maintenance.index')->with('error', 'Maintenance record not found.');
        }

        $pdf = Pdf::loadView('pdfmaintenance', ['data' => $maintenance])
                ->setPaper('a4', 'portrait');  // Use 'a4' instead of 'a3' for one-page fit

        return $pdf->stream('maintenance.pdf');
    }

    public function dataTable(Request $request)
    {
        if ($request->ajax()) {
            $data = DailyCheck::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('server', function ($row) {
                    return $row->server;
                })
                ->addColumn('kebersihan', function ($row) {
                    return $row->kebersihan;
                })
                ->addColumn('update_network_layout', function ($row) {
                    return $row->update_network_layout;
                })
                ->addColumn('update_wiring_diagram', function ($row) {
                    return $row->update_wiring_diagram;
                })
                ->addColumn('update_rack_server_layout', function ($row) {
                    return $row->update_rack_server_layout;
                })
                ->addColumn('update_peripheral_layout', function ($row) {
                    return $row->update_peripheral_layout;
                })
                ->addColumn('keterangan', function ($row) {
                    return $row->keterangan;
                })
                ->addColumn('tanggal', function ($row) {
                    return $row->tanggal;
                })
                ->addColumn('action', function($row){  
                    $btn = '<button class="pdf btn btn-sm btn-info" onclick="makePDF2('.$row->id.')"> <i class="fas fa-file-pdf-o"></i></button>
                            <button class="edit btn btn-sm btn-primary" onclick="edit2('.$row->id.')"> <i class="fas fa-edit"></i></button>
                            <button class="hapus btn btn-sm btn-danger" onclick="deletedailycheck('.$row->id.')"> <i class="fas fa-trash"></i></button>
                            ';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->toJson();
        }
    }

    public function dataTable2(Request $request)
    {
        if ($request->ajax()) {
            $data = Maintenance::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('tanggal', function ($row) {
                    return $row->tanggal;
                })
                ->addColumn('user', function ($row) {
                    return $row->user;
                })
                ->addColumn('departemen', function ($row) {
                    return $row->departemen;
                })
                ->addColumn('computer_name', function ($row) {
                    return $row->computer_name;
                })
                ->addColumn('ip_address', function ($row) {
                    return $row->ip_address;
                })
                ->addColumn('start_time', function ($row) {
                    return $row->start_time;
                })
                ->addColumn('end_time', function ($row) {
                    return $row->end_time;
                })
                ->addColumn('merk', function ($row) {
                    return $row->merk;
                })
                ->addColumn('sn', function ($row) {
                    return $row->sn;
                })
                ->addColumn('sn_status', function ($row) {
                    return $row->sn_status;
                })
                ->addColumn('processor', function ($row) {
                    return $row->processor;
                })
                ->addColumn('processor_ghz', function ($row) {
                    return $row->processor_ghz;
                })
                ->addColumn('processor_status', function ($row) {
                    return $row->processor_status;
                })
                ->addColumn('memory_size', function ($row) {
                    return $row->memory_size;
                })
                ->addColumn('memory_status', function ($row) {
                    return $row->memory_status;
                })
                ->addColumn('harddisk_size', function ($row) {
                    return $row->harddisk_size;
                })
                ->addColumn('harddisk_status', function ($row) {
                    return $row->harddisk_status;
                })
                ->addColumn('keyboard_merk', function ($row) {
                    return $row->keyboard_merk;
                })
                ->addColumn('keyboard_sn', function ($row) {
                    return $row->keyboard_sn;
                })
                ->addColumn('keyboard_status', function ($row) {
                    return $row->keyboard_status;
                })
                ->addColumn('mouse_merk', function ($row) {
                    return $row->mouse_merk;
                })
                ->addColumn('mouse_sn', function ($row) {
                    return $row->mouse_sn;
                })
                ->addColumn('mouse_status', function ($row) {
                    return $row->mouse_status;
                })
                ->addColumn('monitor_merk', function ($row) {
                    return $row->monitor_merk;
                })
                ->addColumn('monitor_model', function ($row) {
                    return $row->monitor_model;
                })
                ->addColumn('monitor_sn', function ($row) {
                    return $row->monitor_sn;
                })
                ->addColumn('monitor_status', function ($row) {
                    return $row->monitor_status;
                })
                ->addColumn('monitor_size_custom', function ($row) {
                    return $row->monitor_size_custom;
                })
                ->addColumn('product_key', function ($row) {
                    return $row->product_key;
                })
                ->addColumn('coa_label', function ($row) {
                    return $row->coa_label;
                })
                ->addColumn('internet_access', function ($row) {
                    return $row->internet_access;
                })
                ->addColumn('boot', function ($row) {
                    return $row->boot;
                })
                ->addColumn('bootdisable', function ($row) {
                    return $row->bootdisable;
                })
                ->addColumn('diskclean', function ($row) {
                    return $row->diskclean;
                })
                ->addColumn('antivirus', function ($row) {
                    return $row->antivirus;
                })
                ->addColumn('drive', function ($row) {
                    return $row->drive;
                })
                ->addColumn('sticker', function ($row) {
                    return $row->sticker;
                })
                ->addColumn('keterangan', function ($row) {
                    return $row->keterangan;
                })
                ->addColumn('action', function($row){  
                    $btn = '<button class="pdf btn btn-sm btn-info" onclick="window.open(\''.route('maintenance.pdf', $row->id).'\', \'_blank\')"> <i class="fas fa-file-pdf-o"></i></button>
                            <button class="edit btn btn-sm btn-primary" onclick="edit('.$row->id.')"> <i class="fas fa-edit"></i></button>
                            <button class="hapus btn btn-sm btn-danger" onclick="deletemaintenance('.$row->id.')"> <i class="fas fa-trash"></i></button>';
                    return $btn;
                })                
                ->rawColumns(['action'])
                ->toJson();
        }
    }

    public function generatePDF($id)
    {
        $data = Maintenance::findOrFail($id);

        $pdf = PDF::loadView('pdfmaintenance2', compact('data'));
        return $pdf->stream('preventive_maintenance_' . $data->id . '.pdf');
    }

    public function generatePDF2($id)
    {
        
        $dailyCheck = Dailycheck::findOrFail($id);

       
        $data = [
            'server' => $dailyCheck->server,
            'date' => $dailyCheck->tanggal,
            'keterangan' => $dailyCheck->keterangan,
            'checklist' => [
                ['no' => 1, 'kategori' => 'Kebersihan', 'status' => $dailyCheck->kebersihan],
                ['no' => 2, 'kategori' => 'Update Network Layout', 'status' => $dailyCheck->update_network_layout],
                ['no' => 3, 'kategori' => 'Update Wiring Diagram', 'status' => $dailyCheck->update_wiring_diagram],
                ['no' => 4, 'kategori' => 'Update Rack Server Layout', 'status' => $dailyCheck->update_rack_server_layout],
                ['no' => 5, 'kategori' => 'Update Peripheral Layout', 'status' => $dailyCheck->update_peripheral_layout],
            ],
        ];

        $pdf = PDF::loadView('pdf2', $data);

      
        return $pdf->stream('Daily_Check_Server_' . $dailyCheck->server . '.pdf');
    }

    

    public function dataTable4(Request $request)
    {
        if ($request->ajax()) {
            $data = DailycheckLog::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('server', function ($row) {
                    return $row->server;
                })
                ->addColumn('kebersihan', function ($row) {
                    return $row->kebersihan;
                })
                ->addColumn('update_network_layout', function ($row) {
                    return $row->update_network_layout;
                })
                ->addColumn('update_wiring_diagram', function ($row) {
                    return $row->update_wiring_diagram;
                })
                ->addColumn('update_rack_server_layout', function ($row) {
                    return $row->update_rack_server_layout;
                })
                ->addColumn('update_peripheral_layout', function ($row) {
                    return $row->update_peripheral_layout;
                })
                ->addColumn('keterangan', function ($row) {
                    return $row->keterangan;
                })
                ->addColumn('tanggal', function ($row) {
                    return $row->tanggal;
                })
                ->addColumn('action', function($row){  
                    $btn = '
                            <button class="checked btn btn-sm btn-success" onclick="checked('.$row->id.')"> <i class="fas fa-check"></i></button>'
                            ;
                    return $btn;
                })
                ->rawColumns(['action'])
                ->toJson();
        }
    }


    public function dataTable3(Request $request)
    {
        if ($request->ajax()) {
            $data = MaintenanceLog::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('tanggal', function ($row) {
                    return $row->tanggal;
                })
                ->addColumn('user', function ($row) {
                    return $row->user;
                })
                ->addColumn('departemen', function ($row) {
                    return $row->departemen;
                })
                ->addColumn('computer_name', function ($row) {
                    return $row->computer_name;
                })
                ->addColumn('ip_address', function ($row) {
                    return $row->ip_address;
                })
                ->addColumn('start_time', function ($row) {
                    return $row->start_time;
                })
                ->addColumn('end_time', function ($row) {
                    return $row->end_time;
                })
                ->addColumn('merk', function ($row) {
                    return $row->merk;
                })
                ->addColumn('sn', function ($row) {
                    return $row->sn;
                })
                ->addColumn('sn_status', function ($row) {
                    return $row->sn_status;
                })
                ->addColumn('processor', function ($row) {
                    return $row->processor;
                })
                ->addColumn('processor_ghz', function ($row) {
                    return $row->processor_ghz;
                })
                ->addColumn('processor_status', function ($row) {
                    return $row->processor_status;
                })
                ->addColumn('memory_size', function ($row) {
                    return $row->memory_size;
                })
                ->addColumn('memory_status', function ($row) {
                    return $row->memory_status;
                })
                ->addColumn('harddisk_size', function ($row) {
                    return $row->harddisk_size;
                })
                ->addColumn('harddisk_status', function ($row) {
                    return $row->harddisk_status;
                })
                ->addColumn('keyboard_merk', function ($row) {
                    return $row->keyboard_merk;
                })
                ->addColumn('keyboard_sn', function ($row) {
                    return $row->keyboard_sn;
                })
                ->addColumn('keyboard_status', function ($row) {
                    return $row->keyboard_status;
                })
                ->addColumn('mouse_merk', function ($row) {
                    return $row->mouse_merk;
                })
                ->addColumn('mouse_sn', function ($row) {
                    return $row->mouse_sn;
                })
                ->addColumn('mouse_status', function ($row) {
                    return $row->mouse_status;
                })
                ->addColumn('monitor_merk', function ($row) {
                    return $row->monitor_merk;
                })
                ->addColumn('monitor_model', function ($row) {
                    return $row->monitor_model;
                })
                ->addColumn('monitor_sn', function ($row) {
                    return $row->monitor_sn;
                })
                ->addColumn('monitor_status', function ($row) {
                    return $row->monitor_status;
                })
                ->addColumn('monitor_size_custom', function ($row) {
                    return $row->monitor_size_custom;
                })
                ->addColumn('product_key', function ($row) {
                    return $row->product_key;
                })
                ->addColumn('coa_label', function ($row) {
                    return $row->coa_label;
                })
                ->addColumn('internet_access', function ($row) {
                    return $row->internet_access;
                })
                ->addColumn('boot', function ($row) {
                    return $row->boot;
                })
                ->addColumn('bootdisable', function ($row) {
                    return $row->bootdisable;
                })
                ->addColumn('diskclean', function ($row) {
                    return $row->diskclean;
                })
                ->addColumn('antivirus', function ($row) {
                    return $row->antivirus;
                })
                ->addColumn('drive', function ($row) {
                    return $row->drive;
                })
                ->addColumn('sticker', function ($row) {
                    return $row->sticker;
                })
                ->addColumn('keterangan', function ($row) {
                    return $row->keterangan;
                })
                ->addColumn('action', function($row){  
                    $btn = '
                            <button class="checked btn btn-sm btn-success" onclick="checked2('.$row->id.')"> <i class="fas fa-check"></i></button>';
                    return $btn;
                })                
                ->rawColumns(['action'])
                ->toJson();
        }
    }

    public function edit($id)
    {
        $maintenance = Maintenance::findOrFail($id);
        return response()->json($maintenance);
    }

    public function update(Request $request, $id)
    {
        $maintenance = Maintenance::findOrFail($id);
        $maintenance->update($request->all());
        return response()->json(['success' => 'Data updated successfully.']);
    }

    public function destroy(Request $request)
    {
   
        Maintenance::find($request->iddelete)->delete();
      
        return response()->json([
            'success' => 'Record deleted successfully!'
        ]);
    }


    public function destroy2(Request $request)
    {
   
        Dailycheck::find($request->iddelete)->delete();
      
        return response()->json([
            'success' => 'Record deleted successfully!'
        ]);
    }

    public function checked(Request $request)
    {
   
        DailycheckLog::find($request->iddelete)->delete();
      
        return response()->json([
            'success' => 'Record deleted successfully!'
        ]);
    }

    public function checked2(Request $request)
    {
   
        MaintenanceLog::find($request->iddelete)->delete();
      
        return response()->json([
            'success' => 'Record deleted successfully!'
        ]);
    }

    public function edit2($id)
    {
        $data = DailyCheck::find($id);
        return response()->json($data);
    }

    public function update2(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:dailycheck,id',
            'server' => 'required|string',
            'kebersihan' => 'required|string',
            'update_network_layout' => 'required|string',
            'update_wiring_diagram' => 'required|string',
            'update_rack_server_layout' => 'required|string',
            'update_peripheral_layout' => 'required|string',
            'keterangan' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $dailyCheck = DailyCheck::find($request->id);
        $dailyCheck->update($validated);

        return response()->json(['success' => true]);
    }









    

    


}

    

