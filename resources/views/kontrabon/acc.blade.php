@extends('layouts.master')
@section('title','Acc')
@section('title_wrapper','Acc')
@section('breadcrumb','Kontrabon')
@section('breadcrumb_active','Acc')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.theme.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.min.css')}}">
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                              <th width="10px">No</th>
                              <th>No Kontrabon</th>
                              <th>Tanggal</th>
                              <th>Jenis Suplier</th>
                              <th>Nama Suplier</th>
                              <th>Jumlah Tagihan</th>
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
                                <td>
                                    @php 
                                        $jmltagihan = App\Invoice::where('id_kontrabon',$row->id)->where('flag_split',0)->sum('nominal_invoice');
                                    @endphp
                                    {{number_format($jmltagihan)}}
                                    {{-- {{number_format($row->jumlah_tagihan)}} --}}
                                </td>
                                <td>
                                    @if($row->tanggal_bayar != null)
                                    {{date('d/m/Y', strtotime($row->tanggal_bayar))}}
                                    @endif
                                    @if($row->tanggal_bayar2 != null)
                                    {{date('d/m/Y', strtotime($row->tanggal_bayar2))}}
                                    @endif
                                    @if($row->tanggal_bayar3 != null)
                                    {{date('d/m/Y', strtotime($row->tanggal_bayar3))}}
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{route('invoice', $row->id)}}" class="btn btn-sm btn-info"><span>Invoice</span></a>
                                        @if($row->status == 2)
                                            @can('menu_acc_CB')
                                                <button type="button" class="btn btn-sm btn-primary acc" data-id="{{$row->id}}">Acc</button>
                                                <button type="button" class="btn btn-sm btn-danger tolak" data-id="{{$row->id}}">Tolak</button>
                                            @endcan
                                        @endif
                                        @if($row->status == 4)
                                            @can('acc_direktur')
                                                <button type="button" class="btn btn-sm btn-primary terima_direktur" data-id="{{$row->id}}">Acc</button>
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

                <form class="form-horizontal" id="form-acc" method="POST" action="{{route('Acckontrabon.store')}}" style="display:none;">
                    @csrf
                    <input type="hidden" name="id" id="id">
                </form>

                <form class="form-horizontal" id="form-terima_direktur" method="POST" action="{{route('Acckontrabon.terima.direktur')}}" style="display:none;">
                    @csrf
                    <input type="hidden" name="id_terima" id="id_terima">
                    <input type="hidden" name="alasan" id="ditolak">
                    <input type="hidden" name="flag" id="flag_acc">
                </form>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->

<!-- Modal add -->
<div class="modal fade" id="modal-default" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Kontrabon</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-add" method="POST" action="{{route('Acckontrabon.store')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Acc Kontrabon</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <input type="hidden" name="id" id="id">
                                <label for="jenis" class="col-6 col-form-label">Tanggal Bayar</label>
                                <div class="col-6">
                                    <input type="text" id="tanggal_bayar" name="tanggal_bayar">
                                </div>
                            </div>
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

<!-- Modal alasan tolak -->
<div class="modal fade" id="modal-tolak" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tolak Kontrabon</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-tolak" method="POST" action="{{route('Acckontrabon.tolak')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tolak Kontrabon</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <input type="hidden" name="id" id="id-tolak">
                                <label for="alasan" class="col-6 col-form-label">Alasan</label>
                                <textarea name="alasan" class="form-control"></textarea>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-info simpan-tolak">Tolak</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end alasan tolak -->

<div id="urldelete" style="display:none;">{{url('kontrabon/delete/')}}</div>
<div id="urlinvoice" style="display: none;">{{url('kontrabon/data/invoice')}}</div>
@endsection
@section('js')
<script type="text/javascript" src="{{asset('plugins/autonumeric/autoNumeric.js')}}"></script>
<script type="text/javascript" src="{{asset('plugins/jquery-ui/jquery-ui.js')}}"></script>
@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        $('#example1').DataTable();
        $('#tanggal_bayar').datepicker({dateFormat: 'dd-mm-yy'});
        $('#form-add').validate({
            rules: {
                tanggal_bayar: {
                    required: true,
                },
            },
            messages: {
                tanggal_bayar: {
                    required: "Tanggal bayar tidak boleh kosong",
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
                    $("#jumlah_tagihan").val(data.jumlah_tagihan);
                    $("#modal-update").modal('show');
                }
            });
        })
        $("#example1 tbody").on('click', ".acc", function(){
            Swal.fire({
              title: 'Peringatan',
              text: "Yakin akan melakukan acc untuk Kontrabon ini",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'OK'
            }).then((result) => {
              if (result.isConfirmed) {
                var id = $(this).data('id');
                $("#id").val(id);
                $("#form-acc").submit();
                // $("#modal-default").modal('show');
              }
            });
        });
        $("#example1 tbody").on('click', ".tolak", function(){
            $("#id-tolak").val($(this).data('id'));
            $("#modal-tolak").modal('show');
        });

        $('body').on('click', '.simpan-tolak', function () {
            Swal.fire({
              title: 'Peringatan',
              text: "Yakin akan menolak Kontrabon ini",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'Tolak'
            }).then((result) => {
              if (result.isConfirmed) {
                $("#form-tolak").submit();
                // $("#modal-default").modal('show');
              }
            });
        })
        $("#example1 tbody").on('click', ".terima_direktur", function(){
            Swal.fire({
                title: 'Peringatan',
                text: "Kontrabon Akan di Acc oleh Direktur",
                icon: 'question',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'OK',
                denyButtonText: `Tolak`,
            }).then((result) => {
                if (result.isConfirmed) {
                var id = $(this).data('id');
                $("#id_terima").val(id);
                $("#ditolak").val("");
                $("#flag_acc").val("");
                $("#flag_acc").val("1");
                $("#form-terima_direktur").submit();
                } else if (result.isDenied) {
                Swal.fire({
                    title: 'Tolak Kontrabon',
                    text: "kontrabon ini akan di tolak ?",
                    icon: 'warning',
                    input : 'text',
                    inputPlaceholder:'Masukan keterangan tolak',
                    showCancelButton: true,
                    confirmButtonText: 'Ok',
                }).then((result) => {
                    if (result.isConfirmed) {
                    var id = $(this).data('id');
                    $("#id_terima").val(id);
                    $("#ditolak").val("");
                    $("#ditolak").val(result.value);
                    $("#flag_acc").val("");
                    $("#flag_acc").val("2");
                    $("#form-terima_direktur").submit();
                    }
                })

                }
            });
        });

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

            }else if(jenis === 'po'){

            }else{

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
        }
    })
</script>
@endsection