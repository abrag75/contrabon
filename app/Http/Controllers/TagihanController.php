<?php

namespace App\Http\Controllers;

use App\Divisi;
use App\Helper\ContrabonHelper;
use App\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class TagihanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $ischange = Auth::User()->ischangepwd;

        if ($request->ajax()) {

            $division = Divisi::select('id','divisi')->get();

            $tagihan = Invoice::TagihanInvoice(Auth::User()->nik);
            
            $table = DataTables::of($tagihan);

            $table->addColumn('pic', function ($row) {
                return $row->supplier;
            });

            $table->addColumn('tanggal_kontrabon', function ($row) {
                return $row->tanggal;
            });

            $table->addColumn('tgl_faktur', function ($row) {
                return $row->tgl_faktur;
            });

            $table->addColumn('tgl_bayar', function ($row) {
                return $row->tgl_faktur;
            });

            $table->addColumn('no_invoice', function ($row) {
                return $row->no_invoice;
            });

            $table->addColumn('nominal_invoice', function ($row) {
                return number_format($row->nominal_invoice);
            });

            $table->addColumn('status', function ($row) use($division) {
                return ContrabonHelper::TagihanStatus($row->status, $row->divisi_to, $division);
            });

            $table->addColumn('note', function ($row) use($division) {
                return $row->note;
            });

            $table->rawColumns(['action']);

            return $table->make(true);
        }

        return view('tagihan.index', compact('ischange'));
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
        //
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
