<?php

namespace App\Http\Controllers;

use App\EmailVendor;
use App\EmailVendorCc;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Gate;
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

        $vendor = EmailVendor::select(['id','companyid','supplier','email'])
        ->with('ccEmail:email_vendor_id,email')->get();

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
            'supplier'  => 'required',
            'email'     => 'required',
                // 'email',
                // Rule::unique('email_vendors')->where(function ($query) use ($request) {
                //     return $query->where('supplier', $request->supplier);
                // }),
        ]);
        DB::beginTransaction();
        try {
            $companyid = $request->code ?? null;
            $supplier = strtoupper($request->supplier);
            $email = $request->email;
            $data = [
                'companyid' => $companyid,
                'supplier' => $supplier,
                'email' => $email
            ];
            $email = EmailVendor::create($data);
            $emails = collect($request->emails)->pluck('email')->filter()
            ->values()
            ->toArray();

            if (count($emails) > 0) {
                $dataEmail = [];
                $created_at = now();
                $updated_at = now();
                foreach ($emails as $key => $value) {
                    $dataEmail[] = [
                        'email_vendor_id' => $email->id,
                        'email' => $value,
                        'created_at' => $created_at,
                        'updated_at' => $updated_at
                    ];
                }
                EmailVendorCc::insert($dataEmail);
            }
            DB::commit();
            $info = 'success';
            $message = 'Email supplier berhasil disimpan';
        } catch (\Throwable $th) {
            Log::error('message '.$th->getMessage().' Line '.$th->getLine().' File '.$th->getFile());
            DB::rollBack();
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
            'email' => 'required',
            // [
            //     'required',
            //     'email',
            //     Rule::unique('email_vendors')->where(function ($query) use ($request) {
            //         return $query->where('supplier', $request->supplier);
            //     }),
            // ],
        ]);

        DB::beginTransaction();
        try {
            $companyid = $request->code ?? null;
            $supplier = strtoupper($request->supplier);
            $email = $request->email;
            $data = [
                'companyid' => $companyid,
                'supplier' => $supplier,
                'email' => $email
            ];

            $emailvendor->update($data);
            $emails = collect($request->emails)->pluck('email')->filter()
            ->values()
            ->toArray();

            if (count($emails) > 0) {
                $dataEmail = [];
                $created_at = now();
                $updated_at = now();
                foreach ($emails as $key => $value) {
                    $dataEmail[] = [
                        'email_vendor_id' => $emailvendor->id,
                        'email' => $value,
                        'created_at' => $created_at,
                        'updated_at' => $updated_at
                    ];
                }
                EmailVendorCc::where('email_vendor_id', $emailvendor->id)->delete();
                EmailVendorCc::insert($dataEmail);
            }
            DB::commit();
            $info = 'success';
            $message = 'Email supplier berhasil diupdate';
        } catch (\Throwable $th) {
            DB::rollBack();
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
