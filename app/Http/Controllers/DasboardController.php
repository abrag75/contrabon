<?php

namespace App\Http\Controllers;

use Gate;
use App\User;
use App\Divisi;
use App\Invoice;
use App\Dasboard;
use App\Kontrabon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class DasboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        abort_if(Gate::denies('menu_dasboard_CB'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $totaldivisi = count(Divisi::all());
        $totaluser = count(User::where('isadmin',0)->get());
        // if (Auth::User()->hasRole('Admin')) {
            $datakontrabon = Kontrabon::with('invoice');
            $kontrabon = Kontrabon::all();
            $invoice = Invoice::all();
            $cbbelumacc = Kontrabon::where('status','<',6)->get();
            $cbkomplit = Kontrabon::where('status',6)->get();
            $cbthismonth = $datakontrabon->whereRaw('date_format(created_at, "%Y-%m") = "'.date('Y-m', strtotime(now())).'"')->get();
            $totalinvoiceproses = Kontrabon::select('no_invoice.*')->leftjoin('invoices','kontrabon.id','=','invoices.id_kontrabon')->whereNotIn('kontrabon.status',['0','6'])->count();
            $totalinvhascash = Invoice::whereNotNull('status_bayar')->count();
        // }else{
        //     $datakontrabon = Kontrabon::with(['invoice','trace_kontrabon' => function($q){
        //         $q->where('trace_kontrabon.id_divisi', '=', Auth::User()->id_divisi);}]);
        //     $kontrabon = Kontrabon::with('trace_kontrabon')->get();
        //     $invoice = Invoice::with(['kontrabon','kontrabon.trace_kontrabon'])->get();
        //     $cbbelumacc = Kontrabon::with('trace_kontrabon')->where('status','<',6)->get();
        //     $cbkomplit = Kontrabon::with(['trace_kontrabon' => function($q){
        //         $q->where('trace_kontrabon.id_divisi', '=', Auth::User()->id_divisi);}])
        //         ->where('status',6)->get();
        //     $cbthismonth = $datakontrabon->whereRaw('date_format(created_at, "%Y-%m") = "'.date('Y-m', strtotime(now())).'"')->get();
        //     $totalinvoiceproses = Kontrabon::select('no_invoice.*')
        //     ->leftjoin('invoices','kontrabon.id','=','invoices.id_kontrabon')
        //     ->leftjoin('trace_kontrabon','trace_kontrabon.id_kontrabon',"=",'kontrabon.id')
        //     ->whereNotIn('kontrabon.status',['0','6'])
        //     ->where('trace_kontrabon.id_divisi',Auth::User()->id_divisi)->count();
        //     $totalinvhascash = Invoice::with(['trace_kontrabon' => function($q){
        //         $q->where('trace_kontrabon.id_divisi','=', Auth::User()->id_divisi);}])
        //     ->whereNotNull('status_bayar')->count();
        // }
        if ($request->ajax()) {
            $date1 = isset($request->date1) ? $request->date1 : null;
            $date2 = isset($request->date2) ? $request->date2 : null;
            $status = isset($request->status) ? $request->status : null;
            // $request->status;
            // if (($date1 != null) or ($date2 != null)) {
                $data = Kontrabon::where('status',$status)->whereRaw('tanggal between "'.$date1.'" and "'.$date2.'"')->get();
            
                // }else{
                // $data = array();
            // }
            $table = Datatables::of($data);

            $table->addColumn('no_kontrabon', function ($row) {
                return $row->no_kontrabon ? $row->no_kontrabon : '';
            });

            $table->addColumn('jenis', function ($row) {
                if($row->jenis == 'RM'){
                    $jenis = "Expedisi";
                }elseif($row->jenis == 'supplier'){
                    $jenis="Supplier";
                }elseif($row->jenis == 'po'){
                    $jenis = "PO Manual";
                }
                return $jenis;
            });

            $table->addColumn('status', function ($row) {
                if($row->status == 0){
                    $status = '<span class="badge badge-success">Draff</span>';
                }elseif($row->status == 1){
                    $status = '<span class="badge badge-warning">Proses</span>';
                }elseif($row->status == 2){
                    $status = '<span class="badge badge-info">Menuggu Acc Manager</span>';
                }elseif($row->status == 3){
                    $status = '<span class="badge badge-danger">Acc Manager</span>';
                }elseif($row->status == 4){
                    $status = '<span class="badge badge-info">Menuggu Acc Direktur</span>';
                }elseif($row->status == 5){
                    $status = '<span class="badge badge-danger">Acc Direktur</span>';
                }elseif($row->status == 6){
                    $status = '<span class="badge badge-primary">Selesai</span>';
                }
                return $status;
            });

            $table->addColumn('total_invoice', function ($row) {
                $totalinvoice = Invoice::where('id_kontrabon', $row->id)->where('flag_split',0)->count();
                return '<a href="'.url('/invoice', $row->id).'">'.$totalinvoice.'</a>';
            });

            $table->rawColumns(['status','total_invoice']);

            return $table->make(true);
        }
        
        return view('kontrabon.dasboard',compact('totaldivisi','totaluser','kontrabon','invoice','cbbelumacc','cbkomplit','cbthismonth','datakontrabon','totalinvoiceproses','totalinvhascash'));
    }
     /* @return \Illuminate\Http\Response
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
     * @param  \App\Dasboard  $dasboard
     * @return \Illuminate\Http\Response
     */
    public function show(Dasboard $dasboard)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Dasboard  $dasboard
     * @return \Illuminate\Http\Response
     */
    public function edit(Dasboard $dasboard)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Dasboard  $dasboard
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Dasboard $dasboard)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Dasboard  $dasboard
     * @return \Illuminate\Http\Response
     */
    public function destroy(Dasboard $dasboard)
    {
        //
    }

    public function login()
    {
        if (\Auth::check()) {
            if(\Auth::User()->isadmin == 1){
                return redirect()->route('kontrabon.dasboard');
            }
            if(\Auth::User()->flag_pimpinan == 1){
                return redirect()->route('kontrabon.acc');
            }else{
                return redirect()->route('kontrabon.index');
            }

        }else{
            return redirect('/login');
        }
    }

    public function filter(Request $request)
    {
        $date1 = isset($request->date1) ? date('Y-m-d', strtotime($request->date1)) : date('Y-m-d');
        $date2 = isset($request->date2) ? date('Y-m-d', strtotime($request->date2)) : date('Y-m-d');
        $status = isset($request->status) ? $request->status : null;
        $data = Kontrabon::where('status',$status)->whereRaw('tanggal between "'.$date1.'" and "'.$date2.'"')->get();
        $table = Datatables::of($data);
        $table->addColumn('no_kontrabon', function ($row) {
            return $row->no_kontrabon ? $row->no_kontrabon : '';
        });
        $table->addColumn('supplier', function ($row){
            return $row->supplier ? $row->supplier : '';
        });
        $table->addColumn('jenis', function ($row) {
            if($row->jenis == 'RM'){
                $jenis = "Expedisi";
            }elseif($row->jenis == 'supplier'){
                $jenis="Supplier";
            }elseif($row->jenis == 'po'){
                $jenis = "PO Manual";
            }
            return $jenis;
        });
        $table->addColumn('status', function ($row) {
            if($row->status == 0){
                $status = '<span class="badge badge-success">Draff</span>';
            }elseif($row->status == 1){
                $status = '<span class="badge badge-warning">Proses</span>';
            }elseif($row->status == 2){
                $status = '<span class="badge badge-info">Menuggu Acc Manager</span>';
            }elseif($row->status == 3){
                $status = '<span class="badge badge-danger">Acc Manager</span>';
            }elseif($row->status == 4){
                $status = '<span class="badge badge-info">Menuggu Acc Direktur</span>';
            }elseif($row->status == 5){
                $status = '<span class="badge badge-danger">Acc Direktur</span>';
            }elseif($row->status == 6){
                $status = '<span class="badge badge-primary">Selesai</span>';
            }
            return $status;
        });
        $table->addColumn('total_invoice', function ($row) {
            $totalinvoice = Invoice::where('id_kontrabon', $row->id)->where('flag_split',0)->count();
            return '<a href="'.url('/invoice', $row->id).'">'.$totalinvoice.'</a>';
        });
        $table->rawColumns(['status','total_invoice']);
        return $table->make(true);
    }
}
