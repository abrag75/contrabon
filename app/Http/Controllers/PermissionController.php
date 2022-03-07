<?php

namespace App\Http\Controllers;

use App\Http\Global_function;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort_if(Gate::denies('menu_permission'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = Permission::get();
        return view('permission.index', compact('data'));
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
        abort_if(Gate::denies('menu_permission'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->validate($request, [
            'name' => 'required',
        ]);

        $data = Permission::create(['name' => $request->name]);
        $msg = 'Permission';
        $status = 'simpan';
        $message = Global_function::notifikasi($data, $status, $msg);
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
        abort_if(Gate::denies('menu_permission'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = Permission::find($id);
        return response()->json($data);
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
        abort_if(Gate::denies('menu_permission'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = Permission::where('id',$request->id)->update(['name'=>$request->name]);
        $status = 'update';
        $msg = 'Permission';
        $message = Global_function::notifikasi($data,$status,$msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('menu_permission'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        $data = Permission::find($id)->delete();
        $status = 'hapus';
        $msg = 'Permission';
        $message = Global_function::notifikasi($data,$status,$msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }
}
