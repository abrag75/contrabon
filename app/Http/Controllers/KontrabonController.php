<?php

namespace App\Http\Controllers;

use App\smis;
use App\Divisi;
use App\Invoice;
use App\cektahun;
use App\Companies;
use App\Distributor;
use App\Ekspedition;
use App\EmailVendor;
use App\Kontrabon;
use App\loginvoice;
use App\Logskontrabon;
use App\TraceKontrabon;
use App\Trackingkontrabon;
use Illuminate\Http\Request;
use App\Http\Global_function;
use App\Mail\SendEmailVendors;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class KontrabonController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('menu_kontrabon'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $jenis = collect(Kontrabon::JENIS)->prepend('Pilih Jenis');
        
        $jenisupdate = $jenis;

        if (Auth::User()->isadmin == 1) {
            $data = Kontrabon::with(['invoice','trace_kontrabon'])
            ->whereIn('status',['0','1','3','4','5'])
            ->orderby('id','DESC')
            ->get(
                ['id','no_kontrabon','tanggal','jenis','supplier','status','note','tanggal_bayar','tanggal_bayar2','tanggal_bayar3','nominal','nominal2','nominal3',
                'tanggal_lunas','remarks','created_at']);
            // $data = Kontrabon::orderby('id','DESC')->get();
        }else{
            $data = Kontrabon::select('kontrabon.*')->leftjoin("trace_kontrabon","trace_kontrabon.id_kontrabon","=","kontrabon.id")->where('trace_kontrabon.id_divisi',Auth::User()->id_divisi)
            ->whereIn('status',['0','1','3','4','5'])
            ->distinct()->orderby('id','DESC')->get(
                ['id','no_kontrabon','tanggal','jenis','supplier','status','note','tanggal_bayar','tanggal_bayar2','tanggal_bayar3','nominal','nominal2','nominal3',
                'tanggal_lunas','remarks','created_at']
            );
            // $data = Kontrabon::with(['invoice:id,divisi_from,status_invoice,flag_split,nominal_invoice','trace_kontrabon','additional'])
            // ->whereHas('trace_kontrabon', function($query){
            //     $query->where('trace_kontrabon.id_divisi',Auth::User()->id_divisi);
            // })
            // ->whereIn('status',['0','1','3','4','5'])
            // ->orderby('id','DESC')
            // ->get(
            //     ['id','no_kontrabon','tanggal','jenis','supplier','status','note','tanggal_bayar','tanggal_bayar2','tanggal_bayar3','nominal','nominal2','nominal3',
            //     'tanggal_lunas','remarks','created_at']);
        }

        $divisi = Divisi::all()->except(Auth::User()->divisi->id);
        $divisiany = $divisi;
        $namadivisi = Divisi::all('divisi','id');
        $cekdivisi = Divisi::where('id', Auth::User()->divisi->id)->first();
        
        return view('kontrabon.index',compact('jenis','data','jenisupdate','divisi','cekdivisi','divisiany','namadivisi'));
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

    public function complete(Request $request)
    {   
        $title = 'complete';
        $url = route('kontrabon.complete');
        if ($request->ajax()) {
            $data = Kontrabon::with(['trace_kontrabon' => function($query){
                $query->select('id','id_divisi','id_kontrabon');
            },'invoice','smis'])
            ->whereHas('trace_kontrabon', function($q){
                $q->where('id_divisi',Auth::User()->id_divisi);
            })->where('status',6)->distinct()->get([
                'id','no_kontrabon','tanggal','jenis','supplier','jumlah_tagihan','tanggal_bayar',
                'nominal','tanggal_bayar2','nominal2','tanggal_bayar3','nominal3','status','note',
                'created_at','tanggal_lunas']);
            
            $table = DataTables::of($data);

            $table->addColumn('kontrabon', function($row){
                return $row->no_kontrabon;
            });

            $table->addColumn('tanggal', function($row){
                return date('d/m/Y', strtotime($row->tanggal));
            });

            $table->addColumn('jenis_supplier', function($row){
                $jenis = [
                    'RM'        => 'Expedisi',
                    'supplier'  => 'Supplier',
                    'po'        => 'PO Manual'
                ];
                return isset($jenis[$row->jenis]) ? $jenis[$row->jenis] : '';
            });

            $table->addColumn('nama_supplier', function($row){
                return $row->supplier;
            });

            $table->addColumn('jumlah_tagihan', function($row){
                return number_format($row->invoice->where('flag_split',0)->sum('nominal_invoice'));
            });

            $table->addColumn('tanggal_bayar', function($row){
                $tanggalbayar = null;
                $nominal = null;
                if($row->tanggal_bayar != null) {
                    $tanggalbayar = date('d/m/Y', strtotime($row->tanggal_bayar));
                    $nominal = '('.number_format($row->nominal).')';
                }
                if($row->tanggal_bayar2 != null) {
                    $tanggalbayar = date('d/m/Y', strtotime($row->tanggal_bayar2));
                    $nominal = '('.number_format($row->nominal2).')';
                }
                if($row->tanggal_bayar3 != null) {
                    $tanggalbayar = date('d/m/Y', strtotime($row->tanggal_bayar3));
                    $nominal = '('.number_format($row->nominal3).')';
                }
                return $tanggalbayar.' '.$nominal;
            });

            $table->addColumn('tanggal_lunas', function($row){
                return date('d/m/Y', strtotime($row->tanggal_lunas));
            });

            $table->addColumn('note', function($row){
                $kata = substr($row->note,0,25);
                if(strlen($row->note) > 25) {
                    $btn = '<a href="javascript:void(0)" class="detailnote" data-id="'.$row->id.'" data-note = "'.$row->note.'">'.$kata.'.....</a>';
                }else{
                    $btn = '<a href="javascript:void(0)" class="detailnote" data-id="'.$row->id.'" data-note ="'.$row->note.'" >'.$row->note.'</a>';
                }
                return $btn;
            });

            $table->addColumn('idsmis', function($row){
                $smis = [];
                if(count($row->smis) > 0) {
                    foreach ($row->smis as $item) {
                        $smis[] = $item->idsmis;
                    }
                }

                return implode(', ',$smis);
            });

            $table->addColumn('invoice', function($row){
                $invoice = [];
                if(count($row->invoice) > 0) {
                    foreach ($row->invoice as $item) {
                        $invoice[] = $item->no_invoice;
                    }
                }

                return implode(', ',$invoice);
            });

            $table->addColumn('action', function($row){
                $btn  = '<div class="btn-group ">';
                $btn .='<a href="'.route('invoice', $row->id).'" class="btn btn-sm btn-info mr-1"><span>Invoice</span></a>';
                $btn .='<button data-href="'.route('kontrabon.resend', $row->id).'" class="btn btn-sm btn-success resend"><span>Resend</span></button>';
                $btn .='</div>';
                return $btn;
            });

            $table->rawColumns(['note','action']);

            return $table->make(true);
        }

        return view('kontrabon.complete',compact('title', 'url'));
    }

    public function cancelled(Request $request)
    {
        // abort_if(Gate::denies('menu_CB_komplit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $title = 'Batal';

        // $data = Kontrabon::with(['trace_kontrabon' => function($query){
        //     $query->select('id','id_divisi','id_kontrabon');
        // }])
        // ->whereHas('trace_kontrabon', function($q){
        //     $q->where('id_divisi',Auth::User()->id_divisi);
        // })->where('status',10)->distinct()->get(['id','no_kontrabon','tanggal','jenis','supplier','jumlah_tagihan','tanggal_bayar','tanggal_bayar2','nominal2','tanggal_bayar3','nominal3','status','note','created_at']);
        $url = route('kontrabon.cancelled');
        if ($request->ajax()) {
            $data = Kontrabon::with(['trace_kontrabon' => function($query){
                $query->select('id','id_divisi','id_kontrabon');
            },'invoice','smis'])
            ->whereHas('trace_kontrabon', function($q){
                $q->where('id_divisi',Auth::User()->id_divisi);
            })->where('status',10)->distinct()->get([
                'id','no_kontrabon','tanggal','jenis','supplier','jumlah_tagihan','tanggal_bayar',
                'nominal','tanggal_bayar2','nominal2','tanggal_bayar3','nominal3','status','note',
                'created_at','tanggal_lunas']);
            
            $table = DataTables::of($data);

            $table->addColumn('kontrabon', function($row){
                return $row->no_kontrabon;
            });

            $table->addColumn('tanggal', function($row){
                return date('d/m/Y', strtotime($row->tanggal));
            });

            $table->addColumn('jenis_supplier', function($row){
                $jenis = [
                    'RM'        => 'Expedisi',
                    'supplier'  => 'Supplier',
                    'po'        => 'PO Manual'
                ];
                return isset($jenis[$row->jenis]) ? $jenis[$row->jenis] : '';
            });

            $table->addColumn('nama_supplier', function($row){
                return $row->supplier;
            });

            $table->addColumn('jumlah_tagihan', function($row){
                return number_format($row->invoice->where('flag_split',0)->sum('nominal_invoice'));
            });

            $table->addColumn('tanggal_bayar', function($row){
                $tanggalbayar = null;
                $nominal = null;
                if($row->tanggal_bayar != null) {
                    $tanggalbayar = date('d/m/Y', strtotime($row->tanggal_bayar));
                    $nominal = '('.number_format($row->nominal).')';
                }
                if($row->tanggal_bayar2 != null) {
                    $tanggalbayar = date('d/m/Y', strtotime($row->tanggal_bayar2));
                    $nominal = '('.number_format($row->nominal2).')';
                }
                if($row->tanggal_bayar3 != null) {
                    $tanggalbayar = date('d/m/Y', strtotime($row->tanggal_bayar3));
                    $nominal = '('.number_format($row->nominal3).')';
                }
                return $tanggalbayar.' '.$nominal;
            });

            $table->addColumn('tanggal_lunas', function($row){
                return date('d/m/Y', strtotime($row->tanggal_lunas));
            });

            $table->addColumn('note', function($row){
                $kata = substr($row->note,0,25);
                if(strlen($row->note) > 25) {
                    $btn = '<a href="javascript:void(0)" class="detailnote" data-id="'.$row->id.'" data-note = "'.$row->note.'">'.$kata.'.....</a>';
                }else{
                    $btn = '<a href="javascript:void(0)" class="detailnote" data-id="'.$row->id.'" data-note ="'.$row->note.'" >'.$row->note.'</a>';
                }
                return $btn;
            });

            $table->addColumn('idsmis', function($row){
                $smis = [];
                if(count($row->smis) > 0) {
                    foreach ($row->smis as $item) {
                        $smis[] = $item->idsmis;
                    }
                }

                return implode(', ',$smis);
            });

            $table->addColumn('invoice', function($row){
                $invoice = [];
                if(count($row->invoice) > 0) {
                    foreach ($row->invoice as $item) {
                        $invoice[] = $item->no_invoice;
                    }
                }

                return implode(', ',$invoice);
            });

            $table->addColumn('action', function($row){
                $btn  = '<div class="btn-group ">';
                $btn .='<a href="'.route('invoice', $row->id).'" class="btn btn-sm btn-info mr-1"><span>Invoice</span></a>';
                $btn .='<button data-href="'.route('kontrabon.resend', $row->id).'" class="btn btn-sm btn-success resend"><span>Resend</span></button>';
                $btn .='</div>';
                return $btn;
            });

            $table->rawColumns(['note','action']);

            return $table->make(true);
        }

        return view('kontrabon.complete',compact('title', 'url'));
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
                $lastnumber = Kontrabon::whereRaw("date_format(tanggal, '%Y') = ".date('Y')."")->max('runningid');
                $row = $lastnumber+1;
            }
        }
        $no_kontrabon = 'CB'.date('Y').'-'.sprintf("%04s", $row);
        if ($request->jenis == 'exim') {
            $status = 5;
        }else{
            $status = 0;
        }
        $tanggal = date('y-m-d H:i:s');
        $id_divisi = Auth::User()->id_divisi;
        if ($request->jenis == 'RM') {
            $document = '4';
        }elseif($request->jenis == 'supplier'){
            $document = '5';
        }elseif($request->jenis == 'po'){
            $document = '4';
        }elseif($request->jenis == 'exim'){
            $document = '0';
        }
        $totaldocument = $document;
        #$totaldocument = isset($request->totaldocuments) ? count($request->totaldocuments) : 0;

        $supplier_code = $request->supplier;
        $suppliers = Companies::where('code', $supplier_code)->first();
        if (!empty($suppliers)) {
            $supplier_code = $suppliers->code;
            $supplier = $suppliers->name;
            $top = $suppliers->top;
        }else{
            $supplier_code = null;
            $supplier = null;
            $top = 0;
        }
        $create_tgl = str_replace('/','-',$request->created_at);
        $created_at = Carbon::parse($create_tgl)->format('Y-m-d H:i:s');
        $tanggalBayar = Carbon::parse($created_at)->addDays($top)->format('Y-m-d');
        $jumlah_tagihan = str_replace(',', '', $request->jumlah_tagihan);
        $request->request->add([
            'no_kontrabon'      => $no_kontrabon,
            'runningid'         => $row, 
            'status'            => $status, 
            'tanggal'           => $tanggal,
            'id_divisi'         => $id_divisi,
            'supplier_code'     => $supplier_code,
            'supplier'          => $supplier,
            'tanggal_bayar'     => $tanggalBayar,
            'jumlah_tagihan'    => $jumlah_tagihan,
            'created_at'        => $created_at,
            'totaldocument'     => $totaldocument]);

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
            \Log::info($e);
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

    public function selesai(Request $request, $id)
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
            $data = $cek->update(['status' => 6, 'note_email' => $request->emailnote]);
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($inputlogs);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        if ($data == true) {
            $status = 1;
            $cek->note_email = $request->emailnote;
            $email = EmailVendor::select('email')->where('supplier',$cek->supplier)->get();
            if (!$email->isEmpty()) {
                foreach ($email as $key => $value) {
                    Mail::to($value->email)->send(new SendEmailVendors(
                        $cek->load(['invoice' => function($w){
                            $w->where('flag_split',0);
                        }])
                    ));
                }
            }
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
        if ($request->jenis == 'RM') {
            $data = Companies::select('code','name')->where('isekspedition',1)->where('name',"like", '%'.$name.'%')->get();
        }elseif($request->jenis == 'supplier') {
            $data = Companies::select('code','name')->where('issupplier',1)->where('name',"like", '%'.$name.'%')->get();
        }else{
            $data = Companies::select('code','name')->where('isdistributor',1)->where('name',"like", '%'.$name.'%')->get();
        }
        $html = '';
        if (count($data) > 0) {
            $html .= '<ul class="list-group scrollbar" id="list-suplier">';
            foreach ($data as $key => $value) {
                #$html .= '<li class="pilihsuplier list-group-item force-overflow" data-value = "'.$value->supplier.'">'.$value->supplier.'</li>';
                $html .= '<li class="pilihsuplier list-group-item force-overflow" data-value = "'.$value->code.'">'.$value->name.'</li>';
            }
            $html .= '</ul>';
        }

        return response()->json(['html' => $html]);
    }

    public function split(Request $request)
    {
        abort_if(Gate::denies('split'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $cek = Kontrabon::find($request->id);

        $copytrace = TraceKontrabon::where('id_kontrabon',$request->id)->get();

        $copytracking = Trackingkontrabon::where('id_kontrabon',$request->id)
        ->where('deskripsi','like',"Menambahkan Note%")->get();

        $cektahun = cektahun::where('tahun',date('Y'))->count();
        if ($cektahun < 1) {
            $newyear = 0;
            $row = 1;
        }else{
            $newyear = 1;
            $lastnumber = Kontrabon::whereRaw("date_format(tanggal, '%Y') = ".date('Y')."")->max('runningid');
            $row = $lastnumber+1;
        }
        $duplicateinvoice = array();
        #cek invoice yang di pisah
        if ($request->has('no_invoice')) {
            $createcb = 1;
            $jml_invoice = array();
            $remarks = 'Split dari no. kontrabon '.$cek->no_kontrabon;
            $item = Invoice::where('id_kontrabon',$request->id);
            $iteminvoice = $item->get();
            #cek invoice di dalam kontrabon yang ada di luar divisi
            $cekinvoice = $item->where('divisi_from',"!=",Auth::User()->id_divisi)
            ->get();

            if (count($cekinvoice) > 0) {
                $itemsinvoice = [];
                foreach ($cekinvoice as $key => $value) {
                    $itemsinvoice[] .= $value->id;
                }
                $arrayno_invoice = array_merge($request->no_invoice, $itemsinvoice);
            }else{
                $arrayno_invoice = $request->no_invoice; 
            }

            foreach ($request->no_invoice as $key => $value) {
                $jml_invoice[] .= $value;
            }
            if(count($iteminvoice) == count($jml_invoice))
            {
                return back()->with('failed','semua invoices tidak boleh di split, harap pilih beberapa jangan semua');
            }

            #buat no kontrabon
            $invoiceselected = $request->no_invoice;
            $no_kontrabon = 'CB'.date('Y').'-'.sprintf("%04s", $row);
        }else{
            $createcb = 1;
            $remarks = 'Split dari no. kontrabon '.$cek->no_kontrabon;
            #cek invoice di dalam kontrabon yang ada di luar divisi
            $cekinvoice = Invoice::where('id_kontrabon',$request->id)
            ->where('divisi_from',"!=",Auth::User()->id_divisi)
            ->get();
            if (count($cekinvoice) > 0) {
                $invoiceselected = $cekinvoice;
                $no_kontrabon = 'CB'.date('Y').'-'.sprintf("%04s", $row);
            }
        }
        $remarkscb = 'Split ke no. kontrabon '.$no_kontrabon;
        $noinvoiceselected = array();
        $totaltagihaninvoice = array();
        $convertidinvoice = Invoice::whereIn('id',$invoiceselected)->get();
        foreach ($convertidinvoice as $key => $value) {
            $noinvoiceselected[] .= $value->no_invoice;
            $totaltagihaninvoice[] .= $value->nominal_invoice;
        }

        \DB::beginTransaction();
        try {
                $data = $cek->update(['remarks' => $remarkscb]);
                $duplicatekontrabon = [
                    'no_kontrabon' => $no_kontrabon,
                    'tanggal' => $cek->tanggal,
                    'jenis' => $cek->jenis,
                    'supplier' => $cek->supplier,
                    'jumlah_tagihan' => array_sum($totaltagihaninvoice),
                    'tanggal_bayar' => $cek->tanggal_bayar,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'status' => 1,
                    'id_divisi' => $cek->id_divisi,
                    'totaldocument' => $cek->totaldocument,
                    'runningid' => $row,
                    'tanggal_bayar2' => $cek->tanggal_bayar2,
                    'ket_tanggal_bayar' => $cek->ket_tanggal_bayar,
                    'nominal' => $cek->nominal,
                    'nominal2' => $cek->nominal2,
                    'nominal3' => $cek->nominal3,
                    'note' => $cek->note,
                    'remarks' => $remarks
                ];
                $newcontrabon = Kontrabon::create($duplicatekontrabon);
                if ($newyear < 1) {
                    cektahun::create(['tahun' => date('Y')]);
                }
                foreach ($invoiceselected as $key => $value) {
                    $cekinvoicesduplicate = Invoice::findorfail($value);
                    $duplicateinvoice[] = [
                        'id_kontrabon' => $newcontrabon->id,
                        'no_invoice' => $cekinvoicesduplicate->no_invoice,
                        'divisi_from' => $cekinvoicesduplicate->divisi_from,
                        'tgl_from' => $cekinvoicesduplicate->tgl_from,
                        'divisi_to' => $cekinvoicesduplicate->divisi_to,
                        'tgl_to' => $cekinvoicesduplicate->tgl_to,
                        'invoice_upload' => $cekinvoicesduplicate->invoice_upload,
                        'pajak_upload' => $cekinvoicesduplicate->pajak_upload,
                        'surat_jalan_merah_upload' => $cekinvoicesduplicate->surat_jalan_merah_upload,
                        'surat_jalan_hijau_upload' => $cekinvoicesduplicate->surat_jalan_hijau_upload,
                        'copy_po_upload' => $cekinvoicesduplicate->copy_po_upload,
                        'surat_jalan_asli_upload' => $cekinvoicesduplicate->surat_jalan_asli_upload,
                        'btb_hijau_upload' => $cekinvoicesduplicate->btb_hijau_upload,
                        'copy_po_manual_upload' => $cekinvoicesduplicate->copy_po_manual_upload,
                        'tanda_terima_upload' => $cekinvoicesduplicate->tanda_terima_upload,
                        'created_at' => $cekinvoicesduplicate->created_at,
                        'updated_at' => $cekinvoicesduplicate->updated_at,
                        'status_invoice' => $cekinvoicesduplicate->status_invoice,
                        'status_bayar' => $cekinvoicesduplicate->status_bayar,
                        'tgl_faktur' => $cekinvoicesduplicate->tgl_faktur,
                        'nominal_invoice' => $cekinvoicesduplicate->nominal_invoice,
                        'waktu_pembayaran' => $cekinvoicesduplicate->waktu_pembayaran,
                        'flag_acc' => $cekinvoicesduplicate->flag_acc,
                        'flag_split' => $cekinvoicesduplicate->flag_split
                    ];
                }

                $trackingkontrabon = array();
                if ($copytracking) {
                    foreach ($copytracking as $key => $value) {
                        $trackingkontrabon[] = array(
                            'id_kontrabon' => $newcontrabon->id,
                            'deskripsi' => $value->deskripsi,
                            'divisi' => $value->divisi,
                            'status' => $value->status,
                            'created_at' => date('Y-m-d H:i:s')
                        );
                    }
                }

                $trackingkontrabon[] = array(
                    'id_kontrabon' => $newcontrabon->id,
                    'deskripsi' => 'Split dari nomor kontrabon '.$cek->no_kontrabon.' dengan no invoice '.implode(",",$noinvoiceselected),
                    'divisi' => Auth::User()->id_divisi,
                    'created_at' => date('Y-m-d H:i:s'),
                    'status' => 9);
                
                $logskontrabon = array(
                    'no_kontrabon' => $no_kontrabon,
                    'deskripsi' => 'Split Kontrabon',
                    'id_divisi' => Auth::User()->id_divisi
                );

                Invoice::insert($duplicateinvoice);
                $logsinvoice = array();
                $idsinvoice = Invoice::where('id_kontrabon',$newcontrabon->id)->get();
                foreach ($idsinvoice as $key => $value) {
                    $logsinvoice[] = [
                        'id_invoice' => $value->id, 
                        'id_divisi' => Auth::User()->id_divisi];
                };
                
                $tracekontrabon = array();
                if (count($copytrace) > 0) {
                    foreach ($copytrace as $key => $value) {
                        $tracekontrabon[] = [
                            'id_kontrabon' => $newcontrabon->id,
                            'id_divisi' => $value->id_divisi,
                            'created_at' => date('Y-m-d H:i:s')      
                        ];
                    }
                    $tracekontrabon[] = [
                        'id_kontrabon' => $newcontrabon->id,
                        'id_divisi' => Auth::User()->id_divisi,
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                }else{
                    $tracekontrabon[] = [
                        'id_kontrabon' => $newcontrabon->id,
                        'id_divisi' => Auth::User()->id_divisi,
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                }

                Invoice::where('id_kontrabon',$request->id)->whereIn('id', $invoiceselected)->update(["flag_split" => 1]);
                loginvoice::insert($logsinvoice);
                Trackingkontrabon::insert($trackingkontrabon);
                Logskontrabon::create($logskontrabon);
                TraceKontrabon::insert($tracekontrabon);

                $notif = 'success';
                $isi = 'Invoice berhasil di split dan di buat ke dalam kontrabon baru, no kontrabon '.$no_kontrabon;
            \DB::commit();
        } catch (\Throwable $th) {
            \DB::rollback();
            $notif = 'failed';
            $isi = "Invoice gagal di split ke dalam kontrabon baru";
        }

        return back()->with($notif, $isi);
    }

    public function addtanggallunas(Request $request)
    {
        abort_if(Gate::denies('tambah_contrabon'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $converttgl = date('Y-m-d', strtotime($request->tanggal_lunas));
        $cek = Kontrabon::findorfail($request->id_kontrabon);
        $logskontrabon = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'Tanggal Lunas di ubah',
            'id_divisi' => Auth::User()->id_divisi
        );

        \DB::beginTransaction();
        try {
            $data = $cek->update(['tanggal_lunas' => $converttgl]);
            Logskontrabon::create($logskontrabon);
            \DB::commit();
        } catch (\Throwable $th) {
            \DB::rollback();
            $data = false;
        }

        $status = 'ubah';
        $msg = 'Tanggal lunas';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);

    }

    public function addsmis(Request $request)
    {
        abort_if(Gate::denies('tambah_contrabon'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $cek = Kontrabon::findorfail($request->id_kontrabon);
        $logskontrabon = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'ID Smis di tambahkan',
            'id_divisi' => Auth::User()->id_divisi
        );

        \DB::beginTransaction();
        try {
            $data = smis::create($request->all());
            Logskontrabon::create($logskontrabon);
            \DB::commit();
        } catch (\Throwable $th) {
            \DB::rollback();
            $data = false;
        }

        $status = 'Input';
        $msg = 'Id Smis';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function note(Request $request)
    {
        $datanote = Trackingkontrabon::join('divisi','trackingkontrabons.divisi',"=",'divisi.id')
        ->select('deskripsi','divisi.divisi as divisi')
        ->where('id_kontrabon',$request->id)
        ->where('deskripsi','like',"Menambahkan Note%")
        ->get();

        return response()->json($datanote);
    }

    public function cancel($id)
    {
        abort_if(Gate::denies('batal_kontrabon'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        $cek = Kontrabon::find($id);

        $inputlogs = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'Kontrabon di batalkan',
            'id_divisi' => Auth::User()->id_divisi);

        $desctracking = 'No Kontrabon '.$cek->no_kontrabon.' telah di batalkan';

        $trackingkontrabon = array(
            'id_kontrabon' => $id,
            'deskripsi' => $desctracking,
            'divisi' => Auth::User()->id_divisi,
            'status' => 10
        );

        \DB::beginTransaction();
        try {
            $data = $cek->update(['status' => 10]);
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($inputlogs);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $status = 'Batalkan';
        $msg = 'Kontrabon';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);
    }

    public function selfstatus(Request $request)
    {
        $cek = Kontrabon::find($request->id);

        $inputlogs = array(
            'no_kontrabon' => $cek->no_kontrabon,
            'deskripsi' => 'Kontrabon di ubah menjadi sudah acc direktur',
            'id_divisi' => Auth::User()->id_divisi);

        $desctracking = 'No Kontrabon '.$cek->no_kontrabon.' telah di ubah menjadi sudah acc direktur';

        $trackingkontrabon = array(
            'id_kontrabon' => $request->id,
            'deskripsi' => $desctracking,
            'divisi' => Auth::User()->id_divisi,
            'status' => 5
        );

        \DB::beginTransaction();
        try {
            $data = $cek->update(['status' => 5]);
            Trackingkontrabon::create($trackingkontrabon);
            Logskontrabon::create($inputlogs);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            $data = false;
        }

        $status = 'Ubah';
        $msg = 'Kontrabon';
        $message = Global_function::notifikasi($data, $status, $msg);
        $notif = $message['notif'];
        $pesan = $message['pesan'];
        return back()->with($notif,$pesan);

    }

    public function purchasing()
    {
        abort_if(Gate::denies('menu_except_purchasing'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $divisi = Divisi::all()->except(Auth::User()->divisi->id);
        $divisiany = $divisi;
        $namadivisi = Divisi::all('divisi','id');
        $cekdivisi = Divisi::where('id', Auth::User()->divisi->id)->first();
        $data = Kontrabon::whereIn('status',['0','1','3','4','5'])->get();
        return view('kontrabon.index-purchase', compact('data','divisi','divisiany','namadivisi','cekdivisi'));

    }

    public function resendemail($id)
    {
        $response = false;
        try {
            $cek = Kontrabon::find($id);
            $email = EmailVendor::select('email')->where('supplier',$cek->supplier)->get();
            if (!$email->isEmpty()) {
                foreach ($email as $key => $value) {
                    Mail::to($value->email)->send(new SendEmailVendors($cek->load(['invoice' => function($w){
                        $w->where('flag_split',0);
                    }])));
                }
            }
            $response = true;
            $message = 'Email telah di kirim ulang';
        } catch (\Throwable $th) {
            $message = 'Email gagal di kirim ulang';
        }

        return response()->json(['response' => $response, 'message' => $message], 200);
    }
}
