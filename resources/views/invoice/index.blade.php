@extends('layouts.master')
@section('title','Invoice')
@section('title_wrapper','Invoice')
@section('breadcrumb','Kontrabon')
@section('breadcrumb_active','Invoice')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            @if($kontrabon->status < 1)
            <div class="card-header">
                <div class="col-8 row">
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-block bg-gradient-secondary btn-sm"  data-toggle="modal" data-target="#modal-default"><span class="fa fa-plus"></span> Tambah</button>
                    </div>
                </div>
            </div>
            @endif
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                              <th width="10px" rowspan="2" style="vertical-align: middle">No</th>
                              <th rowspan="2" style="vertical-align: middle">No Kontrabon</th>
                              <th rowspan="2" style="vertical-align: middle">No Invoice</th>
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
                                <td>{{$no++}}</td>
                                <td>{{$row->kontrabon->no_kontrabon}}</td>
                                <td>{{$row->no_invoice}}</td>
                                <td>
                                    <a href="{{route('invoice.download', ['invoice',$row->id,$row->invoice_upload])}}">{{pathinfo($row->invoice_upload, PATHINFO_FILENAME)}}</a>
                                </td>
                                <td>
                                    <a href="{{route('invoice.download', ['pajak',$row->id,$row->pajak_upload])}}">{{pathinfo($row->pajak_upload, PATHINFO_FILENAME)}}</a>
                                </td>
                                @if($kontrabon->jenis == 'RM')
                                <td>
                                    <a href="{{route('invoice.download', ['surat_jalan',$row->id,$row->surat_jalan_merah_upload])}}">{{pathinfo($row->surat_jalan_merah_upload, PATHINFO_FILENAME)}}</a>
                                </td>
                                <td>
                                    <a href="{{route('invoice.download', ['surat_jalan',$row->id,$row->surat_jalan_hijau_upload])}}">{{pathinfo($row->surat_jalan_hijau_upload, PATHINFO_FILENAME)}}</a>
                                </td>
                                @elseif($kontrabon->jenis == 'supplier')
                                <td>
                                    <a href="{{route('invoice.download', ['copy_po',$row->id,$row->copy_po_upload])}}">{{pathinfo($row->copy_po_upload, PATHINFO_FILENAME)}}</a>
                                </td>
                                <td>
                                    <a href="{{route('invoice.download', ['surat_jalan',$row->id,$row->surat_jalan_asli_upload])}}">{{pathinfo($row->surat_jalan_asli_upload, PATHINFO_FILENAME)}}</a>
                                </td>
                                <td>
                                    <a href="{{route('invoice.download', ['btb',$row->id,$row->btb_upload])}}">{{pathinfo($row->btb_upload, PATHINFO_FILENAME)}}</a>
                                </td>
                                @elseif($kontrabon->jenis == 'po')
                                <td>
                                    <a href="{{route('invoice.download', ['copy_po_manual',$row->id,$row->copy_po_manual_upload])}}">{{pathinfo($row->copy_po_manual_upload, PATHINFO_FILENAME)}}</a>
                                </td>
                                <td>
                                    <a href="{{route('invoice.download', ['tanda_terima',$row->id,$row->tanda_terima_upload])}}">{{pathinfo($row->tanda_terima_upload, PATHINFO_FILENAME)}}</a>
                                </td>
                                @endif
                                <td>
                                    @if($row->divisi_to != null and $row->status_bayar == null)
                                        @php 
                                        $divisi = App\Divisi::where('id',$row->divisi_to)->first();
                                        @endphp
                                        Invoice telah di berikan ke divisi {{$divisi->divisi ?? ''}}
                                    @elseif($row->divisi_to != null and $row->status_bayar != null)
                                        Invoice Sudah Lunas
                                    @else
                                        Invoice masih berada di Finance
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        @if($kontrabon->status < 1)
                                        <button type="button" class="btn btn-sm btn-success update" data-id="{{$row->id}}">Update</button>
                                        <button type="button" class="btn btn-sm btn-danger delete" data-id="{{$row->id}}">Hapus</button>
                                        @endif
                                        @php 
                                        $divisi = App\Divisi::where('id',Auth::User()->id_divisi)->first();
                                        @endphp
                                        @if($divisi->divisi == 'ACCOUNTING')
                                        @if($row->status_bayar != 1 and $row->divisi_to == Auth::User()->id_divisi and $row->status_invoice == 2)
                                        <button type="button" class="btn btn-success bayar" data-id="{{$row->id}}">Bayar</button>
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
                            <div class="form-group row">
                                <label for="jenis" class="col-6 col-form-label">No Invoice</label>
                                <div class="col-6">
                                    <input type="hidden" name="id_kontrabon" id="id_kontrabon" value="{{$kontrabon->id}}">
                                    <input type="text" name='no_invoice' id="no_invoice" class="form-control" placeholder="Input No Invoice">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="invoice_upload_name" class="col-6 col-form-label">Invoice</label>
                                <div class="col-6">
                                    <input type="file" name='invoice_upload_name' id="invoice_upload" class="form-control" placeholder="Upload Invoice">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pajak_upload_name" class="col-6 col-form-label">Faktur Pajak</label>
                                <div class="col-6">
                                    <input type="file" name='pajak_upload_name' id="pajak_upload" class="form-control" placeholder="Upload Faktur Pajak">
                                </div>
                            </div>
                            @if($kontrabon->jenis == 'RM')
                            <div class="form-group row">
                                <label for="surat_jalan_merah_upload_name" class="col-6 col-form-label">Surat Jalan Merah</label>
                                <div class="col-6">
                                    <input type="file" name='surat_jalan_merah_upload_name' id="surat_jalan_merah_upload" class="form-control" placeholder="Upload Surat Jalan Merah">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="surat_jalan_hijau_upload_name" class="col-6 col-form-label">Surat Jalan Hijau</label>
                                <div class="col-6">
                                    <input type="file" name='surat_jalan_hijau_upload_name' id="surat_jalan_hijau_upload" class="form-control" placeholder="Upload Surat Jalan Hijau">
                                </div>
                            </div>
                            @elseif($kontrabon->jenis == 'supplier')
                            <div class="form-group row">
                                <label for="copy_po_upload_name" class="col-6 col-form-label">Copy PO</label>
                                <div class="col-6">
                                    <input type="file" name='copy_po_upload_name' id="copy_po_upload" class="form-control" placeholder="Upload copy PO">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="surat_jalan_asli_upload_name" class="col-6 col-form-label">Surat Jalan Asli</label>
                                <div class="col-6">
                                    <input type="file" name='surat_jalan_asli_upload_name' id="surat_jalan_asli_upload" class="form-control" placeholder="Upload Surat Jalan Asli">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="btb_upload_name" class="col-6 col-form-label">BTB</label>
                                <div class="col-6">
                                    <input type="file" name='btb_upload_name' id="btb_upload" class="form-control" placeholder="Upload BTB">
                                </div>
                            </div>
                            @elseif($kontrabon->jenis == 'po')
                            <div class="form-group row">
                                <label for="copy_po_manual_upload_name" class="col-6 col-form-label">Copy PO Manual</label>
                                <div class="col-6">
                                    <input type="file" name='copy_po_manual_upload_name' id="copy_po_manual_upload" class="form-control" placeholder="Upload Copy PO Manual">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="tanda_terima_upload_name" class="col-6 col-form-label">Tanda Terima </label>
                                <div class="col-6">
                                    <input type="file" name='tanda_terima_upload_name' id="tanda_terima_upload" class="form-control" placeholder="Upload Tanda Terima">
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

