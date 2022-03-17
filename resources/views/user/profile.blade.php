@extends('layouts.master')
@section('title','Profile')
@section('title_wrapper','Profile')
@section('breadcrumb','Profile')
@section('breadcrumb_active','Profile')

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
                              <th>Nik</th>
                              <th>Nama</th>
                              <th>Divisi</th>
                              <th>email</th>
                              <th>is Pimpinan</th>
                              <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{$data->nik}}</td>
                                <td>{{$data->name}}</td>
                                <td>{{$data->divisi->divisi ?? ''}}</td>
                                <td>{{$data->email}}</td>
                                <td>
                                    @if($data->flag_pimpinan == '1')
                                    Kepala
                                    @endif
                                </td>

                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-success update" data-id="{{$data->id}}">Update</button>
                                    </div>
                                </td>
                            </tr>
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

<!-- Modal update -->
<div class="modal fade" id="modal-update" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">User</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-edit" method="post" action="{{route('user.updateprofile')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Update User</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Nama User</label>
                                <div class="col-9">
                                    <input type="hidden" name="id_update" id="id_update">
                                    <input type="text" name='name' class="form-control" placeholder="Input Nama user" id="nama_user">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="email" class="col-3 col-form-label">Email</label>
                                <div class="col-9">
                                    <input type="email" name='email' class="form-control" placeholder="Input email" id="email">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="password" class="col-3 col-form-label">Ganti Password</label>
                                <div class="col-9">
                                    <input type="password" name='password' class="form-control" placeholder="Input password">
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
<div id="url" style="display:none;">{{route('user.edit.profile')}}</div>
@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        $('#example1').DataTable();
        $('#form-edit').validate({
            rules: {
                name: {
                    required: true,
                },
                id_divisi: {
                    required: true,
                },
                email: {
                    required: true,
                    email:true,
                },
            },
            messages: {
                name: {
                    required: "Nama tidak boleh kosong",
                },
                id_divisi: {
                    required: "Pilih salah satu divisi",
                },
                email: {
                    required: "email tidak boleh kosong",
                    email:"format email tidak valid",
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
                url :url,
                // +'/'+id,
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
                    $("#nama_user").val(data.name);
                    $("#divisi").val(data.id_divisi).change();
                    $("#email").val(data.email);
                    $("#modal-update").modal('show');
                }
            });
        })
    })
</script>
@endsection