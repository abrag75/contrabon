<?php

namespace App\Http\Controllers;

use App\Divisi;
use App\Invoice;
use App\Kontrabon;
use App\Log_activityinvoice;
use Gate;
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
        $query = \DB::Table('invoices')->select('invoices.*','no_kontrabon','supplier','tanggal_bayar','nominal','tanggal_bayar2','tanggal_bayar3','nominal2','nominal3')->leftjoin('kontrabon','invoices.id_kontrabon',"=",'kontrabon.id')->orderby('no_kontrabon','ASC');
        if ($request->no_kontrabon != null) {
            $query->where('kontrabon.no_kontrabon',$request->no_kontrabon);
        }
        if ($request->tanggal1 != null and $request->tanggal2 != null) {
            $query->whereRaw('date_format(kontrabon.created_at, "%Y-%m-%d") between "'.$tanggal1.'" and "'.$tanggal2.'"');
        }

        $divisi = collect(Divisi::all());
        $finance = $divisi->where('divisi','FINANCE')->first()->id;
        $accounting = $divisi->where('divisi','ACCOUNTING')->first()->id;
        $data = $query->get();

        include(app_path().'\export\report.php');
    }

    public function invoicedownload(Request $request)
    {
        // abort_if(Gate::denies('download_faktur'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        // dd($request->all());
        $data = Invoice::with('kontrabon')->whereIn('id',$request->no_invoice)->where('id_kontrabon',$request->id_kontrabon)->get();
        include(app_path().'\export\invoicereport.php');


    }

    public function userguide()
    {
        $path = 'public/panduan/';
        return response()->download($path.'user_guide.pdf');
    }
}
