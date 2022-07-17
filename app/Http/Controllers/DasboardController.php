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
