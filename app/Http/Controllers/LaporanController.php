<?php

namespace App\Http\Controllers;

use App\Invoice;
use App\Kontrabon;
use App\Divisi;
use Illuminate\Http\Request;
use Gate;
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
        $query = \DB::Table('invoices')->leftjoin('kontrabon','invoices.id_kontrabon',"=",'kontrabon.id');
        if ($request->no_kontrabon != null) {
            $query->where('kontrabon.no_kontrabon',$request->no_kontrabon);
        }
        if ($request->tanggal1 != null and $request->tanggal2 != null) {
            $query->whereRaw('date_format(kontrabon.created_at, "%Y-%m-%d") between "'.$tanggal1.'" and "'.$tanggal2.'"');
        }
        $data = $query->get();

        include(app_path().'\export\report.php');
    }
}
