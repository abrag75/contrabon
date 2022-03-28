<?php

namespace App\Http\Controllers;

use App\Dasboard;
use App\Divisi;
use App\Invoice;
use App\Kontrabon;
use App\User;
use Gate;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;

class DasboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort_if(Gate::denies('menu_dasboard_CB'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $totaldivisi = count(Divisi::all());
        $totaluser = count(User::where('isadmin',0)->get());
        $datakontrabon = Kontrabon::with('invoice');
        $kontrabon = Kontrabon::all();
        $invoice = Invoice::all();
        $cbbelumacc = Kontrabon::where('status','<',3)->get();
        $cbkomplit = Kontrabon::where('status',6)->get();
        $cbthismonth = $datakontrabon->whereRaw('date_format(created_at, "%Y-%m") = "'.date('Y-m', strtotime(now())).'"')->get();
        $totalinvoiceproses = Kontrabon::select('no_invoice.*')->leftjoin('invoices','kontrabon.id','=','invoices.id_kontrabon')->whereNotIn('kontrabon.status',['0','6'])->count();
        $totalinvhascash = Invoice::whereNotNull('status_bayar')->count();
        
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
}
