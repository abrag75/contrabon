<?php

namespace App\Http\Controllers;

use App\Companies;
use App\Distributor;
use App\Ekspedition;
use App\Helper\ContrabonHelper;
use App\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class EkspeditionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $expedition = Companies::select('id','code','name','pic','telp','note')
            ->where('isekspedition', 1)
            ->orderby('id','desc');
            return datatables()->of($expedition)
                ->addColumn('action', function ($row) {
                    return '
                    <a href="javascript:void(0)" data-edit="' . route('ekspedition.edit', $row->id) . '" data-url="' . route('ekspedition.update', $row->id) . '" class="btn btn-warning btn-sm btn-edit">Edit</a>
                    <a href="javascript:void(0)" data-url="' . route('ekspedition.destroy', $row->id) . '" class="btn btn-danger btn-sm btn-delete">Delete</a>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('ekspedition.index');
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
        abort_if(Gate::denies('create_ekspedisi'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validate = Validator::make($request->all(), [
            'name'  => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['message' => $validate->errors()],422);
        }

        try {
            $lastcode = Companies::where('isekspedition', 1)->max('id');
            $newcode = $lastcode ? $lastcode + 1 : 1;
            $code = 'EKS'.sprintf('%04d', $newcode);
            $request->merge(['isekspedition' => 1, 'code' => $code]);
            Companies::create($request->all());
            $message = 'Ekspedisi berhasil disimpan';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Ekspedisi gagal disimpan';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Ekspedition  $ekspedition
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Ekspedition  $ekspedition
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $ekspedition = Companies::find($id);
        return response()->json($ekspedition);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Ekspedition  $ekspedition
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        abort_if(Gate::denies('update_ekspedisi'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validate = Validator::make($request->all(), [
            'name'  => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['message' => $validate->errors()],422);
        }

        try {
            $ekspedition = Companies::find($id);
            $ekspedition->update($request->all());
            $message = 'Ekspedisi berhasil diupdate';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Ekspedisi gagal diupdate';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Ekspedition  $ekspedition
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('delete_ekspedisi'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $ekspedition = Companies::find($id);
            $ekspedition->delete();
            $message = 'Ekspedisi berhasil dihapus';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Ekspedisi gagal dihapus';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }
}
