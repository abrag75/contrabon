@extends('layouts.master')
@section('title','Kontrabon')
@section('title_wrapper','Kontrabon')
@section('breadcrumb','Kontrabon')
@section('breadcrumb_active','Kontrabon')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.theme.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.min.css')}}">
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            @can('tambah_contrabon')
            <div class="card-header">
                <div class="col-8 row">
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-block bg-gradient-secondary btn-sm"  data-toggle="modal" data-target="#modal-default"><span class="fa fa-plus"></span> Tambah</button>
                    </div>
                </div>
            </div>
            @endcan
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
                              <th width="10px">No</th>
                              <th>No Kontrabon</th>
                              <th>Tanggal</th>
                              <th>Jenis Suplier</th>
                              <th>Nama Suplier</th>
                              <th>Jumlah Tagihan</th>
                              {{-- <th>Jumlah Invoice</th> --}}
                              <th width="10px">Tanggal Bayar</th>
                              <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($data) > 0)
                            @php $no = 1; @endphp
                            @foreach($data as $row)
                            <tr>
                                <td>{{$no++}}</td>
                                <td><a href="{{route('tracking.kontrabon', $row->no_kontrabon)}}">{{$row->no_kontrabon}}</a></td>
                                <td>{{date('d/m/Y', strtotime($row->tanggal))}}</td>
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
                                <td>{{number_format($row->jumlah_tagihan)}}</td>
                                @php 
                                $countinvoice = App\Invoice::where('id_kontrabon',$row->id)->count();
                                @endphp
                                {{-- <td>{{$countinvoice}}</td> --}}
                                <td>{{$row->ket_tanggal_bayar}}</td>
                                <td>
                                    <div class="btn-group ">
                                        <a href="{{route('invoice', $row->id)}}" class="btn btn-sm btn-info"><span>Invoice</span></a>

                                        @if($row->status < 1)

                                            @can('tambah_contrabon')

                                                <button type="button" class="btn btn-sm btn-success update" data-id="{{$row->id}}">Update</button>
                                                @if($countinvoice > 0)
                                                <button type="button" class="btn btn-sm btn-primary teruskan" data-id="{{$row->id}}">Teruskan</button>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-danger delete" data-id="{{$row->id}}">Hapus</button>

                                            @endcan

                                        @elseif($row->status >= 1)

                                        @php 
                                        $cek = App\Invoice::where('id_kontrabon', $row->id);

                                        $cekallinvoice = $cek->where('divisi_from',Auth::User()->id_divisi)->where('status_invoice',"!=",'1')->get();

                                        $totalinvoice = count($cekallinvoice);

                                        $cekreceipt = App\Invoice::where('id_kontrabon', $row->id);

                                        $cekallinvoicereceipt = $cekreceipt->where('divisi_to',Auth::User()->id_divisi)->where('status_invoice','1')->get();

                                        $totalinvoicereceipt = count($cekallinvoicereceipt);

                                        $cekstatusbayar = App\Invoice::where('id_kontrabon', $row->id)->where('status_bayar',1)->get();

                                        $ceksemuainvoice = App\Invoice::where('id_kontrabon', $row->id)->get();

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
                                                        <button type="button" class="btn btn-sm btn-danger selesai selesai{{$row->id}}" data-id="{{$row->id}}">Selesai</button>
                                                    @endif
                                                @endcan
                                            @else
                                                @if($row->status != 2)
                                                    <button type="button" class="btn btn-sm btn-success teruskan" data-id="{{$row->id}}">Teruskan</button>
                                                @endif

                                                @can('acc_direktur')
                                                    @if($row->status == 3)
                                                        <button type="button" class="btn btn-sm btn-primary acc_direktur" data-id="{{$row->id}}">Acc</button>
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
                                                        <button type="button" class="btn btn-sm btn-primary terima_direktur" data-id="{{$row->id}}">Terima Acc</button>
                                                    @endif
                                                @endcan
                                            @endif
                                        @endif
                                        @if($totalinvoicereceipt > 0)
                                        <div class="overlay" id="loadingterima" style="display:none">
                                            <i class="fas fa-sync-alt fa-spin"></i>
                                            <div class="text-bold pt-2">Loading...</div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-warning terima terima{{$row->id}}" data-id="{{$row->id}}">Terima</button>
                                        @endif
                                        @endif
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
            </form>
        </div>
        <!-- /.card -->
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->

<!-- Modal add -->
<div class="modal fade" id="modal-default" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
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
                                    <input type="text" name='supplier' class="form-control" placeholder="Input Supplier">
                                </div>
                            </div>
                            <div class="form-group row">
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
                                <label for="tanggal1" class="col-4 col-form-label">Tanggal Bayar</label>
                                <div class="col-8">
                                    <textarea class="form-control" name="ket_tanggal_bayar" id="ket_bayar">{{old('ket_bayar')}}</textarea>
                                    <small style="color: red;">Masukan keterangan tanggal pembayaran</small>
                                </div>
                            </div>        
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-info">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- end modal -->

<div id="url" style="display:none;">{{url('kontrabon/edit/')}}</div>
<div id="urldelete" style="display:none;">{{url('kontrabon/delete/')}}</div>
<div id="urlrequestacc" style="display:none;">{{url('kontrabon/request/acc')}}</div>
<div id="urlteruskan" style="display:none;">{{url('kontrabon/data')}}</div>
<div id="urlterima" style="display:none;">{{url('kontrabon/terima')}}</div>
<div id="urlselesai" style="display:none;">{{url('kontrabon/selesai')}}</div>
<div id="urlsendemail" style="display:none;">{{url('mail/send')}}</div>
<div id="urlredirect" style="display:none;">{{url('kontrabon/redirect')}}</div>
<div id="urlgetcb" style="display:none;">{{url('kontrabon/edit/tanggal')}}</div>

@endsection
@section('js')
<script type="text/javascript" src="{{asset('plugins/autonumeric/autoNumeric.js')}}"></script>
<script type="text/javascript" src="{{asset('plugins/jquery-ui/jquery-ui.js')}}"></script>
<script type="text/javascript" src="{{asset('dist/js/kontrabon.js')}}"></script>
@endsection