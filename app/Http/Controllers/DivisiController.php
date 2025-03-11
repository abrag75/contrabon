<?php

namespace App\Http\Controllers;

use App\Divisi;
use App\Helper\ContrabonHelper;
use Illuminate\Http\Request;
use App\Http\Global_function;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class DivisiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('menu_divisi'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {

            $divisi = Divisi::select('id','divisi')->orderby('id', 'desc');

            $table = DataTables::of($divisi);

            $table->addColumn('action', function($row){
                $button = '<button type="button" class="btn btn-primary btn-sm mr-1 btn-edit" data-url="'.route('divisi.update',$row->id).'">Edit</button>';
                $button .= '<button type="button" class="btn btn-danger btn-sm mr-1 btn-delete" data-url="'.route('divisi.destroy',$row->id).'">Delete</button>';
                return $button;
            });

            $table->rawColumns(['action']);

            return $table->make(true);
        }
        return view('divisi.index');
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
        abort_if(Gate::denies('menu_divisi'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validate = Validator::make($request->all(), [
            'divisi' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()], 422);
        }

        try {
            Divisi::firstOrCreate($request->all());
            $message = 'Data berhasil disimpan';
            $response = true;
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Data gagal disimpan';
            $response = false;
            $status = 500;
        }

        return response()->json(['message' => $message, 'response' => $response], $status);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function show(Divisi $divisi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function edit(Divisi $divisi, $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Divisi $divisi)
    {
        abort_if(Gate::denies('menu_divisi'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $divisi->update(['divisi' => $request->divisi]);
            $message = 'Data berhasil diupdate';
            $response = true;
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Data gagal diupdate';
            $response = false;
            $status = 500;
        }

        return response()->json(['message' => $message, 'response' => $response], $status);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('menu_divisi'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        try {
            Divisi::find($id)->delete();
            $message = 'Data berhasil dihapus';
            $response = true;
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Data gagal dihapus';
            $response = false;
            $status = 500;
        }

        return response()->json(['message' => $message, 'response' => $response], $status);
    }
}
