<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use DB;
class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('Admin.usermanagement');
    }

    public function dataTable(Request $request)
    {
        if ($request->ajax()) {
            $data = User::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('name', function ($row) {
                    return $row->name;
                })
                ->addColumn('email', function ($row) {
                    return $row->email;
                })
                ->addColumn('role', function ($row) {  
                    return $row->role;
                })
                ->addColumn('action', function($row){  
                    $btn = '<button class="edit btn btn-sm btn-primary" onclick="edituser('.$row->id.')"> <i class="fas fa-edit"></i></button>
                            <button class="hapus btn btn-sm btn-danger" onclick="deleteuser('.$row->id.')"> <i class="fas fa-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->toJson();
        }
    }

    public function store(Request $request)
    {
        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json(['success' => 'User added successfully']);
    }

    public function deleteUsers($id)
    {
        try {
            DB::table('users')->where('id', $id)->delete();

            return response()->json(['message' => 'Record deleted successfully!']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error deleting record: ' . $e->getMessage()], 500);
        }
    }

    public function get(Request $request)
    {
        $where = array('id' => $request->id);
        $hasil = DB::table('users')
            ->select('*')
            ->where($where)
            ->get();
        return response()->json($hasil);
    }

    public function edit(Request $request)
    {
        $user = User::find($request->input('id'));
        if ($user) {
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->password = bcrypt($request->input('password'));
            $user->role = $request->input('role');
            $user->save();
    
            return response()->json(['status' => true, 'message' => 'Data Edit Success']);
        } else {
            return response()->json(['status' => false, 'message' => 'User not found']);
        }
    }







}
