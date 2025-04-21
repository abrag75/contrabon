<?php

namespace App\Http\Controllers;

use App\Companies;
use App\Helper\ContrabonHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Symfony\Component\HttpFoundation\Response;

class TopCompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        #abort_if(Gate::denies('menu_topcompany'), Response::HTTP_FORBIDDEN, '403 FORBIDDEN');

        if ($request->ajax()) {
            $companies = Companies::select('id','code','name','top');
            return DataTables::of($companies)
                ->addColumn('action', function ($row) {
                    return '
                    <a href="javascript:void(0)" data-update="' . route('top.update', $row->id) . '" class="btn btn-warning btn-sm btn-edit">Edit</a>';            })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('distributor.top');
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
        //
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
        $validate = Validator::make($request->all(), [
            'top' => 'required|numeric',
        ]);

        if ($validate->fails()) {
            return response()->json(['message' => $validate->errors()],422);
        }

        try {
            $companies = Companies::find($id);
            $companies->top = $request->top;
            $companies->save();
            $message = 'Top berhasil diupdate';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Top gagal diupdate';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
