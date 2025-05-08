<?php

namespace App\Http\Controllers;

use Hash;
use App\User;
use App\Divisi;
use Illuminate\Http\Request;
use App\Http\Global_function;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('menu_user'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            
            $user = User::UserDivisi();
            
            $table = DataTables::of($user);

            $table->editColumn('divisi', function($row){
                return $row->divisi;
            })->filterColumn('divisi', function($query, $keyword){
                $query->whereRaw('LOWER(divisi) like ?', ["%$keyword%"]);
            });

            $table->editColumn('flag_pimpinan', function($row){
                $flag = '';
                if ($row->flag_pimpinan == 1) {
                    $flag = '<span class="badge badge-success">Pimpinan</span>';
                }
                return $flag;
            })->filterColumn('flag_pimpinan', function($query, $keyword){
                $query->whereRaw('LOWER(flag_pimpinan) like ?', ["%$keyword%"]);
            });

            $table->addColumn('action', function($row){
                $btn = '<div class="btn-group">';
                $btn .='<button type="button" class="btn btn-sm btn-success btn-edit mr-1" data-update="'.route('user.update', $row->id).'" data-edit="'.route('user.edit', $row->id).'">Update</button>';
                $btn .='<button type="button" class="btn btn-sm btn-danger btn-delete mr-1" data-url="'.route('user.destroy', $row->id).'">Hapus</button>';
                $btn .= '</div>';
                return $btn;
            });

            $table->rawColumns(['flag_pimpinan','action']);

            return $table->make(true);
            
        }

        #$data = User::with('divisi')->get();
        $data['divisi'] = Divisi::all();
        #$divisiupdate = $divisi;
        $data['role'] = Role::all();
        #$updaterole = $role;

        return view('user.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        abort_if(Gate::denies('menu_user'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->validate($request, [
            'nik' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required',
            'id_divisi' => 'required',
        ]);
        $ceknik = User::where('nik',$request->nik)->first();
        if ($ceknik != null) {
            return back()->with('failed','Nik sudah ada, mohon gunakan nik lain');
        }
        $cekemail = User::where('email',$request->email)->first();
        if ($cekemail != null) {
            return back()->with('failed','email sudah ada, mohon gunakan email lain');
        }
        $flag_pimpinan = isset($request->flag_pimpinan) ? '1' : null;
        $request->request->add(['flag_pimpinan' => $flag_pimpinan]);
        $request->request->add(['password' => hash::make($request->password)]);
        \DB::beginTransaction();
        try {
            $data = User::create($request->all());
            $data->assignRole($request->input('role'));
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }
        $msg = 'Simpan';
        $status = 'User';
        $message = Global_function::notifikasi($data, $msg, $status);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        abort_if(Gate::denies('menu_user'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = \DB::Table("users")->leftjoin("model_has_roles","model_has_roles.model_id","=","users.id")->where('users.id', $id)->first();
        // $data = User::find($id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        abort_if(Gate::denies('menu_user'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->validate($request, [
            'nik' => 'required',
            'name' => 'required',
            'role' => 'required',
            'email' => 'required|email',
            'id_divisi' => 'required',
        ]);

        $update = [
            'nik' => $request->nik,
            'name' => $request->name,
            'email' => $request->email,
            'id_divisi' => $request->id_divisi,
            'flag_pimpinan' => isset($request->flag_pimpinan) ? '1' : null,
        ];
        if ($request->password != null) {
            $password = hash::make($request->password);
            $pos = count($update);
            $val = array('password' => $password);
            $update = array_merge(array_slice($update, 0, $pos), $val, array_slice($update, $pos));
        };
        $data = User::find($id);
        \DB::beginTransaction();
        try {
            $data->update($update);
            \DB::table('model_has_roles')->where('model_id',$id)->delete();
            $data->assignRole($request->input('role'));
            \DB::commit();
            $statuses = 200; 
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
            $statuses = 500; 
        }
        $msg = 'Update';
        $status = 'User';
        $message = Global_function::notifikasi($data, $msg, $status);
        #$notif = $message['notif'];
        $pesan = $message['pesan'];
        $messages = $pesan;
        return response()->json(['message' => [$messages]], $statuses);
        #return back()->with($notif,$pesan);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('menu_user'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        $data = User::find($id)->delete();
        $status = 'hapus';
        $msg = 'User';
        $message = Global_function::notifikasi($data,$status,$msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function profile()
    {
        $data = User::with('divisi')->where('id',\Auth::User()->id)->first();
        $divisi = Divisi::all();
        return view('user.profile', compact('data','divisi'));
    }

    public function editprofile()
    {
        $data = \DB::Table("users")->leftjoin("model_has_roles","model_has_roles.model_id","=","users.id")->where('users.id', \Auth::User()->id)->first();
        return response()->json($data);
    }

    public function updateprofile(Request $request)
    {
        $update = [
            'name' => $request->name,
            'email' => $request->email,
        ];
        if ($request->password != null) {
            $password = hash::make($request->password);
            $pos = count($update);
            $val = array('password' => $password);
            $update = array_merge(array_slice($update, 0, $pos), $val, array_slice($update, $pos));
        };
        $data = User::find($request->id_update);
        \DB::beginTransaction();
        try {
            $data->update($update);
            \DB::commit(); 
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }
        $msg = 'Update';
        $status = 'User';
        $message = Global_function::notifikasi($data, $msg, $status);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function updatepassword(Request $request)
    {
        $this->validate($request, [
            'password' => 'required',
            'password_confirmation' => 'required|same:password',
        ]);
        $data = User::find(Auth::User()->id);
        \DB::beginTransaction();
        try {
            $data->update(['password' => hash::make($request->password), 'ischangepwd' => 0]);
            \DB::commit(); 
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }
        $msg = 'Update';
        $status = 'User';
        $message = Global_function::notifikasi($data, $msg, $status);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

}
