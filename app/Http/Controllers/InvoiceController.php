<?php

namespace App\Http\Controllers;

use Image;
use App\Email;
use App\Media;
use App\Divisi;
use App\Invoice;
use App\Kontrabon;
use App\loginvoice;
use App\Logskontrabon;
use App\TraceKontrabon;
use App\Trackingkontrabon;
use App\Log_activityinvoice;
use Illuminate\Http\Request;
use App\Http\Global_function;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $kontrabon = Kontrabon::find($id);
        $invoice = Invoice::with(['kontrabon','loginvoice'])->where('id_kontrabon',$id);
        if (Auth::User()->isadmin == 1) {
            $data = $invoice->get();
        }else{
            $data = $invoice->whereHas('loginvoice', function($query) use ($id){
                $query->where('id_divisi',Auth::User()->divisi->id);
            })->get();

            // $data = $invoice->where('divisi_to',\Auth::User()->divisi->id)->get();
        }
        $divisilain = Divisi::all()->except(Auth::User()->divisi->id);

        return view('invoice.index',compact('data','kontrabon','divisilain'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        $kontrabon = Kontrabon::find($id);
        return view('invoice.create', compact('kontrabon'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        $cekinvoice = Invoice::where('id_kontrabon',$request->id_kontrabon)->where('no_invoice',$request->no_invoice)->get();
        if (count($cekinvoice) > 0) {
            $notif = 'failed';
            $pesan = 'No invoice '.$request->no_invoice.' di kontrabon ini sudah ada harap masukan no invoice yang berbeda';
            return back()->with($notif,$pesan);
        }
        $cek = Kontrabon::find($request->id_kontrabon);
        $logskontrabon = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'No Invoice '.$request->no_invoice.' berhasil di buat',
            'id_divisi' => $cek->id_divisi);
        $request->request->add(['status_invoice' => '0','divisi_from' => Auth::User()->id_divisi]);
        $tgl_formatfaktur = str_replace('/', '-', $request->tgl_faktur);
        $tgl_faktur = date('Y-m-d', strtotime($tgl_formatfaktur));
        $nominal_invoice = str_replace(',', '', $request->nominal_invoice);
        $request->request->add(['divisi_to' => Auth::User()->divisi->id, 'status_invoice' => 2, 'tgl_faktur' => $tgl_faktur, 'nominal_invoice' => $nominal_invoice]);

        if (isset($request->invoice_upload_name)) {
            $request->request->add(['invoice_upload' => '1']);
        }
        if (isset($request->pajak_upload_name)) {
            $request->request->add(['pajak_upload' => '1']);
        }
        if (isset($request->surat_jalan_merah_upload_name)) {
            $request->request->add(['surat_jalan_merah_upload' => '1']);
        }
        if ($request->surat_jalan_hijau_upload_name) {
            $request->request->add(['surat_jalan_hijau_upload' => '1']);
        }
        if (isset($request->copy_po_upload_name)) {
            $request->request->add(['copy_po_upload' => '1']);
        }
        if (isset($request->surat_jalan_asli_upload_name)) {
            $request->request->add(['surat_jalan_asli_upload' => '1']);
        }
        if (isset($request->btb_upload_name)) {
            $request->request->add(['btb_upload' => '1']);
        }
        if (isset($request->copy_po_manual_upload_name)) {
            $request->request->add(['copy_po_manual_upload' => '1']);
        }
        if (isset($request->tanda_terima_upload_name)) {
            $request->request->add(['tanda_terima_upload' => '1']);
        }

        \DB::beginTransaction();
        try {
            $data = Invoice::create($request->all());
            if (isset($request->invoice_upload_name)) {
                $invoice = Media::whereIn('invoice_upload',$request->invoice_upload_name)->where('id_kontrabon',$request->id_kontrabon)->update(['id_invoice' => $data->id]);
            }
            if (isset($request->pajak_upload_name)) {
                $pajak = Media::whereIn('pajak_upload',$request->pajak_upload_name)->where('id_kontrabon',$request->id_kontrabon)->update(['id_invoice' => $data->id]);
            }
            if (isset($request->surat_jalan_merah_upload_name)) {
                $suratjalanmerah = Media::whereIn('surat_jalan_merah_upload',$request->surat_jalan_merah_upload_name)->where('id_kontrabon',$request->id_kontrabon)->update(['id_invoice' => $data->id]);
            }
            if (isset($request->surat_jalan_hijau_upload_name)) {
                $suratjalanhijau = Media::whereIn('surat_jalan_hijau_upload',$request->surat_jalan_hijau_upload_name)->where('id_kontrabon',$request->id_kontrabon)->update(['id_invoice' => $data->id]);
            }
            if (isset($request->copy_po_upload_name)) {
                $copypo = Media::whereIn('copy_po_upload',$request->copy_po_upload_name)->where('id_kontrabon',$request->id_kontrabon)->update(['id_invoice' => $data->id]);
            }
            if (isset($request->surat_jalan_asli_upload_name)) {
                $suratjalanasli = Media::whereIn('surat_jalan_asli_upload',$request->surat_jalan_asli_upload_name)->where('id_kontrabon',$request->id_kontrabon)->update(['id_invoice' => $data->id]);
            }
            if (isset($request->btb_upload_name)) {
                $btb = Media::whereIn('btb_hijau_upload',$request->btb_upload_name)->where('id_kontrabon',$request->id_kontrabon)->update(['id_invoice' => $data->id]);
            }
            if (isset($request->copy_po_manual_upload_name)) {
                $copypomanual = Media::whereIn('copy_po_manual_upload',$request->copy_po_manual_upload_name)->where('id_kontrabon',$request->id_kontrabon)->update(['id_invoice' => $data->id]);
            }
            if (isset($request->tanda_terima_upload_name)) {
                $tandaterima = Media::whereIn('tanda_terima_upload',$request->tanda_terima_upload_name)->where('id_kontrabon',$request->id_kontrabon)->update(['id_invoice' => $data->id]);
            }
            $medianull = Media::whereNull('id_invoice')->get();
            if (count($medianull) > 0) {
                Media::whereNull('id_invoice')->delete();
            }
            Logskontrabon::create($logskontrabon);
            $loginvoice = array(
                'id_invoice' => $data->id,
                'id_divisi' => Auth::User()->divisi->id);
            loginvoice::create($loginvoice);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }
        $status = 'Buat';
        $msg = 'Invoice';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return redirect('invoice'.'/'.$request->id_kontrabon)->with($notif,$pesan);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function show(Invoice $invoice)
    {
        return view('invoice.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Invoice::with('kontrabon')->where('id',$id)->first();
        return view('invoice.update', compact('data'));
        #return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Invoice $invoice)
    {
        $cek = Invoice::find($request->id);
        // $request->except('_token','invoice_upload','pajak_upload','surat_jalan_merah_upload','surat_jalan_hijau_upload','copy_po_upload','surat_jalan_asli_upload','btb_hijau_upload','copy_po_manual_upload','tanda_terima_upload');
        $tgl_formatfaktur = str_replace('/', '-', $request->tgl_faktur);

        $tgl_faktur = date('Y-m-d', strtotime($tgl_formatfaktur));

        $nominal_invoice = str_replace(',', '', $request->nominal_invoice);

        $request->request->add(['tgl_faktur' => $tgl_faktur, 'nominal_invoice' => $nominal_invoice]);

        $input = $request->only(['id','no_invoice','nominal_invoice']);

        $logskontrabon = array(
            'no_kontrabon' => $cek->kontrabon->no_kontrabon,
            'deskripsi' => 'No Invoice '.$request->no_invoice.' berhasil di edit',
            'id_divisi' => $cek->kontrabon->id_divisi);

        \DB::beginTransaction();
        try {
            $data = $cek->update($input);
            $medianull = Media::whereNull('id_invoice')->get();
            if (count($medianull) > 0) {
                Media::whereNull('id_invoice')->delete();
            }
            Logskontrabon::create($logskontrabon);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }
        $status = 'Edit';
        $msg = 'Invoice';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return redirect()->route('invoice',$cek->id_kontrabon)->with($notif,$pesan);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $cek = Invoice::find($id);
        $logskontrabon = array(
                    'no_kontrabon' => $cek->kontrabon->no_kontrabon,
                    'deskripsi' => 'No Invoice '.$cek->no_invoice.' berhasil di hapus',
                    'id_divisi' => $cek->kontrabon->id_divisi);
        \DB::beginTransaction();
        try {
            $data = $cek->delete();
            Logskontrabon::create($logskontrabon);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }
        if ($data == true) {
            if ($cek->invoice_upload != null) {
                $folder = public_path('file/invoice/');
                unlink($folder.$cek->invoice_upload);
            }
            if ($cek->pajak_upload != null) {
                $folder = public_path('file/pajak/');
                unlink($folder.$cek->pajak_upload);
            }
            if ($cek->surat_jalan_merah_upload != null) {
                $folder = public_path('file/surat_jalan/');
                unlink($folder.$cek->surat_jalan_merah_upload);
            }
            if ($cek->surat_jalan_hijau_upload != null) {
                $folder = public_path('file/surat_jalan/');
                unlink($folder.$cek->surat_jalan_hijau_upload);
            }
            if ($cek->surat_jalan_asli_upload != null) {
                $folder = public_path('file/surat_jalan/');
                unlink($folder.$cek->surat_jalan_asli_upload);
            }
            if ($cek->copy_po_upload != null) {
                $folder = public_path('file/copy_po/');
                unlink($folder.$cek->copy_po_upload);
            }
            if ($cek->copy_po_manual_upload != null) {
                $folder = public_path('file/copy_po/');
                unlink($folder.$cek->copy_po_manual_upload);
            }
            if ($cek->btb_upload != null) {
                $folder = public_path('file/btb/');
                unlink($folder.$cek->btb_upload);
            }
            if ($cek->tanda_terima_upload != null) {
                $folder = public_path('file/tanda_terima/');
                unlink($folder.$cek->tanda_terima_upload);
            }
        }
        $status = 'Hapus';
        $msg = 'Invoice';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function data(Request $request)
    {
        $data = Invoice::where('id_kontrabon',$request->id)->where('divisi_from',Auth::User()->id_divisi)->where('status_invoice',2)->get();
        return response()->json($data);
    }

    public function datainvoice(Request $request)
    {
        $invoice = Invoice::with(['kontrabon','loginvoice'])->where('id_kontrabon',$request->id)->where('flag_split',0);
        if (\Auth::User()->isadmin == 1) {
            $data = $invoice->get();
        }else{
            $data = $invoice->whereHas('loginvoice', function($query) use ($request){
                $query->where('id_divisi',\Auth::User()->divisi->id);
            })->get();
        }
        return response()->json($data);
    }

    public function teruskan(Request $request)
    {
        $divisi_from = Auth::User()->id_divisi;
        $tgl_from = date('Y-m-d H:i:s');
        $divisi_to = $request->divisi;
        $status = '1';
        $request->request->add(['divisi_from' => $divisi_from, 'tgl_from' => $tgl_from, 'divisi_to' => $divisi_to, 'status_invoice' => $status]);
        $requestall = $request->only('divisi_from','tgl_from','divisi_to','status_invoice');
        $namedivisi_from = Divisi::find($divisi_from);
        $namedivisi_to = Divisi::find($divisi_to);
        $arraykontrabon = array();
        if ($request->pilih_invoice == "all") {
             $cek = Invoice::with('kontrabon')->where('id_kontrabon',$request->id_kontrabon)->where('divisi_from',Auth::User()->id_divisi)->where('status_invoice',2);
             $cekkontrabon = $cek;
             $id_invoice = array(); 
             foreach ($cekkontrabon->get() as $key => $valueid) {
                 $id_invoice[] .= $valueid->id;
             }
        }else{
             $cek = Invoice::with('kontrabon')->whereIn('id',$request->no_invoice);
             $id_invoice = $request->no_invoice;
        }
        $info = $cek->get();
        if (count($info) > 1) {
            $some = 'beberapa';
        }else{
            $some = 'satu';
        }
        foreach ($info as $key => $value) {
            $arraykontrabon[] .= $value->no_invoice;
        }
        $desctracking = count($arraykontrabon).' Invoice telah di teruskan ke divisi '.$namedivisi_to->divisi.' dengan rincian no invoice '.implode(',', $arraykontrabon);

        $logskontrabon = array(
            'no_kontrabon' => $info[0]->kontrabon->no_kontrabon,
            'deskripsi' => 'No kontrabon '.$info[0]->kontrabon->no_kontrabon.' dengan '.$some.' invoice sudah di teruskan dari '.$namedivisi_from->divisi.' ke '.$namedivisi_to->divisi,
            'id_divisi' => $divisi_from);

        $trackingkontrabon = array(
            'id_kontrabon' => $request->id_kontrabon,
            'deskripsi' => $desctracking,
            'divisi' => Auth::User()->id_divisi,
            'status' => 3
        );

        $invoice = Invoice::where('id_kontrabon',$request->id_kontrabon)->get();
        $messageemail = array();
        $noinvoice = array();
        $messageemail[] .='No kontrabon '.$info[0]->kontrabon->no_kontrabon.' dengan '.count($invoice).' invoice telah selesai, dengan no invoice <br>';
        foreach ($invoice as $key => $value) {
             $messageemail[] .= $value->no_invoice.'<br>';
        }

        $inputemail = array(
            'email' => \Auth::User()->email,
            'id_kontrabon' => $request->id_kontrabon,
            'pesan' => implode('', $messageemail),
            'status' => 0);

        $cekemail = Email::where('id_kontrabon',$request->id_kontrabon)->where('email',\Auth::User()->email)->first();

        $cekstatuscb = Kontrabon::find($request->id_kontrabon)->status;
        
        $cekloginvoice = loginvoice::whereRaw('id_invoice in ('.implode(',',$id_invoice).') and id_divisi = '.$divisi_to)->count();

        \DB::beginTransaction();
        try {
            $data = $cek->update($requestall);
            if ($cekstatuscb < 1) {
                Kontrabon::find($request->id_kontrabon)->update(['status' => 1]);
            }
            if ($cekloginvoice < 1) {
                foreach ($id_invoice as $key => $value) {
                    loginvoice::create([
                        'id_invoice' => $value,
                        'id_divisi' => $divisi_to]);
                }
            }

            foreach ($id_invoice as $k => $row) {
                Log_activityinvoice::create([
                    'id_kontrabon' => $request->id_kontrabon,
                    'id_invoice' => $row,
                    'from' => $divisi_from,
                    'to' => $divisi_to]);
            }
            
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($logskontrabon);
            $request->request->add(['id_divisi' => $divisi_to]);
            TraceKontrabon::create($request->only('id_kontrabon','id_divisi'));
            if ($cekemail == null) {
                Email::create($inputemail);
            }
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }
        $status = 'Teruskan';
        $msg = 'Kontrabon';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function teruskananykontrabon(Request $request)
    {
        $divisi_from = Auth::User()->id_divisi;
        $tgl_from = date('Y-m-d H:i:s');
        $divisi_to = $request->divisi;
        $status = '1';
        $request->request->add(['divisi_from' => $divisi_from, 'tgl_from' => $tgl_from, 'divisi_to' => $divisi_to, 'status_invoice' => $status]);
        $requestall = $request->only('divisi_from','tgl_from','divisi_to','status_invoice');
        $namedivisi_from = Divisi::find($divisi_from);
        $namedivisi_to = Divisi::find($divisi_to);
        $idkontrabon = explode(",",$request->id_kontrabon);
        foreach ($idkontrabon as $k => $kontrabonid) {
            if(is_numeric($kontrabonid)){
                $cek = Invoice::with('kontrabon')->where('id_kontrabon',$kontrabonid)->where('divisi_from',Auth::User()->id_divisi)->where('status_invoice',2);
                $cekkontrabon = $cek;
                $id_invoice = array(); 
                foreach ($cekkontrabon->get() as $key => $valueid) {
                    $id_invoice[] .= $valueid->id;
                }
                $info = $cek->get();
                if (count($info) > 1) {
                    $some = 'beberapa';
                }else{
                    $some = 'satu';
                }

                $arraykontrabon = array();
            
                foreach ($info as $key => $value) {
                    $arraykontrabon[] .= $value->no_invoice;
                }
                $desctracking = count($arraykontrabon).' Invoice telah di teruskan ke divisi '.$namedivisi_to->divisi.' dengan rincian no invoice '.implode(',', $arraykontrabon);

                $logskontrabon = array(
                    'no_kontrabon' => $info[0]->kontrabon->no_kontrabon,
                    'deskripsi' => 'No kontrabon '.$info[0]->kontrabon->no_kontrabon.' dengan '.$some.' invoice sudah di teruskan dari '.$namedivisi_from->divisi.' ke '.$namedivisi_to->divisi,
                    'id_divisi' => $divisi_from
                );

                $trackingkontrabon = array(
                    'id_kontrabon' => $kontrabonid,
                    'deskripsi' => $desctracking,
                    'divisi' => Auth::User()->id_divisi,
                    'status' => 3
                );

                $invoice = Invoice::where('id_kontrabon',$kontrabonid)->get();
                $messageemail = array();
                $noinvoice = array();
                $messageemail[] .='No kontrabon '.$info[0]->kontrabon->no_kontrabon.' dengan '.count($invoice).' invoice telah selesai, dengan no invoice <br>';
                foreach ($invoice as $key => $value) {
                    $messageemail[] .= $value->no_invoice.'<br>';
                }

                $inputemail = array(
                    'email' => \Auth::User()->email,
                    'id_kontrabon' => $kontrabonid,
                    'pesan' => implode('', $messageemail),
                    'status' => 0);

                $cekemail = Email::where('id_kontrabon',$kontrabonid)->where('email',\Auth::User()->email)->first();

                $cekstatuscb = Kontrabon::find($kontrabonid)->status;
            
                $cekloginvoice = loginvoice::whereRaw('id_invoice in ('.implode(',',$id_invoice).') and id_divisi = '.$divisi_to)->count();

                \DB::beginTransaction();
                try {
                    $data = $cek->update($requestall);
                    if ($cekstatuscb < 1) {
                        Kontrabon::find($kontrabonid)->update(['status' => 1]);
                    }
                    if ($cekloginvoice < 1) {
                        foreach ($id_invoice as $key => $value) {
                            loginvoice::create([
                                'id_invoice' => $value,
                                'id_divisi' => $divisi_to]);
                        }
                    }

                    foreach ($id_invoice as $k => $row) {
                        Log_activityinvoice::create([
                            'id_kontrabon' => $kontrabonid,
                            'id_invoice' => $row,
                            'from' => $divisi_from,
                            'to' => $divisi_to]);
                    }
                    
                    Trackingkontrabon::create($trackingkontrabon);
                    Logskontrabon::create($logskontrabon);
                    $request->request->add(['id_kontrabon' => $kontrabonid, 'id_divisi' => $divisi_to]);
                    TraceKontrabon::create($request->only('id_kontrabon','id_divisi'));
                    if ($cekemail == null) {
                        Email::create($inputemail);
                    }
                    \DB::commit();
                } catch (\Exception $e) {
                    \DB::rollback();
                    $data = false;
                    $status = 'Teruskan';
                    $msg = 'Kontrabon';
                    $message = Global_function::notifikasi($data, $status, $msg);
                    $notif = $message['notif'];
                    $pesan = $message['pesan'];
                    return back()->with($notif,$pesan);
                }
            }else{
                $data = true;
            }
        }
        $data = true;
        $status = 'Teruskan';
        $msg = 'Kontrabon';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function terima(Request $request)
    {
        $cek = Invoice::where('id_kontrabon',$request->id)->where('divisi_to',Auth::User()->id_divisi)->where('status_invoice',1);
        $request->request->add([
            'divisi_from' => Auth::User()->id_divisi, 
            'tgl_to' => date('Y-m-d H:i:s'),
            'status_invoice' => '2']);
        $result = Invoice::with('kontrabon')->where('id_kontrabon',$request->id)->where('divisi_to',Auth::User()->id_divisi)->where('status_invoice',1)->get(); 
        $namedivisi_from = Divisi::find($result[0]->divisi_from);
        $namedivisi_to = Divisi::find($result[0]->divisi_to);
        if (count($result) > 1) {
            $some = 'beberapa';
        }else{
            $some = 'satu';
        }

        $arraykontrabon = array();

        foreach ($result as $key => $value) {
            $arraykontrabon[] .= $value->no_invoice;
        }

        $desctracking = count($arraykontrabon).' Invoice telah di terima dari divisi '.$namedivisi_from->divisi.' dengan rincian no invoice '.implode(',', $arraykontrabon);

        $logskontrabon = array(
            'no_kontrabon' => $result[0]->kontrabon->no_kontrabon,
            'deskripsi' => 'No kontrabon '.$result[0]->kontrabon->no_kontrabon.' dari divisi '.$namedivisi_from->divisi. ' telah di terima oleh divisi '.$namedivisi_to->divisi.' dengan '.$some.' Invoice',
            'id_divisi' => Auth::User()->id_divisi);

        $trackingkontrabon = array(
            'id_kontrabon' => $request->id,
            'deskripsi' => $desctracking,
            'divisi' => Auth::User()->id_divisi,
            'status' => 4
        );

        $invoice = Invoice::where('id_kontrabon',$request->id)->get();
        $messageemail = array();
        $noinvoice = array();
        $messageemail[] .='No kontrabon '.$result[0]->kontrabon->no_kontrabon.' dengan '.count($invoice).' invoice telah selesai, dengan no invoice <br>';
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
            $data = $cek->update($request->only('divisi_from','tgl_to','status_invoice'));
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($logskontrabon);
            TraceKontrabon::create(['id_kontrabon' => $request->id,'id_divisi' => Auth::User()->id_divisi]);
            if ($cekemail == null) {
                Email::create($inputemail);
            }
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        if ($data == true) {
            $status = '1';
        }else{
            $status = '0';
        }
        return response()->json($status);
    }

    public function reject(Request $request)
    {
        $cek = Invoice::where('id_kontrabon',$request->id)->where('divisi_to',Auth::User()->id_divisi)->where('status_invoice',1);
        $dari = $cek->first('divisi_from','divisi');
        $request->request->add([
            'divisi_to' => $dari->divisi_from,
            'tgl_to' => date('Y-m-d H:i:s'),
            'status_invoice' => '2']);
        
        $result = Invoice::with('kontrabon')->where('id_kontrabon',$request->id)->where('divisi_to',Auth::User()->id_divisi)->where('status_invoice',1)->get();
        $namedivisi_from = Divisi::find($result[0]->divisi_from);
        $namedivisi_to = Divisi::find($result[0]->divisi_to);
        if (count($result) > 1) {
            $some = 'beberapa';
        }else{
            $some = 'satu';
        }

        $arraykontrabon = array();

        foreach ($result as $key => $value) {
            $arraykontrabon[] .= $value->no_invoice;
        }

        $desctracking = count($arraykontrabon).' Invoice telah di tolak oleh divisi '.$namedivisi_to->divisi.' dengan rincian no invoice '.implode(',', $arraykontrabon).'dengan alasan '.$request->tolak;

        $logskontrabon = array(
            'no_kontrabon' => $result[0]->kontrabon->no_kontrabon,
            'deskripsi' => 'No kontrabon '.$result[0]->kontrabon->no_kontrabon.' dari divisi '.$namedivisi_from->divisi.' telah di tolak oleh divisi '.$namedivisi_to->divisi.' dengan '.$some.' Invoice',
            'id_divisi' => Auth::User()->id_divisi);

        $trackingkontrabon = array(
            'id_kontrabon' => $request->id,
            'deskripsi' => $desctracking,
            'divisi' => Auth::User()->id_divisi,
            'status' => 7
        );

        #$invoice = Invoice::where('id_kontrabon',$request->id)->get();
        #$messageemail = array();
        #$noinvoice = array();
        #$messageemail[] .='No kontrabon '.$result[0]->kontrabon->no_kontrabon.' dengan '.count($invoice).' invoice telah selesai, dengan no invoice <br>';
        #foreach ($invoice as $key => $value) {
        #     $messageemail[] .= $value->no_invoice.'<br>';
        #}

        #$inputemail = array(
        #    'email' => \Auth::User()->email,
        #    'id_kontrabon' => $request->id,
        #    'pesan' => implode('', $messageemail),
        #    'status' => 0);

        #$cekemail = Email::where('id_kontrabon',$request->id)->where('email',\Auth::User()->email)->first();

        \DB::beginTransaction();
        try {    
            $data = $cek->update($request->only('divisi_to','tgl_to','status_invoice'));
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($logskontrabon);
            TraceKontrabon::create(['id_kontrabon' => $request->id,'id_divisi' => Auth::User()->id_divisi]);
            #if ($cekemail == null) {
            #    Email::create($inputemail);
            #}
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $status = 'tolak';
        $msg = 'Invoice';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function bayar($id)
    {
        $cek = Invoice::with('kontrabon')->where('id',$id)->first();
        $logskontrabon = array(
            'no_kontrabon' => $cek->kontrabon->no_kontrabon,
            'deskripsi' => 'No kontrabon '.$cek->kontrabon->no_kontrabon.' telah di lakukan pembayaran',
            'id_divisi' => Auth::User()->id_divisi);

        $desctracking = 'No Invoice '.$cek->no_invoice.' telah di bayar';

        $trackingkontrabon = array(
            'id_kontrabon' => $cek->id_kontrabon,
            'deskripsi' => $desctracking,
            'divisi' => Auth::User()->id_divisi,
            'status' => 5
        );

        \DB::beginTransaction();
        try {
            $data = $cek->update(['status_bayar'=>'1', 'waktu_pembayaran' => date('Y-m-d')]);
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($logskontrabon);
            TraceKontrabon::create(['id_kontrabon' => $cek->id_kontrabon,'id_divisi' => Auth::User()->id_divisi]);
            \DB::commit();    
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $status = 'Bayar';
        $msg = 'Invoice';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function bayars(Request $request)
    {
        $datas = Invoice::with('kontrabon')->whereIn('id',$request->id);
        $cek = $datas->get();
        $logskontrabon = array();
        $trackingkontrabon = array();
        $tracekontrabon = array();

        if(!$cek->isEmpty()){
            foreach ($cek as $key => $value) {
                $logskontrabon[] = [
                    'no_kontrabon' => $value->kontrabon->no_kontrabon,
                    'deskripsi' => 'No kontrabon '.$value->kontrabon->no_kontrabon.' telah di lakukan pembayaran',
                    'id_divisi' => Auth::User()->id_divisi];

                $desctracking = 'No Invoice '.$value->no_invoice.' telah di bayar';

                $trackingkontrabon[] = [
                    'id_kontrabon' => $value->id_kontrabon,
                    'deskripsi' => $desctracking,
                    'divisi' => Auth::User()->id_divisi,
                    'status' => 5];

                $tracekontrabon[] = [
                    'id_kontrabon' => $value->id_kontrabon,
                    'id_divisi' => Auth::User()->id_divisi];
            }
        }

        \DB::beginTransaction();
        try {
            $data = $datas->update(['status_bayar'=>'1', 'waktu_pembayaran' => date('Y-m-d')]);
            Trackingkontrabon::insert($trackingkontrabon);
            Logskontrabon::insert($logskontrabon);
            TraceKontrabon::insert($tracekontrabon);
            \DB::commit();    
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $status = 'Bayar';
        $msg = 'Invoice';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function download($path, $id, $name)
    {
        if ($path == 'invoice') {
            $folder = public_path('file/invoice/');
            if (file_exists($folder.$name)) {
                return response()->download($folder.$name);
            }else{
                return back()->with('failed','file yang anda download tidak ada di server');
            }
        }
        if ($path == 'pajak') {
            $folder = public_path('file/pajak/');
            if (file_exists($folder.$name)) {
                return response()->download($folder.$name);
            }else{
                return back()->with('failed','file yang anda download tidak ada di server');
            }
        }
        if ($path == 'surat_jalan') {
            $folder = public_path('file/surat_jalan/');
            if (file_exists($folder.$name)) {
                return response()->download($folder.$name);
            }else{
                return back()->with('failed','file yang anda download tidak ada di server');
            }
        }
        if ($path == 'btb') {
            $folder = public_path('file/btb/');
            if (file_exists($folder.$name)) {
                return response()->download($folder.$name);
            }else{
                return back()->with('failed','file yang anda download tidak ada di server');
            }
        }
        if ($path == 'copy_po') {
            $folder = public_path('file/copy_po/');
            if (file_exists($folder.$name)) {
                return response()->download($folder.$name);
            }else{
                return back()->with('failed','file yang anda download tidak ada di server');
            }
        }

        if ($path == 'tanda_terima') {
            $folder = public_path('file/tanda_terima/');
            if (file_exists($folder.$name)) {
                return response()->download($folder.$name);
            }else{
                return back()->with('failed','file yang anda download tidak ada di server');
            }
        }
    }

    public function viewfile(Request $request)
    {
        if ($request->name == 'invoice') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('invoice_upload')->get();
        }elseif ($request->name == 'pajak') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('pajak_upload')->get();
        }elseif ($request->name == 'surat_jalan_merah') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('surat_jalan_merah_upload')->get();
        }elseif ($request->name == 'surat_jalan_hijau') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('surat_jalan_hijau_upload')->get();
        }elseif ($request->name == 'copy_po') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('copy_po_upload')->get();
        }elseif ($request->name == 'surat_jalan_asli') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('surat_jalan_asli_upload')->get();
        }elseif ($request->name == 'btb') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('btb_hijau_upload')->get();
        }elseif ($request->name == 'copy_po_manual') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('copy_po_manual_upload')->get();
        }elseif ($request->name == 'tanda_terima') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('tanda_terima_upload')->get();
        }

        return response()->json($data);
    }

    public function note(Request $request)
    {
        $kontrabon = Kontrabon::find($request->id);
        $logskontrabon = array(
            'no_kontrabon' => $kontrabon->no_kontrabon,
            'deskripsi' => 'note telah di tambahkan untuk kontrabon ini',
            'id_divisi' => Auth::User()->id_divisi);

        $desctracking = 'Menambahkan Note : '.$request->note;

        $trackingkontrabon = array(
            'id_kontrabon' => $kontrabon->id,
            'deskripsi' => $desctracking,
            'divisi' => Auth::User()->id_divisi,
            'status' => 8
        );

        DB::beginTransaction();
        try {
            $data = $kontrabon->update(['note' => $request->note]);
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($logskontrabon);
            TraceKontrabon::create(['id_kontrabon' => $kontrabon->id,'id_divisi' => Auth::User()->id_divisi]);
            DB::commit();    
        } catch (\Exception $e) {
            DB::rollback();
            $data = false;
        }

        $status = 'Simpan';
        $msg = 'Note';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }
}