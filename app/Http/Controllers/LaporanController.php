<?php

namespace App\Http\Controllers;

use App\Addition;
use Gate;
use App\Divisi;
use App\Invoice;
use App\Kontrabon;
use App\Trackingkontrabon;
use App\Log_activityinvoice;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LaporanController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('menu_laporan'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('laporan.index');
    }

    public function download(Request $request)
    {
        abort_if(Gate::denies('menu_laporan'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        $tanggal1 = date('Y-m-d', strtotime($request->tanggal1));
        $tanggal2 = date('Y-m-d', strtotime($request->tanggal2));
        
        $query = \DB::Table('invoices')
        ->select('invoices.*','kontrabon.id as idkontrabon','no_kontrabon','supplier','idsmis','tanggal_bayar','nominal','tanggal_bayar2','tanggal_bayar3','nominal2','nominal3','remarks','kontrabon.status','kontrabon.created_at as tanggal')
        ->selectRaw('case when jenis = "RM" then "Expedisi" else case when jenis = "supplier" then "Supplier" else case when jenis = "PO" then "PO Manual" else case when jenis = "exim" then "Exim" end end end end as jeniskontrabon')
        ->leftjoin('kontrabon','invoices.id_kontrabon',"=",'kontrabon.id')
        // ->leftjoin('addition','kontrabon.id',"=",'addition.id_kontrabon')
        ->orderby('no_kontrabon','ASC');

        if ($request->no_kontrabon != null) {
            $query->where('kontrabon.no_kontrabon',$request->no_kontrabon);
        }
        if ($request->tanggal1 != null and $request->tanggal2 != null) {
            $query->whereRaw('date_format(kontrabon.tanggal, "%Y-%m-%d") between "'.$tanggal1.'" and "'.$tanggal2.'"');
        }

        if ($request->invoice != null) {
            $noinvoice = explode(PHP_EOL, trim($request->invoice));
            $query->whereIn('no_invoice',$noinvoice);
        }

        $querynotefinance = Trackingkontrabon::join('kontrabon','trackingkontrabons.id_kontrabon',"=",'kontrabon.id')
        ->selectRaw('count(id_kontrabon) as totalnote') ;
        if ($request->no_kontrabon != null) {
            $querynotefinance->where('kontrabon.no_kontrabon',$request->no_kontrabon);
        }
        if ($request->tanggal1 != null and $request->tanggal2 != null) {
            $querynotefinance->whereRaw('date_format(kontrabon.created_at, "%Y-%m-%d") between "'.$tanggal1.'" and "'.$tanggal2.'"');
        }

        $querynoteaccounting = Trackingkontrabon::join('kontrabon','trackingkontrabons.id_kontrabon',"=",'kontrabon.id')
        ->selectRaw('count(id_kontrabon) as totalnote') ;
        if ($request->no_kontrabon != null) {
            $querynoteaccounting->where('kontrabon.no_kontrabon',$request->no_kontrabon);
        }
        if ($request->tanggal1 != null and $request->tanggal2 != null) {
            $querynoteaccounting->whereRaw('date_format(kontrabon.created_at, "%Y-%m-%d") between "'.$tanggal1.'" and "'.$tanggal2.'"');
        }
        $divisi = collect(Divisi::all());
        $finance = $divisi->where('divisi','FINANCE')->first()->id;
        $accounting = $divisi->where('divisi','ACCOUNTING')->first()->id;
        $data = $query->get();
        $additionalcb = Addition::whereIn('id_kontrabon',$data->pluck('id_kontrabon'))->get(['id_kontrabon','nominal_addition','param_regex']);
        $notefinance = $querynotefinance->where('deskripsi','like',"Menambahkan Note%")->where('divisi',$finance)->groupBy('id_kontrabon')->orderby('totalnote','DESC')->first() ;
        $noteaccounting = $querynoteaccounting->where('deskripsi','like',"Menambahkan Note%")->where('divisi',$accounting)->groupBy('id_kontrabon')->orderby('totalnote','DESC')->first() ;

        include(app_path().'\export\report.php');
    }

    public function invoicedownload(Request $request)
    {
        // abort_if(Gate::denies('download_faktur'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        // dd($request->all());
        $data = Invoice::with(['kontrabon','kontrabon.additional'])->whereIn('id',$request->no_invoice)->where('id_kontrabon',$request->id_kontrabon)->get();
        $additional = Addition::where('id_kontrabon',$request->id_kontrabon)->get(['keterangan','nominal_addition','param_regex']);
        include(app_path().'\export\invoicereport.php');


    }

    public function userguide()
    {
        $path = 'public/panduan/';
        return response()->download($path.'user_guide.pdf');
    }
}
