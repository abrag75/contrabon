<?php

namespace App\Http\Controllers;

use Auth;
use Gate;
use App\Email;
use App\Invoice;
use App\cektahun;
use App\Kontrabon;
use App\Logskontrabon;
use App\TraceKontrabon;
use App\Trackingkontrabon;
use Illuminate\Http\Request;
use App\Http\Global_function;
use App\loginvoice;
use Symfony\Component\HttpFoundation\Response;

class AcckontrabonController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // abort_if(Gate::denies('menu_acc_CB'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        // $data = Kontrabon::where('status',2)->get();
        $data = Kontrabon::with(['trace_kontrabon' => function($query){
            $query->select('id','id_divisi','id_kontrabon');
        }])
        ->whereHas('trace_kontrabon', function($q){
            $q->where('id_divisi',Auth::User()->id_divisi);
        })->where('status',2)->distinct()->get();
        return view('kontrabon.acc', compact('data'));
    }

    public function direct()
    {
        // abort_if(Gate::denies('menu_acc_CB'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = Kontrabon::with(['trace_kontrabon' => function($query){
            $query->select('id','id_divisi','id_kontrabon');
        }])
        ->whereHas('trace_kontrabon', function($q){
            $q->where('id_divisi',Auth::User()->id_divisi);
        })->where('status',4)->distinct()->get();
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
        
        #$tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
        $cek = Kontrabon::find($request->id);
        $status = '3';
        $request->request->add(['status' => $status]);
        $logskontrabon = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'Di acc oleh Manager',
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

    public function tolak(Request $request)
    {
        abort_if(Gate::denies('menu_acc_CB'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $cek = Kontrabon::find($request->id);
        $status = '1';
        $request->request->add(['status' => $status]);
        $logskontrabon = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => $request->alasan,', by Manaager',
            'id_divisi' => $cek->id_divisi
        );

        $trackingkontrabon = array(
            'id_kontrabon' => $request->id,
            'deskripsi' => 'No Kontrabon '.$cek->no_kontrabon.' Telah di Tolak dengan alasan '.$request->alasan,
            'divisi' => Auth::User()->id_divisi,
            'status' => 7);

        \DB::beginTransaction();
        try {
            $data = $cek->update($request->all());
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($logskontrabon);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $status = 'Tolak';
        $msg = 'Kontrabon';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function accdirektur(Request $request)
    {
        abort_if(Gate::denies('acc_direktur'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $cek = Kontrabon::find($request->id);
        $status = 4;
        $request->request->add(['status' => $status]);
        $logskontrabon = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'Meminta Acc Direktur',
            'id_divisi' => $cek->id_divisi
        );

        $trackingkontrabon = array(
            'id_kontrabon' => $request->id,
            'deskripsi' => 'No Kontrabon '.$cek->no_kontrabon.' meminta acc Direktur',
            'divisi' => Auth::User()->id_divisi,
            'status' => 1);

        \DB::beginTransaction();
        try {
            $data = $cek->update($request->all());
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($logskontrabon);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $status = 'minta Acc Direktur';
        $msg = 'Kontrabon';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function terimadirektur(Request $request)
    {
        abort_if(Gate::denies('acc_direktur'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->flag == 2) {
            $status = 3;
            $deskripsilogscb = 'Kontrabon di Tolak Direktur';
            $deskripsitrackingcb = 'telah di Tolak Direktur';
            $statustracking = 7;
        }else{
            $status = 5;
            $deskripsilogscb = 'Kontrabon di Acc Direktur';
            $deskripsitrackingcb = 'telah di acc Direktur';
            $statustracking = 2;
        }
        $cek = Kontrabon::find($request->id_terima);
        $request->request->add(['status' => $status]);
        $logskontrabon = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => $deskripsilogscb,
            'id_divisi' => $cek->id_divisi
        );

        $trackingkontrabon = array(
            'id_kontrabon' => $request->id_terima,
            'deskripsi' => 'No Kontrabon '.$cek->no_kontrabon.' '.$deskripsitrackingcb,
            'divisi' => Auth::User()->id_divisi,
            'status' => $statustracking);

        \DB::beginTransaction();
        try {
            $data = $cek->update($request->all());
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($logskontrabon);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        if ($request->flag == 2) {
            $status = 'Tolak Direktur';
        }else{
            $status = 'Acc Direktur';
        }
        $msg = 'Kontrabon';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }
}
