<?php

namespace App\Http\Controllers;

use App\Companies;
use App\Distributor;
use App\Helper\ContrabonHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class DistributorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('read_distributor'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $isdistributor = Crypt::encrypt(1);
        $url = route('distributor.index');
        if ($request->ajax()) {
            $distributors = Companies::select('id','code','name','area')
            ->where('isdistributor', 1)
            ->orderby('id', 'desc');

            return DataTables::of($distributors)
                ->addColumn('action', function ($row) {
                    $btn = '<button type="button" class="btn btn-primary btn-sm mr-1 btn-edit" data-edit="' . route('distributor.edit', $row->id) . '" data-url="' . route('distributor.update', $row->id) . '"><i class="fa fa-edit"></i></button>';
                    $btn .= '<button type="button" class="btn btn-danger btn-sm btn-delete mr-1" data-url="' . route('distributor.destroy', $row->id) . '"><i class="fa fa-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('distributor.index',compact('isdistributor','url'));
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
        abort_if(Gate::denies('create_distributor'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validate = Validator::make($request->all(), [
            'code' => 'required',
            'name' => 'required',
            'area' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['message' => $validate->errors()],422);
        }

        try {
            #$isdistributor = Crypt::decrypt($request->isdistributor);
            $isdistributor = 0;
            $issupplier = 0;
            $isekspedisi = 0;
            
            switch ($request->as_is) {
                case 0:
                    $isdistributor = 1;
                    break;
                case 1:
                    $issupplier = 1;
                    break;
                case 2:
                    $isekspedisi = 1;
                    break;
                default:
                    $isdistributor = 1;
                    break;
            }

            $request->merge([
                'isdistributor' => $isdistributor, 
                'issupplier' => $issupplier,
                'isekspedisi' => $isekspedisi,
            ]);

            Companies::create($request->all());
            $message = 'Distributor berhasil disimpan';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Distributor gagal disimpan';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Distributor  $distributor
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Distributor  $distributor
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $distributor = Companies::find($id);
        $asis = 0;

        if ($distributor->isdistributor == 1) {
            $asis = 0;
        }

        if ($distributor->issupplier == 1) {
            $asis = 1;
        }

        if ($distributor->isekspedisi == 1) {
            $asis = 2;
        }
        
        $distributor->asis = $asis;

        return response()->json($distributor);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Distributor  $distributor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        abort_if(Gate::denies('update_distributor'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validate = Validator::make($request->all(), [
            'name' => 'required',
            'area' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['message' => $validate->errors()],422);
        }

            $isdistributor = 0;
            $issupplier = 0;
            $isekspedisi = 0;
            
            switch ($request->as_is) {
                case 0:
                    $isdistributor = 1;
                    break;
                case 1:
                    $issupplier = 1;
                    break;
                case 2:
                    $isekspedisi = 1;
                    break;
                default:
                    $isdistributor = 1;
                    break;
            }

            $request->merge([
                'isdistributor' => $isdistributor, 
                'issupplier' => $issupplier,
                'isekspedisi' => $isekspedisi,
            ]);

        try {
            $distributor = Companies::find($id);
            $distributor->update($request->all());
            $message = 'Distributor berhasil diupdate';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Distributor gagal diupdate';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Distributor  $distributor
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('delete_distributor'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $distributor = Companies::find($id);
            $distributor->delete();
            $message = 'Distributor berhasil dihapus';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Distributor gagal dihapus';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }
}
