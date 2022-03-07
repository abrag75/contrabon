<?php

namespace App\Http\Controllers;

use App\Divisi;
use App\Http\Global_function;
use Illuminate\Http\Request;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class DivisiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort_if(Gate::denies('menu_divisi'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $data = Divisi::all();
        return view('divisi.index', compact('data'));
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
        abort_if(Gate::denies('menu_divisi'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->validate( $request, [
            'divisi' => 'required',
        ]);
        $data = Divisi::create($request->all());
        $msg = 'Divisi';
        $status = 'simpan';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function show(Divisi $divisi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function edit(Divisi $divisi, $id)
    {
        $data = Divisi::find($id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Divisi $divisi)
    {
        abort_if(Gate::denies('menu_divisi'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = Divisi::find($request->id)->update(['divisi' => $request->divisi]);
        $status = 'update';
        $msg = 'Divisi';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('menu_divisi'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        $data = Divisi::find($id)->delete();
        $status = 'hapus';
        $msg = 'Divisi';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }
}
