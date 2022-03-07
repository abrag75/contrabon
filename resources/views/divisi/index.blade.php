@extends('layouts.master')
@section('title','Divisi')
@section('title_wrapper','Divisi')
@section('breadcrumb','Managemen User')
@section('breadcrumb_active','Divisi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col-8 row">
                    <div class="col-4">
                        <button type="button" class="btn btn-block bg-gradient-secondary btn-sm"  data-toggle="modal" data-target="#modal-default"><span class="fa fa-plus"></span> Tambah</button>
                    </div>
                    <div class="col-4">
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                              <th width="5px">No</th>
                              <th>Divisi</th>
                              <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($data) > 0)
                            @php $no = 1; @endphp
                            @foreach($data as $row)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{$row->divisi}}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-success update" data-id="{{$row->id}}">Update</button>
                                        <button type="button" class="btn btn-sm btn-danger delete" data-id="{{$row->id}}">Hapus</button>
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
                <h4 class="modal-title">Divisi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-add" method="POST" action="{{route('divisi.store')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Divisi</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Divisi</label>
                                <div class="col-9">
                                    <input type="text" name='divisi' class="form-control" placeholder="Input Divisi">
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

<!-- Modal update -->
<div class="modal fade" id="modal-update" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Divisi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-edit" method="post" action="{{route('divisi.update')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Update Divisi</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Divisi</label>
                                <div class="col-9">
                                    <input type="hidden" name="id" id="id_update">
                                    <input type="text" name='divisi' id="name_update" class="form-control" placeholder="Input Divisi">
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-info">simpan</button>
            </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->
<div id="url" style="display:none;">{{url('divisi/edit/')}}</div>
<div id="urldelete" style="display:none;">{{url('divisi/delete/')}}</div>
@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        $('#example1').DataTable();
        $('#form-add').validate({
            rules: {
                divisi: {
                    required: true,
                },
            },
            messages: {
                divisi: {
                    required: "Nama Divisi tidak boleh kosong"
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
                divisi: {
                    required: true,
                },
            },
            messages: {
                divisi: {
                    required: "Nama Divisi tidak boleh kosong"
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
        $(".update").click(function(){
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
                    $("#name_update").val(data.divisi);
                    $("#modal-update").modal('show');
                }
            });
        })
        $(".delete").click(function(){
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
    })
</script>
@endsection