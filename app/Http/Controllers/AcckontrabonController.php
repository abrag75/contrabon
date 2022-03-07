<?php

namespace App\Http\Controllers;

use App\Email;
use App\Http\Global_function;
use App\Invoice;
use App\Kontrabon;
use App\Logskontrabon;
use App\Trackingkontrabon;
use Auth;
use Gate;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;

class AcckontrabonController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort_if(Gate::denies('menu_acc_CB'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $data = Kontrabon::where('status',1)->get();
        return view('kontrabon.acc', compact('data'));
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
        abort_if(Gate::denies('menu_acc_CB'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        $tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
        $status = '2';
        $request->request->add(['tanggal_bayar' => $tanggal_bayar, 'status' => $status]);
        $cek = Kontrabon::find($request->id);
        $logskontrabon = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'Di acc oleh head',
            'id_divisi' => $cek->id_divisi
        );

        $trackingkontrabon = array(
            'id_kontrabon' => $request->id,
            'deskripsi' => 'No Kontrabon '.$cek->no_kontrabon.' Telah di Acc',
            'divisi' => Auth::User()->id_divisi,
            'status' => 2);

        $invoice = Invoice::where('id_kontrabon',$request->id)->get();
        $messageemail = array();
        $noinvoice = array();
        $messageemail[] .='No kontrabon '.$cek->no_kontrabon.' dengan '.count($invoice).' invoice telah selesai, dengan no invoice <br>';
        foreach ($invoice as $key => $value) {
             $messageemail[] .= $value->no_invoice.'<br>';
        }

        $inputemail = array(
            'email' => \Auth::User()->email,
            'id_kontrabon' => $request->id,
            'pesan' => implode('', $messageemail),
            'status' => 0);

        $cekemail = Email::where('id_kontrabon',$request->id)->where('email',\Auth::User()->email)->first();

        \DB::beginTransaction();
        try {
            $data = $cek->update($request->all());
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($logskontrabon);
            if ($cekemail == null) {
                Email::create($inputemail);
            }
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $status = 'Acc';
        $msg = 'Kontrabon';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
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
