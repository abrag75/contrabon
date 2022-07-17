<?php

namespace App\Http\Controllers;

use App\Divisi;
use App\Http\Global_function;
use App\Kontrabon;
use App\Logskontrabon;
use App\TraceKontrabon;
use App\Trackingkontrabon;
use App\cektahun;
use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KontrabonController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort_if(Gate::denies('menu_kontrabon'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $jenis = collect(['RM' => 'Ekpedisi','supplier' => 'Supplier', 'po' => 'Po Manual'])->prepend('Pilih Jenis');
        $jenisupdate = $jenis;

        \DB::EnableQuerylog();
        if (Auth::User()->isadmin == 1) {
            $data = Kontrabon::all();
        }else{
            $data = Kontrabon::select('kontrabon.*')->leftjoin("trace_kontrabon","trace_kontrabon.id_kontrabon","=","kontrabon.id")->where('trace_kontrabon.id_divisi',Auth::User()->id_divisi)
            ->distinct()->get();
        }
        $divisi = Divisi::all()->except(Auth::User()->divisi->id);
        $divisiany = $divisi;
        $cekdivisi = Divisi::where('id', Auth::User()->divisi->id)->first();
        return view('kontrabon.index',compact('jenis','data','jenisupdate','divisi','cekdivisi','divisiany'));
    }

    public function status($status)
    {
        abort_if(Gate::denies('menu_kontrabon'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $jenis = collect(['RM' => 'Ekpedisi','supplier' => 'Supplier', 'po' => 'Po Manual'])->prepend('Pilih Jenis');
        $jenisupdate = $jenis;

        \DB::EnableQuerylog();
        if (Auth::User()->isadmin == 1) {
            if ($status == 'proses') {
                $data = Kontrabon::where('status',"<",6)->get();
            }else{
                $data = Kontrabon::where('status',6)->get();
            }
        }else{
            $data = Kontrabon::select('kontrabon.*')->leftjoin("trace_kontrabon","trace_kontrabon.id_kontrabon","=","kontrabon.id")->where('trace_kontrabon.id_divisi',Auth::User()->id_divisi);
            if ($status == 'proses') {
                $data->where('kontrabon.status',"<",6);
            }else{
                $data->where('kontrabon.status',6);
            }
            $data = $data->distinct()->get();
        }
        $divisi = Divisi::all()->except(Auth::User()->divisi->id);
        $divisiany = $divisi;
        $cekdivisi = Divisi::where('id', Auth::User()->divisi->id)->first();
        return view('kontrabon.index',compact('jenis','data','jenisupdate','divisi','cekdivisi','divisiany'));
    }

    public function complete()
    {
        abort_if(Gate::denies('menu_CB_komplit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = Kontrabon::select('kontrabon.*')->leftjoin("trace_kontrabon","trace_kontrabon.id_kontrabon","=","kontrabon.id")->where('trace_kontrabon.id_divisi',Auth::User()->id_divisi)->where('kontrabon.status','=','6')->distinct()->get();
        
        return view('kontrabon.complete',compact('data'));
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
        abort_if(Gate::denies('tambah_contrabon'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $cek = Kontrabon::all();
        if (count($cek) < 1) {
            $newyear = 0;
            $row = 1;
        }else{
            $cektahun = cektahun::where('tahun',date('Y'))->count();
            if ($cektahun < 1) {
                $newyear = 0;
                $row = 1;
            }else{
                $newyear = 1;
                $lastnumber = Kontrabon::whereRaw("date_format(created_at, '%Y%') = ".date('Y')."")->max('runningid');
                $row = $lastnumber+1;
            }
        }
        $no_kontrabon = 'CB'.date('Y').'-'.sprintf("%04s", $row);
        $status = 0;
        $tanggal = date('y-m-d H:i:s');
        $id_divisi = Auth::User()->id_divisi;
        if ($request->jenis == 'RM') {
            $document = '4';
        }elseif($request->jenis == 'supplier'){
            $document = '5';
        }elseif($request->jenis == 'po'){
            $document = '4';
        }
        $totaldocument = $document;
        #$totaldocument = isset($request->totaldocuments) ? count($request->totaldocuments) : 0;

        $request->request->add([
            'no_kontrabon' => $no_kontrabon,
            'runningid' => $row, 
            'status' => $status, 
            'tanggal' => $tanggal,
            'id_divisi' => $id_divisi,
            'totaldocument' => $totaldocument]);
        
        $jumlah_tagihan = str_replace(',', '', $request->jumlah_tagihan);
        $create_tgl = str_replace('/','-',$request->created_at);
        $created_at = ($request->created_at) ? date('Y-m-d H:i:s', strtotime($create_tgl)) : date('Y-m-d H:i:s');
        $request->request->add(['jumlah_tagihan' => $jumlah_tagihan,'created_at' => $created_at]);

        \DB::beginTransaction();
        try {
            $data = Kontrabon::create($request->all());
            if ($newyear < 1) {
                cektahun::create(['tahun' => date('Y')]);
            }
            $trackingkontrabon = array(
                'id_kontrabon' => $data->id,
                'deskripsi' => 'No Kontrabon '.$no_kontrabon.' Telah di buat',
                'divisi' => Auth::User()->id_divisi,
                'status' => 0);
            Trackingkontrabon::create($trackingkontrabon);
            $deskripsi = "kontrabon di buat";
            $request->request->add(['deskripsi' => $deskripsi]);
            Logskontrabon::create($request->all());
            $request->request->add(['id_kontrabon' => $data->id]);
            TraceKontrabon::create($request->only('id_kontrabon','id_divisi'));
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $msg = 'Kontrabon';
        $status = 'Dibuat';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        if ($data == true) {
            return redirect(url('/invoice/'.$data->id));
        }else{
            return back()->with($notif,$pesan);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Kontrabon  $kontrabon
     * @return \Illuminate\Http\Response
     */
    public function show(Kontrabon $kontrabon)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Kontrabon  $kontrabon
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        abort_if(Gate::denies('tambah_contrabon'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = Kontrabon::find($id);
        return response()->json($data);
    }

    public function edittanggal($id)
    {
        abort_if(Gate::denies('acc_manager'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = Kontrabon::find($id);
        $data = array(
            'id' => $data->id,
            'ket_tanggal_bayar' => $data->ket_tanggal_bayar);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Kontrabon  $kontrabon
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Kontrabon $kontrabon)
    {
        abort_if(Gate::denies('tambah_contrabon'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $jumlah_tagihan = str_replace(',', '', $request->jumlah_tagihan);
        $request->except(['_token']);
        $request->request->add(['jumlah_tagihan' => $jumlah_tagihan]);
        $cek = Kontrabon::find($request->id);
        \DB::beginTransaction();
        try {
            $data = $cek->update($request->all());
            $deskripsi = "kontrabon di edit";
            $request->request->add(['deskripsi' => $deskripsi,'no_kontrabon' => $cek->no_kontrabon,'id_divisi' => $cek->id_divisi]);
            Logskontrabon::create($request->except('id'));
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $msg = 'Kontrabon';
        $status = 'Update';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Kontrabon  $kontrabon
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('tambah_contrabon'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $cek = Kontrabon::find($id);
        if ($cek == null) {
            $data = false;
        }
        $inputlogs = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'Kontrabon di Hapus',
            'id_divisi' => $cek->id_divisi);
        \DB::beginTransaction();
        try {
            $data = $cek->delete();
            Logskontrabon::create($inputlogs);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }
        $status = 'Hapus';
        $msg = 'Kontrabon';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function requestacc($id)
    {
        abort_if(Gate::denies('acc_manager'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $cek = Kontrabon::find($id);
        $inputlogs = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'Meminta acc Manager',
            'id_divisi' => $cek->id_divisi);

        \DB::beginTransaction();
        try {
            $data = $cek->update(['status' => 2]);
            Logskontrabon::create($inputlogs);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $status = 'teruskan ke Manager Accounting';
        $msg = 'Kontrabon';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function selesai($id)
    {
        abort_if(Gate::denies('tambah_contrabon'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        $cek = Kontrabon::find($id);

        $inputlogs = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'Kontrabon Komplit',
            'id_divisi' => Auth::User()->id_divisi);

        $desctracking = 'No Kontrabon '.$cek->no_kontrabon.' telah di selesai';

        $trackingkontrabon = array(
            'id_kontrabon' => $id,
            'deskripsi' => $desctracking,
            'divisi' => Auth::User()->id_divisi,
            'status' => 6
        );

        \DB::beginTransaction();
        try {
            $data = $cek->update(['status' => 6]);
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($inputlogs);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        if ($data == true) {
            $status = 1;
        }else{
            $status = 1;
        }

        return response()->json($status);
    }

    public function redirect($id)
    {
        $cek = Kontrabon::find($id);
        $message = 'No Kontrabon '.$cek->no_kontrabon.' telah selesai';
        return redirect()->route('kontrabon.index')->with('success',$message);
    }

    public function search(Request $request)
    {
        $data = Kontrabon::where('no_kontrabon','like', '%'.$request->no.'%')->get();
        return response()->json($data);
    }

    public function addtanggalbayar(Request $request)
    {
        abort_if(Gate::denies('acc_manager'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $cek = Kontrabon::find($request->id_kontrabon);
        $inputlogs = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'Telah menambahkan tanggal pembayaran',
            'id_divisi' => $cek->id_divisi);
        $tanggalbayar = isset($request->tanggal_bayar) ? date('Y-m-d', strtotime($request->tanggal_bayar)) : null;
        $tanggalbayar2 = isset($request->tanggal_bayar2) ? date('Y-m-d', strtotime($request->tanggal_bayar2)) : null;
        $tanggalbayar3 = isset($request->tanggal_bayar3) ? date('Y-m-d', strtotime($request->tanggal_bayar3)) : null;
        $nominal = isset($request->nominal) ? str_replace(',', '', $request->nominal) : null;
        $nominal2 = isset($request->nominal2) ? str_replace(',', '', $request->nominal2) : null;
        $nominal3 = isset($request->nominal3) ? str_replace(',', '', $request->nominal3) : null;
        $request->request->add(['tanggal_bayar' => $tanggalbayar, 'nominal' => $nominal, 'tanggal_bayar2' => $tanggalbayar2, 'nominal2' => $nominal2, 'tanggal_bayar3' => $tanggalbayar3, 'nominal3' => $nominal3]);
        \DB::beginTransaction();
        try {
            $data = $cek->update($request->all(), $request->except('_token'));
            Logskontrabon::create($inputlogs);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $status = 'tambah tanggal pembayaran';
        $msg = 'Kontrabon';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function supliername(Request $request)
    {
        $name = $request->supplier;
        $data = Kontrabon::select('supplier')->where('supplier',"like", $name.'%')->get();
        $html = '';
        if (count($data) > 0) {
            $html .= '<ul class="list-group" id="list-suplier">';
            foreach ($data as $key => $value) {
                $html .= '<li class="pilihsuplier list-group-item" data-value = "'.$value->supplier.'">'.$value->supplier.'</li>';
            }
            $html .= '</ul>';
        }

        return response()->json(['html' => $html]);
    }
}
