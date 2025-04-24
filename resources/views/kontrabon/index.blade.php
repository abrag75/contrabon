@extends('layouts.master')
@section('title','Kontrabon')
@section('title_wrapper','Kontrabon')
@section('breadcrumb','Kontrabon')
@section('breadcrumb_active','Kontrabon')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.theme.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('public/plugins/toastr/toastr.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('plugins/datatables/dataTables.checkboxes.css')}}">
<style>
    .scrollbar {
        background-color: #F5F5F5;
        float: left;
        height: 100px;
        margin-top: 5px;
        width: 100%;
        overflow-y: scroll;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col-8 row">
                    @can('tambah_contrabon')
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-block bg-gradient-secondary btn-sm"  data-toggle="modal" data-target="#modal-default"><span class="fa fa-plus"></span> Tambah</button>
                    </div>
                    @endcan
                    <div class="col-sm-4">
                        <button type="button" disabled class="btn btn-block bg-gradient-success btn-sm btn-teruskan"> Teruskan</button>
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="loading" style="display:none">
                    <div class="spinner-grow text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-secondary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-success" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-danger" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-warning" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-info" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-light" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-dark" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                <div class="table-responsive data">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                              <th><input type="checkbox" id="checkAll"></th>
                              <th>No Kontrabon</th>
                              <th>Tanggal</th>
                              <th>Jenis Suplier</th>
                              <th>Nama Suplier</th>
                              <th>Jumlah Tagihan</th>
                              <th>Tambahan</th>
                              <th>Total Tagihan</th>
                              <th>Note</th>
                              <th>Tanggal Bayar</th>
                              <th>Tanggal Lunas</th>
                              <th>ID smis</th>
                              <th>Reff</th>
                              <th>Invoice</th>
                              <th>Status</th>
                              <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($data) > 0)
                            {{-- @php $no = 1; @endphp --}}
                            @foreach($data as $row)
                            <tr>
                                {{-- <td>{{$no++}}</td> --}}
                                @php
                                    $cek = App\Invoice::where('id_kontrabon', $row->id);

                                    $cekallinvoice = $cek->where('divisi_from',Auth::User()->id_divisi)->where('status_invoice',"!=",'1')->where('flag_split',0)->get();
                                    #$cekallinvoice = $row->invoice->where('divisi_from',Auth::User()->id_divisi)->where('status_invoice',"!=",'1')->where('flag_split',0);
                                @endphp
                                <td>
                                    @if($row->status < 5)
                                        @if(count($cekallinvoice) > 0)
                                        <input class="check" type="checkbox" name="id_kontrabon[]" value="{{$row->id}}">
                                        @endif
                                    @endif
                                </td>
                                <td><a href="{{route('tracking.kontrabon', $row->no_kontrabon)}}">{{$row->no_kontrabon}}</a></td>
                                <td>{{date('d/m/Y', strtotime($row->created_at))}}</td>
                                <td>
                                    @if($row->jenis == 'RM')
                                    Expedisi
                                    @elseif($row->jenis == 'supplier')
                                    Supplier
                                    @elseif($row->jenis == 'po')
                                    PO Manual
                                    @endif
                                </td>
                                <td>{{$row->supplier}}</td>
                                <td>
                                    <input type="hidden" class="totalkontrabon{{$row->id}}" value="{{$row->invoice->where('flag_split',0)->sum('nominal_invoice')}}">
                                    {{number_format($row->invoice->where('flag_split',0)->sum('nominal_invoice'))}}
                                </td>
                                <td class="totaltambah{{$row->id}}">
                                    @php
                                        $total = 0;
                                    @endphp
                                    @if(!$row->additional->isEmpty())
                                        @foreach ($row->additional as $item)
                                            @if ($item->param_regex != null)
                                                @php
                                                    $total -= $item->nominal_addition;
                                                @endphp
                                            @else
                                                @php
                                                    $total += $item->nominal_addition;
                                                @endphp
                                            @endif
                                        @endforeach
                                    @else
                                        @php
                                            $total = 0;
                                        @endphp
                                    @endif
                                    {{ number_format($total) }}
                                </td>
                                <td class="grandtotal{{$row->id}}">
                                    @php
                                        $nominal_kontrabon = $row->invoice->where('flag_split',0)->sum('nominal_invoice');
                                        $total_tambahan = $total;
                                        $total_kontrabon = $nominal_kontrabon + $total_tambahan;
                                    @endphp
                                    {{ number_format($total_kontrabon) }}
                                </td>
                                {{-- @php 
                                $countinvoice = App\Invoice::where('id_kontrabon',$row->id)->count();
                                @endphp --}}
                                <td>
                                    @php
                                        $kata = substr($row->note,0,25) 
                                    @endphp
                                    @if(strlen($row->note) > 25)
                                        <a href="javascript:void(0)" class="detailnote" data-id="{{$row->id}}" data-note = "{{$row->note}}">{{ $kata }} .....</a>
                                    @else
                                        <a href="javascript:void(0)" class="detailnote" data-id="{{$row->id}}" data-note ="{{$row->note}}" >{{ $row->note }}</a>
                                    @endif
                                </td>
                                <td>
                                    @if($row->tanggal_bayar != null)
                                    {{date('d/m/Y', strtotime($row->tanggal_bayar))}} ({{number_format($row->nominal)}})
                                    @endif
                                    @if($row->tanggal_bayar2 != null)
                                    {{date('d/m/Y', strtotime($row->tanggal_bayar2))}} ({{number_format($row->nominal2)}})
                                    @endif
                                    @if($row->tanggal_bayar3 != null)
                                    {{date('d/m/Y', strtotime($row->tanggal_bayar3))}} ({{number_format($row->nominal3)}})
                                    @endif
                                </td>
                                <td>
                                    {{($row->tanggal_lunas != null) ? date('d/m/Y', strtotime($row->tanggal_lunas)) : ''}}
                                </td>
                                <td>
                                    @if(!$row->smis->isEmpty())
                                        @if (count($row->smis) > 0)
                                            @foreach ($row->smis as $item)
                                                {{$item->idsmis}}
                                            @endforeach
                                        @else
                                            @foreach ($row->smis as $item)
                                                {{$item->idsmis}} <br>
                                            @endforeach
                                        @endif
                                    @endif
                                </td>
                                <td>{{$row->remarks}}</td>
                                <td>
                                    @php
                                        // $invoicehidden = App\Invoice::select('no_invoice')->where('id_kontrabon', $row->id)->where('flag_split',0)->get();
                                        $invoicehidden = $row->invoice->where('flag_split',0);
                                    @endphp
                                    @foreach ($invoicehidden as $item => $inv)
                                        {{$inv->no_invoice}}
                                    @endforeach
                                </td>
                                <td>
                                    @php
                                        $cekallinvoicereceipt = $row->invoice->where('status_invoice',2)->whereNotNull('tgl_from')->where('flag_split',0);
                                        $cekallinvoicenoreceipt = $row->invoice->where('status_invoice',1)->where('flag_split',0);
                                    @endphp
                                        @switch($row->status)
                                            @case(0)
                                                Draff
                                                @break
                                            @case(1)
                                            @case(3)
                                                @if (count($cekallinvoicereceipt) > 0)   
                                                    {{ count($cekallinvoicereceipt) }} Invoice sudah di terima oleh 
                                                    {{ $namadivisi->where('id', $cekallinvoicereceipt->first()->divisi_to)->first()->divisi }}
                                                @endif
                                                    <br>
                                                @if (count($cekallinvoicenoreceipt) > 0)
                                                    {{ count($cekallinvoicenoreceipt) }} Invoice menunggu di terima oleh 
                                                    {{ $namadivisi->where('id', $cekallinvoicenoreceipt->first()->divisi_to)->first()->divisi }}
                                                @endif
                                                @break
                                            @case(2)
                                                Menunggu Acc Manager
                                                @break
                                            @case(4)
                                                Menunggu Acc Directur
                                                @break
                                            @case(5)
                                                Acc Directur
                                                @break
                                            @case(6)
                                                Selesai
                                                @break
                                            @case(10)
                                                Batal
                                                @break
                                            @default
                                        @endswitch  
                                </td>
                                <td>
                                    <div class="form-group">
                                    <div class="btn-group ">
                                        <a href="{{route('invoice', $row->id)}}" class="btn btn-sm btn-info"><span>Invoice</span></a>

                                        @can('tambah_contrabon')
                                            @if($row->status < 5)
                                                <button type="button" class="btn btn-sm btn-success update" data-id="{{$row->id}}">Update</button>
                                            @endif
                                        @endcan

                                        @if($row->status < 1)

                                            @can('tambah_contrabon')

                                                @if(count($row->invoice) > 0)
                                                <button type="button" class="btn btn-sm btn-primary teruskan" data-id="{{$row->id}}">Teruskan</button>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-danger delete" data-id="{{$row->id}}">Hapus</button>

                                            @endcan

                                        @elseif($row->status >= 1 and $row->status < 10)

                                        @php 
                                        
                                        $totalinvoice = count($cekallinvoice);

                                        $cekreceipt = $row->invoice;
                                        // App\Invoice::where('id_kontrabon', $row->id);

                                        // $cekallinvoicereceipt = $cekreceipt->where('divisi_to',Auth::User()->id_divisi)->where('status_invoice',1)->whereNotNull('tgl_from')->get();
                                        $cekallinvoicereceipt = $cekreceipt->where('divisi_to',Auth::User()->id_divisi)->where('status_invoice',1)->whereNotNull('tgl_from');
                                        $totalinvoicereceipt = count($cekallinvoicereceipt);
                                        

                                        // $cekstatusbayar = App\Invoice::where('id_kontrabon', $row->id)->where('status_bayar',1)->get();
                                        $cekstatusbayar = $row->invoice->where('status_bayar',1);

                                        // $ceksemuainvoice = App\Invoice::where('id_kontrabon', $row->id)->get();
                                        $ceksemuainvoice = $row->invoice;

                                        $countinvoice = count($row->invoice);

                                        if (count($cekstatusbayar) == count($ceksemuainvoice)) {
                                            $statusbayar = 1;
                                        }else{
                                            $statusbayar = 0;
                                        }

                                        @endphp

                                        @if($totalinvoice > 0)
                                            @if($statusbayar > 0)
                                                @can('tambah_contrabon')
                                                    @if($row->status == 5)
                                                        <button type="button" class="btn btn-sm btn-success inputsmis " data-smis="{{$row->idsmis}}" data-id="{{$row->id}}">Smis</button>
                                                        <button type="button" class="btn btn-sm btn-warning set_tanggal_lunas" data-tanggal_lunas="{{($row->tanggal_lunas != null ) ? date('d-m-y', strtotime($row->tanggal_lunas)) : ''}}" data-id="{{$row->id}}">Lunas</button>
                                                        <button type="button" class="btn btn-sm btn-danger selesai selesai{{$row->id}}" data-id="{{$row->id}}">Selesai</button>
                                                    @endif
                                                @endcan
                                            @else
                                                @if($row->status != 2)
                                                    @if($row->status != 4)
                                                        <button type="button" class="btn btn-sm btn-success teruskan" data-id="{{$row->id}}">Teruskan</button>
                                                        <button type="button" class="btn btn-sm btn-warning note" data-id="{{$row->id}}">Note</button>
                                                    @endif
                                                @else
                                                    @can('terima_teruskan')
                                                        <button type="button" class="btn btn-sm btn-success teruskan" data-id="{{$row->id}}">Teruskan</button>
                                                        <button type="button" class="btn btn-sm btn-warning note" data-id="{{$row->id}}">Note</button>
                                                    @endcan
                                                @endif

                                                @can('acc_direktur')

                                                    @if($row->status == 3)
                                                        <button type="button" class="btn btn-sm btn-primary acc_direktur" data-id="{{$row->id}}">Acc Direct</button>
                                                    @endif

                                                @endcan

                                                @can('acc_manager')
                                                    @if($row->status == 1)
                                                        <button type="button" class="btn btn-sm btn-primary acc_manager" data-id="{{$row->id}}">Acc</button>
                                                    @endif

                                                    @if($row->status == 3)
                                                        <button type="button" class="btn btn-sm btn-info set_tanggal" data-id="{{$row->id}}">Set Tanggal</button>
                                                    @endif

                                                @endcan

                                                @can('acc_direktur')
                                                    @if($row->status == 4)
                                                        <button type="button" class="btn btn-sm btn-primary terima_direktur" data-id="{{$row->id}}">Acc</button>
                                                    @endif
                                                @endcan

                                                @can('batal_kontrabon')
                                                    <button type="button" class="btn btn-sm btn-danger batal" data-id="{{$row->id}}">Batal</button>
                                                @endcan

                                            @endif
                                        @endif
                                        @if($totalinvoicereceipt > 0)
                                        <div class="overlay" id="loadingterima" style="display:none">
                                            <i class="fas fa-sync-alt fa-spin"></i>
                                            <div class="text-bold pt-2">Loading...</div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-warning terima terima{{$row->id}}" data-id="{{$row->id}}">Terima</button>
                                        @can('tolak')
                                        <button type="button" class="btn btn-sm btn-danger tolak tolak{{$row->id}}" data-id="{{$row->id}}">Tolak</button>
                                        @endcan

                                        @endif
                                        @endif
                                        @if(count($row->invoice) > 0)
                                            @can('menu_download')
                                                <button type="button" class="btn btn-sm btn-secondary download" data-id="{{$row->id}}">Download</button>
                                            @endcan
                                        @endif
                                    </div>
                                    </div>
                                    &nbsp;
                                    <div class="form-group">
                                        <div class="btn-group">
                                            @if ($row->status < 2)
                                                @if(count($cekallinvoice) > 1)
                                                    <button type="button" class="btn btn-sm bg-gradient-teal split" data-id="{{$row->id}}">Split</button>
                                                @endif
                                            @endif
                                            @if ($row->status < 4)
                                                @can('add_additional')
                                                    @if(count($cekallinvoice) > 0)
                                                        <button type="button" class="btn btn-sm bg-gradient-yellow additional" data-id="{{$row->id}}">Tambahan</button>
                                                    @endif
                                                @endcan
                                            @endif
                                            @if ($row->status < 1)
                                                @can('setstatus')
                                                    @if(count($cekallinvoice) > 0)
                                                        <button type="button" class="btn btn-sm bg-gradient-lightblue selfstatus" data-id="{{$row->id}}">Ubah Status</button>
                                                    @endif
                                                @endcan
                                            @endif
                                            </div>
                                    </div> 
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- /.card-body -->
            <form class="form-horizontal" id="form-acc_direktur" method="POST" action="{{route('Acckontrabon.acc.direktur')}}" style="display:none;">
                @csrf
                <input type="hidden" name="id" id="id">
            </form>

            <form class="form-horizontal" id="form-terima_direktur" method="POST" action="{{route('Acckontrabon.terima.direktur')}}" style="display:none;">
                @csrf
                <input type="hidden" name="id_terima" id="id_terima">
                <input type="hidden" name="alasan" id="ditolak">
                <input type="hidden" name="flag" id="flag_acc">
            </form>

            <form id="form-selfstatus" method="POST" action="{{route('kontrabon.selfstatus')}}" style="display:none;">
                @csrf
                <input type="hidden" name="id" id="id_selfstatus">
            </form>
        </div>
        <!-- /.card -->
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->

<!-- Modal add -->
<div class="modal fade" id="modal-default" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Kontrabon Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-add" method="POST" action="{{route('kontrabon.store')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Kontrabon</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="created_at" class="col-6 col-form-label">Tanggal Kontrabon</label>
                                <div class="col-6">
                                    <input type="text" name='created_at' id="tgl_kontrabon" class="form-control" placeholder="Input Tanggal Kontrabon">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="jenis" class="col-6 col-form-label">Jenis</label>
                                <div class="col-6">
                                    <select class="form-control select2" style="width: 100%;" name="jenis" id="jenis">
                                        @foreach($jenis as $id => $jenis)
                                        <option value="{{$id}}">{{$jenis}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="supplier" class="col-6 col-form-label">Nama Suplier</label>
                                <div class="col-6">
                                    <input type="text" name='supplier' id="name_suplier" class="form-control" placeholder="Input Supplier">
                                    <div id="suggesstion-box"></div>
                                </div>
                            </div>
                            <div class="form-group row" style="display: none">
                                <label for="tagihan" class="col-6 col-form-label">Jumlah Tagihan</label>
                                <div class="col-6">
                                    <input type="text" name='jumlah_tagihan' class="form-control" placeholder="Input Jumlah tagihan">
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-info simpan">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal update -->
<div class="modal fade" id="modal-update" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Kontrabon</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-edit" method="POST" action="{{route('kontrabon.update')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Update Kontrabon</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <input type="hidden" name="id" id="id_update">
                                <label for="supplier" class="col-6 col-form-label">Nama Suplier</label>
                                <div class="col-6">
                                    <input type="text" name='supplier' id="supplier" class="form-control" placeholder="Input Supplier">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="tagihan" class="col-6 col-form-label">Jumlah Tagihan</label>
                                <div class="col-6">
                                    <input type="text" name='jumlah_tagihan' id="jumlah_tagihan" class="form-control" placeholder="Input Jumlah tagihan">
                                </div>
                            </div>                        
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-info update">Update</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal Teruskan -->
<div class="modal fade" id="modal-teruskan" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">invoice</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-teruskan" method="POST" action="{{route('invoice.teruskan')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Teruskan Kontrabon</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="datainvoice" class="col-6 col-form-label">Pilih Divisi Penerima</label>
                                <div class="col-6">
                                    <input type="hidden" name="id_kontrabon" id="id_kontrabon_teruskan">
                                    <select class="select2 form-control" name="divisi" id="pilih_divisi">
                                        @if(count($divisi) > 0)
                                        @foreach($divisi as $divisi)
                                        <option value="{{$divisi->id}}">{{$divisi->divisi}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="datainvoice" class="col-6 col-form-label">Pilih Invoice</label>
                                <div class="col-6">
                                    <select class="select2 form-control" name="pilih_invoice" id="pilih_invoice">
                                        <option value="">Pilih Invoice</option>
                                        <option value="all">Semua</option>
                                        <option value="sebagian">Sebagian</option>
                                    </select>
                                </div>
                            </div>
                            <div id="invoiceperkontrabon" style="display:none"></div>        
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-info simpan_teruskan">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal Teruskan Any-->
<div class="modal fade" id="modal-teruskanany" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">invoice</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-teruskanany" method="POST" action="{{route('invoice.teruskan.kontrabon')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Teruskan Kontrabon</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="datainvoice" class="col-6 col-form-label">Pilih Divisi Penerima</label>
                                <div class="col-6">
                                    <input type="hidden" name="id_kontrabon" id="id_kontrabon_teruskanany">
                                    <select class="select2 form-control" name="divisi" id="pilih_divisi">
                                        @if(count($divisiany) > 0)
                                        @foreach($divisiany as $divisi)
                                        <option value="{{$divisi->id}}">{{$divisi->divisi}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>      
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-info simpan_teruskanany">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal Set Tanggal -->
<div class="modal fade" id="modal-tanggal" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tanggal Bayar</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-tanggal" method="POST" action="{{route('kontrabon.add.tanggal_bayar')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Set Tanggal Bayar</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <input type="hidden" name="id_kontrabon" id="id_kontrabon">
                            <div class="form-group row">
                                <label for="tanggal1" class="col-2 col-form-label" style="font-size:13px">Tanggal 1</label>
                                <div class="col-4">
                                    <input type="text" name="tanggal_bayar" class="form-control" id="tanggal1" autocomplete="off">
                                </div>
                                <label for="tanggal1" class="col-2 col-form-label" style="font-size:13px">Nominal 1</label>
                                <div class="col-4">
                                    <input type="text" name="nominal" class="form-control" id="nominal" autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="tanggal1" class="col-2 col-form-label" style="font-size:13px">Tanggal 2</label>
                                <div class="col-4">
                                    <input type="text" name="tanggal_bayar2" class="form-control" id="tanggal2" autocomplete="off">
                                </div>
                                <label for="tanggal1" class="col-2 col-form-label" style="font-size:13px">Nominal 2</label>
                                <div class="col-4">
                                    <input type="text" name="nominal2" class="form-control" id="nominal2" autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="tanggal1" class="col-2 col-form-label" style="font-size:13px">Tanggal 3</label>
                                <div class="col-4">
                                    <input type="text" name="tanggal_bayar3" class="form-control" id="tanggal3" autocomplete="off">
                                </div>
                                <label for="tanggal1" class="col-2 col-form-label" style="font-size:13px">Nominal 3</label>
                                <div class="col-4">
                                    <input type="text" name="nominal3" class="form-control" id="nominal3" autocomplete="off">
                                </div>
                            </div>        
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-info set_tanggal_simpan">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal Download -->
<div class="modal fade" id="modal-download" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Pilih Invoice</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-download" method="POST" action="{{route('invoice.download')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Download</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <input type="hidden" name="id_kontrabon" id="id_kontrabon_download">
                            <div id="invoiceperkontrabondownload"></div>
                            <div class="btn btn-group">
                                <button type="button" class="btn bg-gradient-success btn-sm btn-cekall"> Check all</button>
                                <button type="button" class="btn bg-gradient-info btn-sm btn-uncek"> Uncheck</button>
                            </div>      
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-info simpan_download">Download</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal Tolak -->
<div class="modal fade" id="modal-tolak" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tolak Kontrabon</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-tolak" method="POST" action="{{route('invoice.reject')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tolak Kontrabon</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <input type="hidden" name="id" id="id_tolak">
                            <div class="form-group row">
                                <label for="tolak kontrabon" class="col-form-label">Alasan Tolak</label>
                                <textarea name="tolak" id="alasan" class="form-control" cols="30" rows="10"></textarea>
                            </div>       
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-info simpantolak">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal Note -->
<div class="modal fade" id="modal-note" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Note Kontrabon</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-note" method="POST" action="{{route('invoice.note')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Note Kontrabon</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <input type="hidden" name="id" id="id_note">
                            <div class="form-group row">
                                <label for="note kontrabon" class="col-form-label">Note</label>
                                <textarea name="note" id="note" class="form-control" cols="30" rows="10"></textarea>
                            </div>
                            <small>
                                Masukan Note untuk memberitahukan jika kontrabon ini akan lama di divisi anda, 
                                note akan menghilang tertimpa dari note divisi lain yang menggunakan kontrabon ini,
                                note yang sudah di berikan untuk kontrabon ini bisa di lihat di tracking kontrabon.
                            </small>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-info simpan-note">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal Show Note -->
<div class="modal fade" id="modal-detailnote" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Note Kontrabon</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Note Kontrabon</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div id="areanoteshow"></div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal Split -->
<div class="modal fade" id="modal-split" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Pilih Invoice</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-split" method="POST" action="{{route('kontrabon.split')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            {{-- <h3 class="card-title">Download</h3> --}}
                            <small style="text-align: justify">
                                silahkan cek jika nomor. invoice akan di split menjadi nomor kontrabon yang berbeda.
                            </small>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <input type="hidden" name="id" id="id_kontrabon_split">
                            <div id="invoiceperkontrabonsplit"></div>        
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-info split_invoice">Split</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal Set Tanggal Lunas-->
<div class="modal fade" id="modal-tanggal_lunas" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tanggal Lunas</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-tanggal_lunas" method="POST" action="{{route('kontrabon.add.tanggal_lunas')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Set Tanggal Lunas</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <input type="hidden" name="id_kontrabon" id="id_kontrabonlunas">
                            <div class="form-group row">
                                <label for="tanggal_lunas" class="col-form-label">Tanggal</label>
                                <input type="text" name="tanggal_lunas" class="form-control" id="tanggal_lunas" autocomplete="off">
                            </div>      
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-info tanggal_lunas_simpan">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal Set ID SMIS -->
<div class="modal fade" id="modal-idsmis" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">ID SMIS</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-smis" method="POST" action="{{route('kontrabon.add.smis')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Set ID SMIS</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <input type="hidden" name="id_kontrabon" id="id_kontrabonsmis">
                            <div class="form-group row">
                                <label for="idsmis" class="col-form-label">ID SMIS</label>
                                <input type="text" name="idsmis" class="form-control" id="idsmis" autocomplete="off">
                            </div>       
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-info idsmis_simpan">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal Additional -->
<div class="modal fade" id="modal-additional" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambahan Lainnya</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambahan</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form id="form-additional">
                            <input type="hidden" name="id_kontrabon" id="id_kontrabonadditional">
                            <input type="hidden" name="id" id="id_additional">
                            <div id="input-additional" style="display: none">
                                <div class="form-group row">
                                    <label for="keterangan" class="col-form-label">Tambahan</label>
                                    <input type="text" name="keterangan" class="form-control" id="additionalkontrabon" placeholder="Masukan Keterangan" autocomplete="off">
                                </div> 
                                <div class="form-group row">
                                    <label for="idsmis" class="col-form-label">Nominal</label>
                                    <input type="text" name="nominal_addition" class="form-control input" id="nominal_additional" placeholder="Masukan Nominal angka" autocomplete="off">
                                </div>
                                <div class="form-group row">
                                    <div class="alert alert-default-info alert-dismissable">
                                        <small>
                                            <p><b>Penting</b></p>
                                            <p>
                                                <ol>
                                                    <li>
                                                        Untuk Mengurangi nominal kontrabon, harap masukan tanda minus, di depan nominal angka
                                                    </li>
                                                    <li>
                                                        jika akan menambah nominal kontrabon harap jangan masukan tanda plus, berikan nominal angka biasa saja
                                                    </li>
                                                </ol>
                                            </p>
                                        </small>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="btn btn-sm bg-gradient-blue simpan-additional"> Simpan</div>
                                </div>
                            </div>
                            </form>
                            <div class="form-group row">
                                <div class="btn btn-sm bg-gradient-blue tambah"> Tambah</div>
                                <div class="btn btn-sm bg-gradient-blue sembunyikan" style="display: none"> Sembunyikan</div>
                            </div>
                            <div class=" table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <th>keterangan</th>
                                        <th>Nominal</th>
                                    </thead>
                                    <tbody id="table-body">
                                        <tr>
                                            <td colspan="2" style="text-align: center">Tidak ada data</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <td>Total</td>
                                        <td id="table-total"></td>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    {{-- <button type="submit" class="btn btn-info idsmis_simpan">Simpan</button> --}}
                </div>
            {{-- </form> --}}
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<div style="display:none;">
    <div id="url">{{url('kontrabon/edit/')}}</div>
    <div id="urldelete">{{url('kontrabon/delete/')}}</div>
    <div id="urlbatal">{{url('kontrabon/batal/')}}</div>
    <div id="urlrequestacc">{{url('kontrabon/request/acc')}}</div>
    <div id="urlteruskan">{{url('kontrabon/data')}}</div>
    <div id="urlterima">{{url('kontrabon/terima')}}</div>
    <div id="urlselesai">{{url('kontrabon/selesai')}}</div>
    <div id="urlsendemail">{{url('mail/send')}}</div>
    <div id="urlredirect">{{url('kontrabon/redirect')}}</div>
    <div id="urlgetcb">{{url('kontrabon/edit/tanggal')}}</div>
    <div id="urlinvoicedownload">{{url('kontrabon/data/invoice')}}</div>
    <div id="urlsuggestion">{{url('kontrabon/name/suplier')}}</div>
    <div id="urlnote">{{url('kontrabon/note')}}</div>
    <div id="urladditional">{{route('additional.store')}}</div>
    <div id="urladditionalshow">{{route('additional.display')}}</div>
</div>

@endsection
@section('js')
<script type="text/javascript" src="{{asset('plugins/jquery-ui/jquery-ui.js')}}"></script>
<script type="text/javascript" src="{{asset('plugins/autonumeric/autoNumeric.js')}}"></script>
{{-- <script type="text/javascript" src="{{asset('plugins/datatables/js/dataTables.checkboxes.js')}}"></script> --}}
<script src="{{asset('plugins/datatables/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('plugins/datatables/dataTables.select.min.js')}}"></script>
<script src="{{asset('public/plugins/toastr/toastr.min.js')}}"></script>
<script type="text/javascript" src="{{asset('dist/js/kontrabon.js')}}"></script>
@endsection