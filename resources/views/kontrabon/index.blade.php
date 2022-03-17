@extends('layouts.master')
@section('title','Kontrabon')
@section('title_wrapper','Kontrabon')
@section('breadcrumb','Kontrabon')
@section('breadcrumb_active','Kontrabon')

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
                              <th>Tanggal Bayar</th>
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
                                <td>{{$row->tanggal_bayar}}</td>
                                <td>
                                    <div class="btn-group ">
                                        <a href="{{route('invoice', $row->id)}}" class="btn btn-sm btn-info"><span>Invoice</span></a>
                                        @if($row->status < 1)
                                        @can('tambah_contrabon')
                                            <button type="button" class="btn btn-sm btn-success update" data-id="{{$row->id}}">Update</button>
                                            <button type="button" class="btn btn-sm btn-primary acc" data-id="{{$row->id}}">Acc</button>
                                            <button type="button" class="btn btn-sm btn-danger delete" data-id="{{$row->id}}">Hapus</button>
                                        @endcan
                                        @elseif($row->status == 2)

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
                                                    @if($row->status < 3)
                                                        <button type="button" class="btn btn-sm btn-danger selesai selesai{{$row->id}}" data-id="{{$row->id}}">Selesai</button>
                                                    @endif
                                                @endcan
                                            @else
                                                <button type="button" class="btn btn-sm btn-success teruskan" data-id="{{$row->id}}">Teruskan</button>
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
                            
                            <div class="form-group row">
                                <label class="col-6 col-form-label">Kelangkapan Dokumen</label>
                                <div class="col-6"></div>
                            </div>
                            <div class="form-group row invoice" style="display:none;">
                                <label class="col-6 col-form-label"></label>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input type="checkbox" name="totaldocuments[]" class="form-check-input isinvoice">
                                        <label class="form-check-label">Invoice</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row pajak" style="display:none;">
                                <label for="pajak" class="col-6 col-form-label"></label>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input type="checkbox" name="totaldocuments[]" class="form-check-input ispajak">
                                        <label class="form-check-label">Faktur Pajak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row surat_jalan" style="display:none;">
                                <label for="surat_jalan" class="col-6 col-form-label"></label>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input type="checkbox" name="totaldocuments[]" class="form-check-input issurat_jalan">
                                        <label class="form-check-label">Surat Jalan Merah</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row surat_jalan_hijau" style="display:none;">
                                <label for="surat_jalan_hijau" class="col-6 col-form-label"></label>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input type="checkbox" name="totaldocuments[]" class="form-check-input issurat_jalan_hijau">
                                        <label class="form-check-label">Surat Jalan Hijau</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row copy_po" style="display:none;">
                                <label for="copy_po" class="col-6 col-form-label"></label>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input type="checkbox" name="totaldocuments[]" class="form-check-input iscopy_po">
                                        <label class="form-check-label">Copy PO</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row surat_jalan_asli" style="display:none;">
                                <label for="surat_jalan_asli" class="col-6 col-form-label"></label>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input type="checkbox" name="totaldocuments[]" class="form-check-input issurat_jalan_asli">
                                        <label class="form-check-label">Surat Jalan Asli</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row btb" style="display:none;">
                                <label for="btb" class="col-6 col-form-label"></label>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input type="checkbox" name="totaldocuments[]" class="form-check-input isbtb">
                                        <label class="form-check-label">BTB Hijau</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row copy_po_manual" style="display:none;">
                                <label for="copy_po_manual" class="col-6 col-form-label"></label>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input type="checkbox" name="totaldocuments[]" class="form-check-input iscopy_po_manual">
                                        <label class="form-check-label">Copy PO Manual</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row tanda_terima" style="display:none;">
                                <label for="tanda_terima" class="col-6 col-form-label"></label>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input type="checkbox" name="totaldocuments[]" class="form-check-input istanda_terima">
                                        <label class="form-check-label">Surat Jalan/Tanda Terima</label>
                                    </div>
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
                            {{-- <div class="form-group row"> --}}
                                {{-- <label for="jenis" class="col-6 col-form-label">Jenis</label> --}}
                                {{-- <div class="col-6"> --}}
                                    {{-- <select class="form-control select2" style="width: 100%;" name="jenis" id="jenis_cb">
                                        @foreach($jenisupdate as $id => $jenis)
                                        <option value="{{$id}}">{{$jenis}}</option>
                                        @endforeach
                                    </select> --}}
                                {{-- </div> --}}
                            {{-- </div> --}}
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

