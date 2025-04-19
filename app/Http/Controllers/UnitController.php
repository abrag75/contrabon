<?php

namespace App\Http\Controllers;

use App\Helper\ContrabonHelper;
use App\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('read_unit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $unit = Unit::select('id','name')->orderby('id','desc');

            return datatables()->of($unit)
                ->addColumn('action', function ($unit) {
                    $button = '<a href="javascript:void(0)" class="btn btn-info btn-sm btn-edit mr-1 mt-1" data-url="' . route('unit.update', $unit->id) . '" data-name="' . $unit->name . '"><i class="fa fa-edit"></i></a>';
                    $button .= '<a href="javascript:void(0)" class="btn btn-danger btn-sm btn-delete mr-1 mt-1" data-url="' . route('unit.destroy', $unit->id) . '"><i class="fa fa-trash"></i></a>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true); 
        }
        return view('unit.index');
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
        abort_if(Gate::denies('create_unit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validate = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()], 422);
        }

        try {
            Unit::create($request->all());
            $message = 'Unit berhasil disimpan';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Unit gagal disimpan';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function show(Unit $unit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function edit(Unit $unit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Unit $unit)
    {
        abort_if(Gate::denies('update_unit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validate = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()], 422);
        }

        try {
            $unit->update($request->all());
            $message = 'Unit berhasil diupdate';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Unit gagal diupdate';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function destroy(Unit $unit)
    {
        abort_if(Gate::denies('delete_unit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $unit->delete();
            $message = 'Unit berhasil dihapus';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Unit gagal dihapu';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }
}
