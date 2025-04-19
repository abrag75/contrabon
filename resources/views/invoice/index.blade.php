@extends('layouts.master')
@section('title','Invoice')
@section('title_wrapper','Invoice')
@section('breadcrumb','Kontrabon')
@section('breadcrumb_active','Invoice')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.theme.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.min.css')}}">
<!-- dropzonejs -->
<link rel="stylesheet" href="{{asset('plugins/dropzone/min/dropzone.min.css')}}">
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col-8 row">
                    <div class="col-sm-4">
                        <a href="{{route('kontrabon.index')}}" class="btn btn-block bg-gradient-secondary btn-sm"><span class="fa fa-home"></span> Kembali</a>
                    </div>
                    @can('tambah_contrabon')
                    @if($kontrabon->jenis == 'exim')
                        @if($kontrabon->status == 5)
                        <div class="col-sm-4">
                            <a href="{{route('invoice.create',$kontrabon->id)}}" class="btn btn-block bg-gradient-secondary btn-sm"><span class="fa fa-plus"></span> Tambah</a>
                        </div>
                        @endif
                    @else
                        @if($kontrabon->status < 2)
                        <div class="col-sm-4">
                            <a href="{{route('invoice.create',$kontrabon->id)}}" class="btn btn-block bg-gradient-secondary btn-sm"><span class="fa fa-plus"></span> Tambah</a>
                        </div>
                        @endif
                    @endif
                    @if($kontrabon->status == 5)
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-block bg-gradient-info btn-sm btn-bayar" disabled><span class="fa fa-check"></span> Lunas</button>
                    </div>
                    @endif

                    @endcan
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                              <th width="10px" rowspan="2" style="vertical-align: middle">
                                <input type="checkbox" id="checkAll">
                                </th>
                              <th rowspan="2" style="vertical-align: middle">No Kontrabon</th>
                              <th rowspan="2" style="vertical-align: middle">No Invoice</th>
                              <th rowspan="2" style="vertical-align: middle">Tgl Faktur</th>
                              <th rowspan="2" style="vertical-align: middle">Nominal Invoice</th>
                              <th colspan ="{{$kontrabon->totaldocument}}" style="text-align:center;">Document</th>
                              <th rowspan="2" style="vertical-align: middle">Status</th>
                              <th rowspan="2"></th>
                            </tr>
                            <tr>
                                <th>Invoice</th>
                                <th>Faktur Pajak</th>
                                @if($kontrabon->jenis == 'RM')
                                <th>Surat Jalan Merah</th>
                                <th>Surat Jalan Hijau</th>
                                @elseif($kontrabon->jenis == 'supplier')
                                <th>Copy PO</th>
                                <th>Surat Jalan Asli</th>
                                <th>BTB</th>
                                @elseif($kontrabon->jenis == 'po')
                                <th>Copy PO Manual</th>
                                <th>Tanda Terima</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($data) > 0)
                            @php $no = 1; @endphp
                            @foreach($data as $row)
                            <tr>
                                <td>
                                    @if($kontrabon->status == 5)
                                        @if($row->status_bayar == null)
                                            <input class="check" type="checkbox" name="id_invoice[]" value="{{$row->id}}">                                        
                                        @endif
                                    @endif
                                </td>
                                <td>{{$row->kontrabon->no_kontrabon}}</td>
                                <td>{{$row->no_invoice}}</td>
                                <td>{{date('d/m/Y', strtotime($row->tgl_faktur))}}</td>
                                <td>{{number_format($row->nominal_invoice)}}</td>

                                <td>
                                    @if ($row->invoice_upload != null)
                                        <button class="btn btn-outline-warning btn-info viewfile" data-name ="invoice" data-invoice = "{{$row->id}}" data-path="invoice">Download</button>
                                    @endif
                                    {{-- <a href="{{route('invoice.download.file', ['invoice',$row->id,$row->invoice_upload])}}">{{pathinfo($row->invoice_upload, PATHINFO_FILENAME)}}</a> --}}
                                </td>
                                <td>
                                    @if($row->pajak_upload != null)
                                    <button class="btn btn-outline-warning btn-info viewfile" data-name = "pajak" data-invoice = "{{$row->id}}" data-path="pajak">Download</button>
                                    {{-- <a href="{{route('invoice.download.file', ['pajak',$row->id,$row->pajak_upload])}}"> --}}
                                        {{-- {{pathinfo($row->pajak_upload, PATHINFO_FILENAME)}} --}}
                                    {{-- </a> --}}
                                    @endif
                                </td>
                                @if($kontrabon->jenis == 'RM')
                                <td>
                                    @if ($row->surat_jalan_merah_upload != null)
                                        <button class="btn btn-outline-warning btn-info viewfile" data-name="surat_jalan_merah" data-invoice = "{{$row->id}}" data-path ="surat_jalan">Download</button>
                                    @endif
                                    {{-- <button class="btn btn-outline-warning btn-info">Download</button> --}}
                                    {{-- <a href="{{route('invoice.download.file', ['surat_jalan',$row->id,$row->surat_jalan_merah_upload])}}">{{pathinfo($row->surat_jalan_merah_upload, PATHINFO_FILENAME)}}</a> --}}
                                </td>
                                <td>
                                    @if ($row->surat_jalan_hijau_upload != null)
                                    <button class="btn btn-outline-warning btn-info viewfile" data-name="surat_jalan_hijau" data-invoice = "{{$row->id}}" data-path="surat_jalan">Download</button>
                                    @endif
                                    {{-- <a href="{{route('invoice.download.file', ['surat_jalan',$row->id,$row->surat_jalan_hijau_upload])}}">{{pathinfo($row->surat_jalan_hijau_upload, PATHINFO_FILENAME)}}</a> --}}
                                </td>
                                @elseif($kontrabon->jenis == 'supplier')
                                <td>
                                    @if ($row->copy_po_upload != null)
                                        <button class="btn btn-outline-warning btn-info viewfile" data-name="copy_po" data-invoice = "{{$row->id}}" data-path="copy_po">Download</button>
                                    @endif
                                    {{-- <a href="{{route('invoice.download.file', ['copy_po',$row->id,$row->copy_po_upload])}}">{{pathinfo($row->copy_po_upload, PATHINFO_FILENAME)}}</a> --}}
                                </td>
                                <td>
                                    @if ($row->surat_jalan_asli_upload != null)
                                        <button class="btn btn-outline-warning btn-info viewfile" data-name="surat_jalan_asli" data-invoice = "{{$row->id}}" data-path="surat_jalan">Download</button>
                                    @endif
                                    {{-- <a href="{{route('invoice.download.file', ['surat_jalan',$row->id,$row->surat_jalan_asli_upload])}}">{{pathinfo($row->surat_jalan_asli_upload, PATHINFO_FILENAME)}}</a> --}}
                                </td>
                                <td>
                                    @if ($row->btb_hijau_upload != null)
                                    <button class="btn btn-outline-warning btn-info viewfile" data-name="btb" data-invoice = "{{$row->id}}" data-path="btb">Download</button>
                                    @endif
                                    {{-- <a href="{{route('invoice.download.file', ['btb',$row->id,$row->btb_upload])}}">{{pathinfo($row->btb_upload, PATHINFO_FILENAME)}}</a> --}}
                                </td>
                                @elseif($kontrabon->jenis == 'po')
                                <td>
                                    @if ($row->copy_po_manual_upload != null)
                                    <button class="btn btn-outline-warning btn-info viewfile" data-name="copy_po_manual" data-invoice = "{{$row->id}}" data-path="copy_po">Download</button>
                                    @endif
                                    {{-- <a href="{{route('invoice.download.file', ['copy_po_manual',$row->id,$row->copy_po_manual_upload])}}">{{pathinfo($row->copy_po_manual_upload, PATHINFO_FILENAME)}}</a> --}}
                                </td>
                                <td>
                                    @if ($row->tanda_terima_upload != null)
                                    <button class="btn btn-outline-warning btn-info viewfile" data-name="tanda_terima" data-invoice = "{{$row->id}}" data-path="tanda_terima">Download</button>
                                    @endif
                                    {{-- <a href="{{route('invoice.download.file', ['tanda_terima',$row->id,$row->tanda_terima_upload])}}">{{pathinfo($row->tanda_terima_upload, PATHINFO_FILENAME)}}</a> --}}
                                </td>
                                @endif
                                <td>
                                    @php
                                    $cekinvoice = App\Kontrabon::find($row->id_kontrabon);
                                    $divisi = App\Divisi::where('id',$row->divisi_to)->first();
                                    @endphp
                                    @if ($row->flag_split > 0)
                                        Invoice ini sudah tidak ada di kontrabon ini
                                    @else
                                        @if($kontrabon->status == 2)
                                        Sedang Menunggu Acc Manager
                                        @elseif($cekinvoice->status > 0 and $row->status_bayar == null)
                                        Invoice telah di berikan ke divisi {{$divisi->divisi ?? ''}}
                                        @elseif($cekinvoice->status > 0 and $row->status_bayar != null)
                                        Invoice Sudah Lunas
                                        @else
                                        Invoice masih berada di Finance
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        @if ($row->flag_split < 1)
                                            @can('edit_invoice')
                                            <a href="{{route('invoice.edit', $row->id)}}" class="btn btn-sm btn-success">Update</a>
                                            {{-- <button type="button" class="btn btn-sm btn-success update" data-id="{{$row->id}}">Update</button> --}}
                                            @if($kontrabon->status < 1)
                                            <button type="button" class="btn btn-sm btn-danger delete" data-id="{{$row->id}}">Hapus</button>
                                            @endif
                                            @endcan
                                            @php 
                                            $divisi = App\Divisi::where('id',Auth::User()->id_divisi)->first();
                                            $kontrabon = App\Kontrabon::where('id',$row->id_kontrabon)->first();
                                            @endphp
                                            @if($kontrabon->status !=2)
                                                @if($row->divisi_to == Auth::User()->id_divisi and $row->status_invoice != 1)
                                                    @if($row->status != 2 and $row->status_bayar == null)
                                                        <button type="button" class="btn btn-primary teruskan mr-1 mt-1" data-id="{{$row->id}}">Teruskan</button>
                                                        {{-- @can('create_rasio') --}}
                                                        <a href="{{ route('rasio.show', $row->id )}}" type="button" class="btn btn-danger mr-1 mt-1">Rasio</a>
                                                        {{-- @endcan --}}
                                                    @endif
                                                @endif
                                            @endif
                                            @can('bayar_invoice')
                                            @if($kontrabon->status == 5)
                                            @if($cekinvoice->status > 0 and $row->status_bayar == null)
                                            <button type="button" class="btn btn-success bayar" data-id="{{$row->id}}">Lunas</button>
                                            @endif
                                            @endif
                                            @endcan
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
                <h4 class="modal-title">invoice</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-add" method="POST" action="{{route('invoice.store')}}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambah invoice</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-check">
                                <div class="form-group row">
                                    <label for="jenis" class="col-6 col-form-label">No Invoice</label>
                                    <div class="col-6">
                                        <input type="hidden" name="id_kontrabon" id="id_kontrabon" value="{{$kontrabon->id}}">
                                        <input type="text" name='no_invoice' id="no_invoice" class="form-control" placeholder="Input No Invoice">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <label for="jenis" class="col-6 col-form-label">Tanggal Faktur</label>
                                    <div class="col-6">
                                        <input type="text" name='tgl_faktur' id="tgl_faktur" class="form-control" placeholder="Input Tanggal Faktur">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <label for="jenis" class="col-6 col-form-label">Nominal Invoice</label>
                                    <div class="col-6">
                                        <input type="text" name='nominal_invoice' id="nominal_invoice" class="form-control" placeholder="Input Nominal Invoice">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" id="checkinvoice">
                                    <label for="invoice_upload_name" class="col-6 font-weight-bold">Invoice</label>
                                    <div class="col-6">
                                        <input type="file" name='invoice_upload_name' id="invoice_upload" class="form-control" placeholder="Upload Invoice">
                                    </div>
                                </div>
                            </div>

                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" id="checkpajak">
                                    <label for="pajak_upload_name" class="col-6 font-weight-bold">Faktur Pajak</label>
                                    <div class="col-6">
                                        <input type="file" name='pajak_upload_name' id="pajak_upload" class="form-control" placeholder="Upload Faktur Pajak">
                                    </div>
                                </div>
                            </div>
                            @if($kontrabon->jenis == 'RM')
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" id="checksurat_jalan_merah">
                                    <label for="surat_jalan_merah_upload_name" class="col-6 font-weight-bold">Surat Jalan Merah</label>
                                    <div class="col-6">
                                        <input type="file" name='surat_jalan_merah_upload_name' id="surat_jalan_merah_upload" class="form-control" placeholder="Upload Surat Jalan Merah">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" id="checksurat_jalan_hijau">
                                    <label for="surat_jalan_hijau_upload_name" class="col-6 font-weight-bold">Surat Jalan Hijau</label>
                                    <div class="col-6">
                                        <input type="file" name='surat_jalan_hijau_upload_name' id="surat_jalan_hijau_upload" class="form-control" placeholder="Upload Surat Jalan Hijau">
                                    </div>
                                </div>
                            </div>
                            @elseif($kontrabon->jenis == 'supplier')
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" id="checkcopy_po">
                                    <label for="copy_po_upload_name" class="col-6 font-weight-bold">Copy PO</label>
                                    <div class="col-6">
                                        <input type="file" name='copy_po_upload_name' id="copy_po_upload" class="form-control" placeholder="Upload copy PO">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" id="checksurat_jalan_asli">
                                    <label for="surat_jalan_asli_upload_name" class="col-6 font-weight-bold">Surat Jalan Asli</label>
                                    <div class="col-6">
                                        <input type="file" name='surat_jalan_asli_upload_name' id="surat_jalan_asli_upload" class="form-control" placeholder="Upload Surat Jalan Asli">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" id="checkbtb">
                                    <label for="btb_upload_name" class="col-6 font-weight-bold">BTB</label>
                                    <div class="col-6">
                                        <input type="file" name='btb_upload_name' id="btb_upload" class="form-control" placeholder="Upload BTB">
                                    </div>
                                </div>
                            </div>
                            @elseif($kontrabon->jenis == 'po')
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" id="checkcopy_po_manual">
                                    <label for="copy_po_manual_upload_name" class="col-6 font-weight-bold">Copy PO Manual</label>
                                    <div class="col-6">
                                        <input type="file" name='copy_po_manual_upload_name' id="copy_po_manual_upload" class="form-control" placeholder="Upload Copy PO Manual">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" id="checktanda_terima">
                                    <label for="tanda_terima_upload_name" class="col-6 font-weight-bold">Tanda Terima </label>
                                    <div class="col-6">
                                        <input type="file" name='tanda_terima_upload_name' id="tanda_terima_upload" class="form-control" placeholder="Upload Tanda Terima">
                                    </div>
                                </div>
                            </div>
                            @endif                      
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-info simpan">Simpan</button>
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
                <h4 class="modal-title">invoice</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-edit" method="POST" action="{{route('invoice.update')}}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Update invoice</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="jenis" class="col-6 col-form-label">No Invoice</label>
                                <div class="col-6">
                                    <input type="hidden" name="id" id="id_invoice">
                                    <input type="text" name='no_invoice' id="no_invoice_update" class="form-control" placeholder="Input No Invoice">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="jenis" class="col-6 col-form-label">Tanggal Faktur</label>
                                <div class="col-6">
                                    <input type="text" name='tgl_faktur' id="tgl_faktur_update" class="form-control" placeholder="Input Tanggal Faktur">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="jenis" class="col-6 col-form-label">Nominal Invoice</label>
                                <div class="col-6">
                                    <input type="text" name='nominal_invoice' id="nominal_invoice_update" class="form-control" placeholder="Input No Invoice">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="invoice_upload_name" class="col-6 col-form-label">Invoice</label>
                                <div class="col-6">
                                    <input type="file" name='invoice_upload_name' id="invoice_upload_update" class="form-control" placeholder="Upload Invoice">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pajak_upload_name" class="col-6 col-form-label">Faktur Pajak</label>
                                <div class="col-6">
                                    <input type="file" name='pajak_upload_name' id="pajak_upload_update" class="form-control" placeholder="Upload Faktur Pajak">
                                </div>
                            </div>
                            @if($kontrabon->jenis == 'RM')
                            <div class="form-group row">
                                <label for="surat_jalan_merah_upload_name" class="col-6 col-form-label">Surat Jalan Merah</label>
                                <div class="col-6">
                                    <input type="file" name='surat_jalan_merah_upload_name' id="surat_jalan_merah_upload_upload" class="form-control" placeholder="Upload Surat Jalan Merah">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="surat_jalan_hijau_upload_name" class="col-6 col-form-label">Surat Jalan Hijau</label>
                                <div class="col-6">
                                    <input type="file" name='surat_jalan_hijau_upload_name' id="surat_jalan_hijau_upload_update" class="form-control" placeholder="Upload Surat Jalan Hijau">
                                </div>
                            </div>
                            @elseif($kontrabon->jenis == 'supplier')
                            <div class="form-group row">
                                <label for="copy_po_upload_name" class="col-6 col-form-label">Copy PO</label>
                                <div class="col-6">
                                    <input type="file" name='copy_po_upload_name' id="copy_po_upload_update" class="form-control" placeholder="Upload copy PO">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="surat_jalan_asli_upload_name" class="col-6 col-form-label">Surat Jalan Asli</label>
                                <div class="col-6">
                                    <input type="file" name='surat_jalan_asli_upload_name' id="surat_jalan_asli_upload_update" class="form-control" placeholder="Upload Surat Jalan Asli">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="btb_upload_name" class="col-6 col-form-label">BTB</label>
                                <div class="col-6">
                                    <input type="file" name='btb_upload_name' id="btb_upload_update" class="form-control" placeholder="Upload BTB">
                                </div>
                            </div>
                            @elseif($kontrabon->jenis == 'po')
                            <div class="form-group row">
                                <label for="copy_po_manual_upload_name" class="col-6 col-form-label">Copy PO Manual</label>
                                <div class="col-6">
                                    <input type="file" name='copy_po_manual_upload_name' id="copy_po_manual_upload_update" class="form-control" placeholder="Upload Copy PO Manual">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="tanda_terima_upload_name" class="col-6 col-form-label">Tanda Terima </label>
                                <div class="col-6">
                                    <input type="file" name='tanda_terima_upload_name' id="tanda_terima_upload_update" class="form-control" placeholder="Upload Tanda Terima">
                                </div>
                            </div>
                            @endif                      
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-info update">Simpan</button>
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
                                    <input type="hidden" name="id_kontrabon" value="{{$kontrabon->id}}">
                                    <input type="hidden" name="no_invoice[]" id="no_invoice_teruskan">
                                    <select class="select2 form-control" name="divisi" id="pilih_divisi">
                                        @if(count($divisilain) > 0)
                                        @foreach($divisilain as $divisi)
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
                    <button type="button" class="btn btn-info simpan_teruskan">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal download -->
