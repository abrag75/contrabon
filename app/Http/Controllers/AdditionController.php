<?php

namespace App\Http\Controllers;

use App\Addition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdditionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        $validator = Validator::make($request->all(),[
            'id_kontrabon' => 'required|numeric',
            'keterangan' => 'required',
            'nominal_addition' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['data' => false, 'msg' => 'kolom keterangan dan kolom nominal tidak boleh kosong']);
        }

        $replaceseparate = str_replace(',','',$request->nominal_addition);
        $getminus = strpos($replaceseparate,'-');

        if ($getminus == true) {
            $param_regex = '-';
        }else{
            $param_regex = null;
        }

        if (!is_numeric($replaceseparate)) {
            return response()->json(['data' => false, 'msg' => 'nominal yang anda masukan tidak valid']);
        }
        $request->request->add(['nominal_addition' => $replaceseparate,'param_regex' => $param_regex, 'nik' => Auth::user()->nik]);
        try {
            DB::beginTransaction();
            if ($request->id == null) {
                $request->except('id');
                $insert = Addition::create($request->all());    
            }else{
                $update = Addition::find($request->id)->update($request->all());
            }
            DB::commit();
            $data = true;
        } catch (\Throwable $th) {
            DB::rollback();
            $data = false;
        }

        if ($data == true) {
            $sourcedata = Addition::where('id_kontrabon',$request->id_kontrabon)->get(['id','keterangan','nominal_addition','param_regex']);
            $total = 0;
            $data = array();
            foreach ($sourcedata as $key => $value) {
                if ($value->param_regex == null) {
                    $total += $value->nominal_addition;  
                }else{
                    $total -= $value->nominal_addition;
                }
            }
            if ($request->id == null) {
                $id = $insert->id;
            }else{
                $id = $request->id;
            }

            $data = [
                'id' => $id,
                'total' => $total,
            ];
            return response()->json(['data' => true, 'response' => $data, 'source' => $sourcedata]);
        }else{
            return response()->json(['data' => false, 'msg' => 'Gagal menyimpan, mohon reload ulang']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Addition  $addition
     * @return \Illuminate\Http\Response
     */
    public function show(Addition $addition)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Addition  $addition
     * @return \Illuminate\Http\Response
     */
    public function edit(Addition $addition)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Addition  $addition
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Addition $addition)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Addition  $addition
     * @return \Illuminate\Http\Response
     */
    public function destroy(Addition $addition)
    {
        //
    }

    public function display(Request $request)
    {
        $validator = validator::make($request->all(),[
            'id_kontrabon' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['respon' => false, 'msg' => 'no kontrabon tidak ada, mohon reload  ulang page']);
        }

        $sourcedata = Addition::where('id_kontrabon', $request->id_kontrabon)->get(['keterangan','nominal_addition','param_regex']);
        return response()->json(['response' => true, 'data' => $sourcedata]);

    }
}