<!-- end modal -->
<div id="url" style="display:none;">{{url('invoice/edit/')}}</div>
<div id="urldelete" style="display:none;">{{url('invoice/delete/')}}</div>
<div id="urlbayar" style="display:none;">{{url('invoice/bayar/')}}</div>
@endsection
@section('js')
<script type="text/javascript" src="{{asset('plugins/autonumeric/autoNumeric.js')}}"></script>
<script type="text/javascript" src="{{asset('plugins/jquery-validation/additional-methods.min.js')}}"></script>
@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        $('#example1').DataTable();
        $.validator.addMethod('filesize', function (value, element, param) {
            return this.optional(element) || (element.files[0].size <= param)
        });
        $('#form-add').validate({
            rules: {
                no_invoice: {
                    required: true,
                },
                invoice_upload_name: {
                    required: true,
                    filesize: 1048576,
                },
                pajak_upload_name: {
                    required: true,
                    filesize: 1048576,
                },
                surat_jalan_merah_upload_name: {
                    required: true,
                    filesize: 1048576,
                },
                surat_jalan_hijau_upload_name: {
                    required: true,
                    filesize: 1048576,
                },
                copy_po_upload_name: {
                    required: true,
                    filesize: 1048576,
                },
                surat_jalan_asli_upload_name: {
                    required: true,
                    filesize: 1048576,
                },
                btb_upload_name: {
                    required: true,
                    filesize: 1048576,
                },
                copy_po_manual_upload_name: {
                    required: true,
                    filesize: 1048576,
                },
                tanda_terima_upload_name: {
                    required: true,
                    filesize: 1048576,
                },
            },
            messages: {
                no_invoice: {
                    required: "No Invoice tidak boleh kosong",
                },
                invoice_upload_name: {
                    required: "inputan tidak boleh kosong",
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                pajak_upload_name: {
                    required: "inputan tidak boleh kosong",
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                surat_jalan_merah_upload_name: {
                    required: "inputan tidak boleh kosong",
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                surat_jalan_hijau_upload_name: {
                    required: "inputan tidak boleh kosong",
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                copy_po_upload_name: {
                    required: "inputan tidak boleh kosong",
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                surat_jalan_asli_upload_name: {
                    required: "inputan tidak boleh kosong",
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                btb_upload_name: {
                    required: "inputan tidak boleh kosong",
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                copy_po_manual_upload_name: {
                    required: "inputan tidak boleh kosong",
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                tanda_terima_upload_name: {
                    required: "inputan tidak boleh kosong",
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
            }
        });
        $('#form-edit').validate({
            rules: {
                no_invoice: {
                    required: true,
                },
                invoice_upload_name: {
                    filesize: 1048576,
                },
                pajak_upload_name: {
                    filesize: 1048576,
                },
                surat_jalan_merah_upload_name: {
                    filesize: 1048576,
                },
                surat_jalan_hijau_upload_name: {
                    filesize: 1048576,
                },
                copy_po_upload_name: {
                    filesize: 1048576,
                },
                surat_jalan_asli_upload_name: {
                    filesize: 1048576,
                },
                btb_upload_name: {
                    filesize: 1048576,
                },
                copy_po_manual_upload_name: {
                    filesize: 1048576,
                },
                tanda_terima_upload_name: {
                    filesize: 1048576,
                },
            },
            messages: {
                no_invoice: {
                    required: "No Invoice tidak boleh kosong",
                },
                invoice_upload_name: {
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                pajak_upload_name: {
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                surat_jalan_merah_upload_name: {
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                surat_jalan_hijau_upload_name: {
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                copy_po_upload_name: {
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                surat_jalan_asli_upload_name: {
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                btb_upload_name: {
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                copy_po_manual_upload_name: {
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
                tanda_terima_upload_name: {
                    filesize: "Ukuran file tidak boleh melebihi 1 MB",
                },
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
            }
        });
        $("#example1 tbody").on('click', ".update", function(){
            var id = $(this).data('id');
            var url = $("#url").html();
            $.ajax({
                url :url+'/'+id,
                type :"get",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType : 'json',
                beforeSend:function(){
                    $('#form-edit')[0].reset();
                },
                success:function(data){
                    $("#id_invoice").val(data.id);
                    $("#no_invoice_update").val(data.no_invoice);
                    $("#modal-update").modal('show');
                }
            });
        })

        $("#example1 tbody").on('click', ".delete", function(){
            Swal.fire({
              title: 'Data Akan Di Hapus',
              text: "Yakin akan menghapus data ini",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'OK'
            }).then((result) => {
              if (result.isConfirmed) {
                var id = $(this).data('id');
                var url = $("#urldelete").html();
                window.location.href = url+'/'+id;
              }
            });
        });

        $("#example1 tbody").on('click', ".bayar", function(){
            Swal.fire({
              title: 'Peringatan',
              text: "Pastikan invoice ini sudah lunas sebelum memilih bayar",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'OK'
            }).then((result) => {
              if (result.isConfirmed) {
                var id = $(this).data('id');
                var url = $("#urlbayar").html();
                window.location.href = url+'/'+id;
              }
            });
        })
    })
</script>
@endsection