<div class="modal fade" id="modal-download" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">invoice</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <div class="modal-body">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Download File</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-condensed">
                                <thead>
                                    <th>No</th>
                                    <th>File</th>
                                </thead>
                                <tbody id="table-image"></tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<form action="{{route('invoice.bayars')}}" method="POST" id="form-bayar">
    @csrf
    <div id="idinvoices"></div>
    {{-- <input type="hidden" name="id" id="idinvoices"> --}}
</form>
<!-- end download -->

<!-- end modal -->
<div id="url" style="display:none;">{{url('invoice/edit/')}}</div>
<div id="urldelete" style="display:none;">{{url('invoice/delete/')}}</div>
<div id="urlbayar" style="display:none;">{{url('invoice/bayar/')}}</div>
<div id="urlviewfile" style="display:none;">{{route('invoice.viewfile')}}</div>
<div id="downloadfile" style="display: none">{{url('invoice/download')}}</div>
@endsection
@section('js')
<script type="text/javascript" src="{{asset('plugins/autonumeric/autoNumeric.js')}}"></script>
<script type="text/javascript" src="{{asset('plugins/jquery-validation/additional-methods.min.js')}}"></script>
<script type="text/javascript" src="{{asset('plugins/jquery-ui/jquery-ui.js')}}"></script>
<!-- dropzonejs -->
<script src="{{asset('plugins/dropzone/min/dropzone.min.js')}}"></script>
<script type="text/javascript" src="{{asset('dist/js/invoice.js')}}"></script>
@endsection