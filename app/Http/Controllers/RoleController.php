<?php

namespace App\Http\Controllers;

use App\Http\Global_function;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('menu_role'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $roles = Role::all();
        $permission = Permission::all()->pluck('name','id')->prepend('Pilih Permission','');
        $permissionupdate = Permission::all()->pluck('name','id')->prepend('Pilih Permission','');
        return view('roles.index',compact('roles','permission','permissionupdate'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        #$permission = Permission::get();

        #return view('roles.create',compact('permission'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        abort_if(Gate::denies('menu_role'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->validate($request, [

            'name' => 'required|unique:roles,name',

            'permission' => 'required',

        ]);
        

        $role = Role::create(['name' => $request->input('name')]);

        $role->syncPermissions($request->input('permission',[]));

        return back()->with('success','Role created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        abort_if(Gate::denies('menu_role'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $rolePermissions = Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")->where("role_has_permissions.role_id",$id)->get();

        return response()->json($rolePermissions);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        abort_if(Gate::denies('menu_role'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $role = Role::find($id);

        return response()->json($role);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        abort_if(Gate::denies('menu_role'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->validate($request, [

            'name' => 'required',

        ]);

        $data = Role::where('id', $request->id)->update(['name' => $request->name]);
        $status = 'Role';
        $msg = 'Update';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function updaterole(Request $request)
    {
        abort_if(Gate::denies('menu_role'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $role = Role::find($request->id_roleupdate);
        $role->syncPermissions($request->input('permission',[]));
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('menu_role'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        $data = Role::find($id)->delete();

        $status = 'Role';
        $msg = 'Hapus';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);

        #return redirect()->route('roles.index')->with('success','Role deleted successfully');
    }
}
