<?php

namespace App\Http\Controllers;

use App\EmailVendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Validator;
use Symfony\Component\HttpFoundation\Response;

class EmailVendorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort_if(Gate::denies('menu_vendoremail'), Response::HTTP_NOT_FOUND, '404 Not Found');
        
        $vendor = EmailVendor::all(['id','supplier','email']);
        
        return view('emailvendor.index',compact('vendor'));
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
        abort_if(Gate::denies('menu_vendoremail'), Response::HTTP_NOT_FOUND, '404 Not Found');
        
        $request->validate([
            'supplier' => 'required|unique:email_vendors,supplier',
            'email' => 'required|unique:email_vendors,email'
        ]);

        try {
            $request->merge(['supplier' => strtoupper($request->supplier)]);
            EmailVendor::create($request->all());
            $info = 'success';
            $message = 'Email supplier berhasil disimpan';
        } catch (\Throwable $th) {
            Log::error('message '.$th->getMessage().' Line '.$th->getLine().' File '.$th->getFile());
            $info = 'failed';
            $message = 'Email supplier gagal disimpan';
        }

        return back()->with($info, $message);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\EmailVendor  $emailVendor
     * @return \Illuminate\Http\Response
     */
    public function show(EmailVendor $emailVendor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\EmailVendor  $emailVendor
     * @return \Illuminate\Http\Response
     */
    public function edit(EmailVendor $emailVendor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\EmailVendor  $emailVendor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, EmailVendor $emailvendor)
    {
        abort_if(Gate::denies('menu_vendoremail'), Response::HTTP_NOT_FOUND, '404 Not Found');
        
        $request->validate([
            'supplier' => 'required',
            'email' => 'required'
        ]);

        try {
            $request->merge(['supplier' => strtoupper($request->supplier)]);
            $emailvendor->update($request->all());
            $info = 'success';
            $message = 'Email supplier berhasil diupdate';
        } catch (\Throwable $th) {
            Log::error('message '.$th->getMessage().' Line '.$th->getLine().' File '.$th->getFile());
            $info = 'failed';
            $message = 'Email supplier gagal diupdate';
        }

        return back()->with($info, $message);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\EmailVendor  $emailVendor
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmailVendor $emailvendor)
    {
        abort_if(Gate::denies('menu_vendoremail'), Response::HTTP_NOT_FOUND, '404 Not Found');

        try {
            $emailvendor->delete();
            $info = 'success';
            $message = 'Email supplier berhasil dihapus';
        } catch (\Throwable $th) {
            Log::error('message '.$th->getMessage().' Line '.$th->getLine().' File '.$th->getFile());
            $info = 'failed';
            $message = 'Email supplier gagal dihapus';
        }

        return response()->json(['info' => $info, 'message' => $message]);
    }
}