<!-- end modal -->
<div id="url" style="display:none;">{{url('kontrabon/edit/')}}</div>
<div id="urldelete" style="display:none;">{{url('kontrabon/delete/')}}</div>
<div id="urlrequestacc" style="display:none;">{{url('kontrabon/request/acc')}}</div>
<div id="urlteruskan" style="display:none;">{{url('kontrabon/data')}}</div>
<div id="urlterima" style="display:none;">{{url('kontrabon/terima')}}</div>
<div id="urlselesai" style="display:none;">{{url('kontrabon/selesai')}}</div>
<div id="urlsendemail" style="display:none;">{{url('mail/send')}}</div>
<div id="urlredirect" style="display:none;">{{url('kontrabon/redirect')}}</div>

@endsection
@section('js')
<script type="text/javascript" src="{{asset('plugins/autonumeric/autoNumeric.js')}}"></script>
@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        $('#example1').DataTable();
        $('#form-add').validate({
            rules: {
                jenis: {
                    required: true,
                },
                supplier: {
                    required: true,
                },
                jumlah_tagihan: {
                    required: true,
                    number:true,
                }
            },
            messages: {
                jenis: {
                    required: "Pilih salah satu jenis",
                },
                supplier: {
                    required: "Nama supplier tidak boleh kosong",
                },
                jumlah_tagihan: {
                    required: "Tagihan tidak boleh kosong",
                    number:"tidak boleh mengandung karakter huruf",
                }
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
                jenis: {
                    required: true,
                },
                supplier: {
                    required: true,
                },
                jumlah_tagihan: {
                    required: true,
                    number:true,
                }
            },
            messages: {
                jenis: {
                    required: "Pilih salah satu jenis",
                },
                supplier: {
                    required: "Nama supplier tidak boleh kosong",
                },
                jumlah_tagihan: {
                    required: "Tagihan tidak boleh kosong",
                    number:"tidak boleh mengandung karakter huruf",
                }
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
        $('#form-teruskan').validate({
            rules:{
                pilih_invoice: {
                    required: true,
                },
            },
            messages: {
                pilih_invoice: {
                    required: 'Pilih salah satu invoice',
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
        })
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
                    $("#id_update").val(data.id);
                    $("#jenis_cb").val(data.jenis).change();
                    $("#supplier").val(data.supplier);
                    $("#jumlah_tagihan").val(formatCurrency(data.jumlah_tagihan));
                    $("#modal-update").modal('show');
                }
            });
        })
        $("#example1 tbody").on('click', ".acc", function(){
            Swal.fire({
              title: 'Peringatan',
              text: "Kontrabon akan di teruskan ke kepala",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'OK'
            }).then((result) => {
              if (result.isConfirmed) {
                var id = $(this).data('id');
                var url = $("#urlrequestacc").html();
                window.location.href = url+'/'+id;
              }
            });
        });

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
        $("#example1 tbody").on('click', ".teruskan", function(){
            var id = $(this).data('id');
            var url = $("#urlteruskan").html();
            $.ajax({
                url :url,
                type :"post",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data:{id:id},
                dataType : 'json',
                beforeSend:function(){
                    $('#form-teruskan')[0].reset();
                },
                success:function(data){
                    var html = '';
                    $.each(data, function(index, value){
                        html += '<div class="form-group row">'
                        html += '<div class="col-6">'
                        html += '<div class="form-check">'
                        html += '<input type="checkbox" name="no_invoice[]" class="form-check-input" value="'+value.id+'">'
                        html +='<label class="form-check-label">'+value.no_invoice+'</label>'
                        html +='</div>'
                        html +='</div>'
                        html +='</div>'
                    });
                    $("#id_kontrabon_teruskan").val(data[0].id_kontrabon);
                    $("#invoiceperkontrabon").html(html);
                    $("#modal-teruskan").modal('show');
                }
            });
        });
        $("#pilih_invoice").change(function(){
            var select = $("#pilih_invoice option:selected").val();
            if (select == 'sebagian') {
                $("#invoiceperkontrabon").css('display','block');
            }else{
                $("#invoiceperkontrabon").css('display','none');
            }
        });

        $(".simpan_teruskan").click(function(){
            var select = $("#pilih_invoice option:selected").val();
            if (select == 'sebagian') {
                var inputarray = [];
                if ($("input[name='no_invoice[]']").is(':checked')) {
                    inputarray.push(1);
                };
                if (inputarray.length > 0) {
                    $("#form-teruskan").submit();
                }else{
                    Swal.fire({
                      title: 'Peringatan',
                      text: "Harap pilih salah satu no invoice ",
                      icon: 'warning',
                    });
                }
            }else{
                $("#form-teruskan").submit();
            }
        });

        $("#example1 tbody").on('click', ".terima", function(){
            Swal.fire({
              title: 'Warning',
              text: "Yakin akan menerima Kontrabon ini beserta invoice nya",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    var id = $(this).data('id');
                    var url = $("#urlterima").html();
                    $.ajax({
                        url :url,
                        type :"post",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data:{id:id},
                        dataType : 'json',
                        beforeSend:function(){
                            $('.terima'+id).css('display','none');
                            $('#loadingterima').css('display','block');
                        },
                        success:function(data){
                            if (data == '1') {
                                location.reload();
                            }else{
                                $('#loadingterima').css('display','none');
                                $('.terima'+id).css('display','block');
                            }
                        }
                    });
                }
            });
        });

        $("#example1 tbody").on('click', ".selesai", function(){
            Swal.fire({
              title: 'Warning',
              text: "Yakin akan merubah status kontrabon ini menjadi selesai ? ",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    var id = $(this).data('id');
                    var url = $("#urlselesai").html();
                    $.ajax({
                        url :url+'/'+id,
                        type :"get",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        dataType : 'json',
                        beforeSend:function(){
                        },
                        success:function(data){
                            if (data == '1') {
                                var urlsend = $('#urlsendemail').html();
                                $.ajax({
                                    url :urlsend+'/'+id,
                                    type :"get",
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    beforeSend:function(){
                                        $(".data").css('display','none');
                                        $(".loading").css('display','block');
                                    },
                                    success:function(){
                                        window.location.href = $('#urlredirect').html()+'/'+id;
                                    }
                                });
                            }else{
                                Swal.fire({
                                  title: 'Peringatan',
                                  text: "Kontrabon Gagal Di Selesaikan",
                                  icon: 'danger'})
                            }
                        }
                    });
                }
            })
        })

        $("#jenis").change(function(){
            var jenis = $("#jenis option:selected").val();
            if (jenis === 'RM') {
            resetformjenis();
            $(".invoice").css('display','block');
            $(".pajak").css('display','block');
            $(".surat_jalan").css('display','block');
            $(".surat_jalan_hijau").css('display','block');
            }else if(jenis === 'supplier'){
            resetformjenis();
            $(".invoice").css('display','block');
            $(".pajak").css('display','block');
            $(".copy_po").css('display','block');
            $(".surat_jalan_asli").css('display','block');
            $(".btb").css('display','block');
            }else if(jenis === 'po'){
            resetformjenis();
            $(".invoice").css('display','block');
            $(".pajak").css('display','block');
            $(".copy_po_manual").css('display','block');
            $(".tanda_terima").css('display','block');
            }else{
            resetformjenis();
            }
        });
        $(".simpan").click(function(){
            var jenis = $("#jenis option:selected").val();
            var array = [];
            if (jenis === 'RM') {
                if ($(".isinvoice").is(':checked') == true) {
                    array.push(1);
                }
                if ($(".ispajak").is(':checked') == true) {
                    array.push(1);
                }
                if ($(".issurat_jalan").is(':checked') == true) {
                    array.push(1);
                }
                if ($(".issurat_jalan_hijau").is(':checked') == true) {
                    array.push(1);
                }
                if (array.length < 4) {
                    Swal.fire({
                      title: 'Peringatan',
                      text: "Kontrabon tidak dapat disimpan, mohon cek semua kelengkapan dokumen",
                      icon: 'warning',
                    });
                }else{
                    $("#form-add").submit();
                }
            }else if(jenis === 'supplier'){
                if ($(".isinvoice").is(':checked') == true) {
                    array.push(1);
                }
                if ($(".ispajak").is(':checked') == true) {
                    array.push(1);
                }
                if ($(".iscopy_po").is(':checked') == true) {
                    array.push(1);
                }
                if ($(".issurat_jalan_asli").is(':checked') == true) {
                    array.push(1);
                }
                if ($(".isbtb").is(':checked') == true) {
                    array.push(1);
                }
                if (array.length < 5) {
                    Swal.fire({
                      title: 'Peringatan',
                      text: "Kontrabon tidak dapat disimpan, mohon cek semua kelengkapan dokumen",
                      icon: 'warning',
                    });
                }else{
                    $("#form-add").submit();
                }
            }else if(jenis === 'po'){
                if ($(".isinvoice").is(':checked') == true) {
                    array.push(1);
                }
                if ($(".ispajak").is(':checked') == true) {
                    array.push(1);
                }
                if ($(".iscopy_po_manual").is(':checked') == true) {
                    array.push(1);
                }
                if ($(".istanda_terima").is(':checked') == true) {
                    array.push(1);
                }
                if (array.length < 4) {
                    Swal.fire({
                      title: 'Peringatan',
                      text: "Kontrabon tidak dapat disimpan, mohon cek semua kelengkapan dokumen",
                      icon: 'warning',
                    });
                }else{
                    $("#form-add").submit();
                }
            }else{
                Swal.fire({
                  title: 'Peringatan',
                  text: "Mohon Pilih Jenis Kontrabon",
                  icon: 'warning',
                });
            }
        });

        $('input[name="jumlah_tagihan"]').autoNumeric('init', {
            aSep: ',', 
            aDec: '.',
            aForm: true,
            vMax: '999999999',
            vMin: '-999999999'
        });

        function resetformjenis(){
            $(".invoice").css('display','none');
            $(".pajak").css('display','none');
            $(".surat_jalan").css('display','none');
            $(".surat_jalan_hijau").css('display','none');
            $(".copy_po").css('display','none');
            $(".surat_jalan_asli").css('display','none');
            $(".btb").css('display','none');
            $(".copy_po_manual").css('display','none');
            $(".tanda_terima").css('display','none');
            $(".isinvoice").prop('checked',false);
            $(".ispajak").prop('checked',false);
            $(".issurat_jalan").prop('checked',false);
            $(".issurat_jalan_hijau").prop('checked',false);
            $(".iscopy_po").prop('checked',false);
            $(".issurat_jalan_asli").prop('checked',false);
            $(".isbtb").prop('checked',false);
            $(".iscopy_po_manual").prop('checked',false);
            $(".istanda_terima").prop('checked',false);
        }

        function formatCurrency(angka, prefix){
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split           = number_string.split(','),
            sisa            = split[0].length % 3,
            rupiah          = split[0].substr(0, sisa),
            ribuan          = split[0].substr(sisa).match(/\d{3}/gi);
        
            // tambahkan titik jika yang di input sudah menjadi angka ribuan
            if(ribuan){
                separator = sisa ? ',' : '';
                rupiah += separator + ribuan.join(',');
            }
        
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
        }
    });
</script>
@endsection