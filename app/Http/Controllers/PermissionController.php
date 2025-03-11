<?php

namespace App\Http\Controllers;

use App\Helper\ContrabonHelper;
use Illuminate\Http\Request;
use App\Http\Global_function;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('menu_permission'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = Permission::get();
        
        if ($request->ajax()) {

            $permission = Permission::orderby('id', 'Desc');

            $table = DataTables::of($permission);

            $table->addColumn('permission', function($row){
                return $row->name;
            });

            $table->addColumn('action', function($row){
                $btn = '<div class="btn-group">';
                $btn .='<button type="button" class="btn btn-sm btn-success btn-edit mr-1" data-url="'.route('permissions.update', $row->id).'">Update</button>';
                $btn .='<button type="button" class="btn btn-sm btn-danger btn-delete mr-1" data-url="'.route('permissions.destroy', $row->id).'">Hapus</button>';
                $btn .= '</div>';
                return $btn;
            });

            $table->rawColumns(['action']);

            return $table->make(true);
        }

        return view('permission.index');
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

        $validate = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()], 422);
        }

        $data = Permission::where('name',$request->name)->first();
        
        if ($data) {
            return response()->json(['errors' => ['name' => ['Permission sudah ada']]], 422);
        }

        try {
            Permission::create(['name' => $request->name]);
            $message = 'Permission berhasil disimpan';
            $response = true;
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Permission gagal disimpan';
            $response = false;
            $status = 500;
        }
        return response()->json(['message' => $message, 'response' => $response], $status);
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
        //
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
        abort_if(Gate::denies('menu_permission'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validate = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()], 422);
        }

        $data = Permission::find($id);
        
        if (is_null($data)) {
            return response()->json(['errors' => ['name' => ['Permission tidak ditemukan']]], 422);
        }

        try {
            Permission::where('id',$id)->update(['name'=>$request->name]);
            $message = 'Permission berhasil diupdate';
            $response = true;
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Permission gagal diupdate';
            $response = false;
            $status = 500;
        }

        return response()->json(['message' => $message, 'response' => $response], $status);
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
        
        $validate = Validator::make(['id' => $id], [
            'id' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()], 422);
        }

        try {
            Permission::find($id)->delete();
            $message = 'Permission berhasil dihapus';
            $response = true;
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Permission gagal dihapus';
            $response = false;
            $status = 500;
        }
        return response()->json(['message' => $message, 'response' => $response], $status);
    }
}
