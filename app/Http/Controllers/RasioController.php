<?php

namespace App\Http\Controllers;

use App\Rasio;
use App\Invoice;
use GuzzleHttp\Client;
use App\DeliveryDistributor;
use Illuminate\Http\Request;
use App\Helper\ContrabonHelper;
use Yajra\DataTables\Facades\DataTables;
use Log;

class RasioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Rasio::select('id','delivery_id','no_sj','total_invoice','weight','bill_total','cost_ratio')
        ->with('delivery:id,distributor_id,rate','delivery.distributor:id,name,area')
        ->where('invoice_id', $request->invoice_id);
        $dataTable = DataTables::of($data)
            ->addColumn('customer', function ($row) {
                return $row->delivery->distributor->name. ', '.$row->delivery->distributor->area;
            })->filterColumn('customer', function($query, $keyword){
                $query->whereHas('delivery.company', function($q) use ($keyword){
                    $q->where('name', 'like', "%$keyword%");
                });
            })
            ->addColumn('rate', function ($row) {
                return $row->delivery->rate;
            })->filterColumn('rate', function($query, $keyword){
                $query->wherehas('delivery', function($q) use ($keyword){
                    $q->where('rate', 'like', "%$keyword%");
                });
            })
            ->addColumn('action', function ($row) {
                $btn = '<div class="btn-group btn-group-sm">';
                $btn .= '<a href="javascript:void(0)" data-edit="' . route('rasio.edit', $row->id) . '" data-update="' . route('rasio.update', $row->id) . '" class="btn btn-primary btn-sm btn-edit mr-1 mt-1">Edit</a>';
                $btn .= '<a href="javascript:void(0)" data-delete="' . route('rasio.destroy', $row->id) . '" class="btn btn-danger btn-sm btn-delete mr-1 mt-1">Delete</a>';
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);

        $totalInvoice = $data->sum('total_invoice');
        $totalWeight = $data->sum('weight');
        $totalBillTotal = $data->sum('bill_total');
        $totalCostRatio = $data->sum('cost_ratio');

        $json = $dataTable->getData(true);
        $json['totalInvoice']   = number_format($totalInvoice);
        $json['totalWeight']    = $totalWeight;
        $json['totalBill'] = number_format($totalBillTotal);
        $json['totalRatio'] = number_format($totalCostRatio,2);

        return response()->json($json);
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
        try {
            $client = new Client();
            $response = $client->get(config('smis.smisapi').'salesdelivery/'.$request->no_sj);
            $data = json_decode($response->getBody(), true);
            $totalInvoice = 0;
            foreach($data as $key => $value){
                if (!empty($value['amount'])) {
                    $jumlah = (float) str_replace(',', '.', $value['amount']);
                    $totalInvoice += $jumlah; //netto penjualan
                }
            }

            $delivery = DeliveryDistributor::where('id',$request->delivery_id)->first();
            $weight = str_replace(',', '', $request->weight);
            $rate = $delivery->rate;
            $billtotal = $weight * $rate;
            $costratio = ($totalInvoice > 0) ? ($billtotal / $totalInvoice) : 0;
            $request->merge([
                'total_invoice' => $totalInvoice,
                'weight'        => str_replace(',', '', $request->weight),
                'bill_total'    => $billtotal,
                'cost_ratio'    => number_format($costratio, 2)
            ]);
            Rasio::create($request->all());
            $message = 'Rasio berhasil disimpan';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Rasio gagal disimpan';
            $status = 500;
        }
        return response()->json(['message' => [$message]], $status);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Rasio  $rasio
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $delivery = DeliveryDistributor::select('id','company_id','distributor_id')
        ->with('expedition:id,name', 'distributor:id,name')
        ->get();
        $invoice = Invoice::with('kontrabon')->where('id',$id)->first();
        return view('invoice.show', compact('invoice','delivery'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Rasio  $rasio
     * @return \Illuminate\Http\Response
     */
    public function edit(Rasio $rasio)
    {
        return response()->json($rasio);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Rasio  $rasio
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Rasio $rasio)
    {
        try {
            $client = new Client();
            $response = $client->get(config('smis.api_url').$request->no_sj);
            $data = json_decode($response->getBody(), true);
            $totalInvoice = 0;
            foreach($data as $key => $value){
                if (!empty($value['amount'])) {
                    $jumlah = (float) str_replace(',', '.', $value['amount']);
                    $totalInvoice += $jumlah;
                }
            }

            $delivery = DeliveryDistributor::where('id',$rasio->delivery_id)->first();
            $rate = $delivery->rate;
            $billtotal = $totalInvoice * $rate;
            $costratio = $billtotal / $totalInvoice;
            $request->merge([
                'total_invoice' => $totalInvoice,
                'weight'        => str_replace(',', '', $request->weight),
                'bill_total'    => $billtotal,
                'cost_ratio'    => $costratio/100
            ]);
            $rasio->update($request->all());
            $message = 'Rasio berhasil update';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Rasio gagal update';
            $status = 500;
        }
        return response()->json(['message' => [$message]], $status);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Rasio  $rasio
     * @return \Illuminate\Http\Response
     */
    public function destroy(Rasio $rasio)
    {
        try {
            $rasio->delete();
            $message = 'Rasio berhasil dihapus';
            $status = 200;
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            $message = 'Rasio gagal dihapus';
            $status = 500;
        }
        return response()->json(['message' => [$message]], $status);
    }
}
