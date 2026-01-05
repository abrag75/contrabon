<?php

namespace App\Http\Controllers;

use App\Companies;
use App\DeliveryDistributor;
use App\Helper\ContrabonHelper;
use App\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class DeliveryDistributorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $companies = Companies::select('id','code','name','area','isekspedition')->get();
        $data['distributor'] = collect($companies->where('isekspedition', 0))->unique()->values();
        $data['unit'] = Unit::select('id','name')->distinct()->get();
        $data['expedition'] = collect($companies->where('isekspedition', 1))->unique()->values();

        if ($request->ajax()) {
            $delivery = DeliveryDistributor::with(['expedition', 'distributor', 'unit'])->orderby('id', 'desc');

            return DataTables::of($delivery)
            ->editColumn('distributor_id', function ($row) {
                return $row->distributor->code ?? '';
            })->filterColumn('distributor_id', function($query, $keyword){
                $query->whereHas('distributor', function ($query) use ($keyword) {
                    $query->where('code', 'like', "%$keyword%");
                });
            })

            ->addColumn('distributor', function ($row) {
                return $row->distributor->name ?? '';
            })->filterColumn('distributor', function($query, $keyword){
                $query->whereHas('distributor', function ($query) use ($keyword) {
                    $query->where('name', 'like', "%$keyword%");
                });
            })

            ->addColumn('area', function ($row) {
                return $row->distributor->area ?? '';
            })->filterColumn('area', function($query, $keyword){
                $query->whereHas('distributor', function ($query) use ($keyword) {
                    $query->where('area', 'like', "%$keyword%");
                });
            })

            ->editColumn('unit_id', function ($row) {
                return $row->unit->name ?? '';
            })->filterColumn('unit_id', function($query, $keyword){
                $query->whereHas('unit', function ($query) use ($keyword) {
                    $query->where('name', 'like', "%$keyword%");
                });
            })

            ->addColumn('ekspedisi', function ($row) {
                return $row->expedition->name ?? '';
            })->filterColumn('ekspedisi', function($query, $keyword){
                $query->whereHas('expedition', function ($query) use ($keyword) {
                    $query->where('name', 'like', "%$keyword%");
                });
            })

            ->addColumn('pic', function ($row) {
                return $row->expedition->pic ?? '';
            })->filterColumn('pic', function($query, $keyword){
                $query->whereHas('expedition', function ($query) use ($keyword) {
                    $query->where('pic', 'like', "%$keyword%");
                });
            })

            ->addColumn('telp', function ($row) {
                return $row->expedition->telp ?? '';
            })->filterColumn('telp', function($query, $keyword){
                $query->whereHas('expedition', function ($query) use ($keyword) {
                    $query->where('telp', 'like', "%$keyword%");
                });
            })

            ->editColumn('price', function ($row) {
                return number_format($row->price);
            })

            ->addColumn('action', function ($row) {
                $btn = '<button  data-toggle="tooltip" data-edit="'.route('deliverydistributor.edit', $row->id).'"  data-url="'.route('deliverydistributor.update', $row->id).'" class="edit btn btn-primary btn-sm btn-edit mr-1 mt-1">Edit</button>';
                $btn .= '<button data-toggle="tooltip"  data-url="'.route('deliverydistributor.destroy', $row->id).'" class="btn btn-danger btn-sm btn-delete mr-1 mt-1">Delete</button>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        return view('delivery-distributor.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $fileTemplate = storage_path('app/template/template_Delivery.xlsx');
        return response()->download($fileTemplate);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        abort_if(Gate::denies('create_delivery'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validate = Validator::make($request->all(), [
            'distributor_id'    => 'required',
            'unit_id'           => 'required',
            'ekspedition_id'     => 'required',
            'price'             => 'required|numeric',
        ]);

        if ($validate->fails()) {
            return response()->json(['message' => $validate->errors()],422);
        }

        $price = str_replace('.', '', $request->price);
        $request->merge(['price' => $price]);

        try {
            $request->merge(['company_id' => $request->ekspedition_id]);
            DeliveryDistributor::create($request->all());
            $message = 'Delivery Distributor berhasil disimpan';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Delivery Distributor gagal disimpan';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\DeliveryDistributor  $deliveryDistributor
     * @return \Illuminate\Http\Response
     */
    public function show(DeliveryDistributor $deliveryDistributor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\DeliveryDistributor  $deliveryDistributor
     * @return \Illuminate\Http\Response
     */
    public function edit(DeliveryDistributor $deliverydistributor)
    {
        return response()->json($deliverydistributor);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\DeliveryDistributor  $deliveryDistributor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DeliveryDistributor $deliverydistributor)
    {
        abort_if(Gate::denies('update_delivery'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validate = Validator::make($request->all(), [
            'distributor_id'    => 'required',
            'unit_id'           => 'required',
            'ekspedition_id'    => 'required',
            'price'             => 'required|numeric',
        ]);

        if ($validate->fails()) {
            return response()->json(['message' => $validate->errors()],422);
        }

        $price = str_replace('.', '', $request->price);
        $request->merge(['price' => $price]);

        try {
            $deliverydistributor->update($request->all());
            $message = 'Delivery Distributor berhasil diupdate';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Delivery Distributor gagal diupdate';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\DeliveryDistributor  $deliveryDistributor
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeliveryDistributor $deliverydistributor)
    {
        abort_if(Gate::denies('delete_delivery'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $deliverydistributor->delete();
            $message = 'Delivery Distributor berhasil dihapus';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Delivery Distributor gagal dihapus';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }

    public function import(Request $request) {
        abort_if(Gate::denies('create_delivery'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validate = Validator::make($request->all(), [
            'file' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['message' => $validate->errors()],422);
        }

        try {
            DeliveryDistributor::import($request->file('file'));
            $message = 'Delivery Distributor berhasil diimport';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Delivery Distributor gagal diimport';
            $status = 500;
        }

        return response()->json(['message' => [$message]], $status);
    }
}
