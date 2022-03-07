<?php

namespace App\Http\Controllers;

use App\Kontrabon;
use App\Logskontrabon;
use App\Trackingkontrabon;
use Illuminate\Http\Request;

class TrackingkontrabonController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $cek = Kontrabon::where('no_kontrabon',$id)->first();
        $data = Trackingkontrabon::where('id_kontrabon',$cek->id)->select(\DB::raw('date_format(created_at, "%d-%b-%Y") as tanggal'), 'id_kontrabon')->distinct()->get();
        $logs = Logskontrabon::with('divisi')->where('no_kontrabon',$id)->get();
        return view('tracking.index',compact('data','logs'));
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
     * @param  \App\Trackingkontrabon  $trackingkontrabon
     * @return \Illuminate\Http\Response
     */
    public function show(Trackingkontrabon $trackingkontrabon)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Trackingkontrabon  $trackingkontrabon
     * @return \Illuminate\Http\Response
     */
    public function edit(Trackingkontrabon $trackingkontrabon)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Trackingkontrabon  $trackingkontrabon
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Trackingkontrabon $trackingkontrabon)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Trackingkontrabon  $trackingkontrabon
     * @return \Illuminate\Http\Response
     */
    public function destroy(Trackingkontrabon $trackingkontrabon)
    {
        //
    }
}
