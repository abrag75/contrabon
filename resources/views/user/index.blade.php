@extends('layouts.master')
@section('title','User')
@section('title_wrapper','User')
@section('breadcrumb','Managemen User')
@section('breadcrumb_active','User')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col-8 row">
                    <div class="col-4">
                        <button type="button" class="btn btn-block bg-gradient-secondary btn-sm"  data-toggle="modal" data-target="#modal-default"><span class="fa fa-plus"></span> Tambah</button>
                    </div>
                </div>
            </div>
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
                            @if(count($data) > 0)
                            @foreach($data as $row)
                            <tr>
                                <td>{{$row->nik}}</td>
                                <td>{{$row->name}}</td>
                                <td>{{$row->divisi->divisi ?? ''}}</td>
                                <td>{{$row->email}}</td>
                                <td>
                                    @if($row->flag_pimpinan == '1')
                                    Kepala
                                    @endif
                                </td>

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
                <h4 class="modal-title">User</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-add" method="POST" action="{{route('user.store')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambah User</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="nik" class="col-3 col-form-label">NIK</label>
                                <div class="col-9">
                                    <input type="text" name='nik' class="form-control" placeholder="Input NIK">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Nama User</label>
                                <div class="col-9">
                                    <input type="text" name='name' class="form-control" placeholder="Input Nama user">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="id_divisi" class="col-3 col-form-label">Divisi</label>
                                <div class="col-9">
                                    <select class="form-control select2" style="width: 100%;" name="id_divisi">
                                        @if($divisi != null)
                                        @foreach($divisi as $id => $divisi)
                                        <option value="{{$divisi->id}}">{{$divisi->divisi}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="role" class="col-3 col-form-label">Role</label>
                                <div class="col-9">
                                    <select class="form-control select2" style="width: 100%;" name="role">
                                        @if($role != null)
                                        @foreach($role as $id => $role)
                                        <option value="{{$role->id}}">{{$role->name}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="email" class="col-3 col-form-label">Email</label>
                                <div class="col-9">
                                    <input type="email" name='email' class="form-control" placeholder="Input email">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="password" class="col-3 col-form-label">Password</label>
                                <div class="col-9">
                                    <input type="password" name='password' class="form-control" placeholder="Input password">
                                </div>
                            </div>
                            <div class="form-group row">
                                <span class="col-3"></span>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" name="flag_pimpinan">
                                    <label class="form-check-label" for="flag_pimpinan">Jadikan Pimpinan</label>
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
            <form class="form-horizontal" id="form-edit" method="post" action="{{route('user.update')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Update User</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="nik" class="col-3 col-form-label">NIK</label>
                                <div class="col-9">
                                    <input type="hidden" name="id_update" id="id_update">
                                    <input type="text" name='nik' class="form-control" placeholder="Input NIK" id="nik">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Nama User</label>
                                <div class="col-9">
                                    <input type="text" name='name' class="form-control" placeholder="Input Nama user" id="nama_user">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="id_divisi" class="col-3 col-form-label">Divisi</label>
                                <div class="col-9">
                                    <select class="form-control select2" style="width: 100%;" name="id_divisi" id="divisi">
                                        @foreach($divisiupdate as $id => $value)
                                        <option value="{{$value->id}}">{{$value->divisi}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="role" class="col-3 col-form-label">Role</label>
                                <div class="col-9">
                                    <select class="form-control select2" style="width: 100%;" name="role" id="roleupdate">
                                        @if($updaterole != null)
                                        @foreach($updaterole as $id => $updaterole)
                                        <option value="{{$updaterole->id}}">{{$updaterole->name}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="email" class="col-3 col-form-label">Email</label>
                                <div class="col-9">
                                    <input type="email" name='email' class="form-control" placeholder="Input email" id="email">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="password" class="col-3 col-form-label">Password Baru</label>
                                <div class="col-9">
                                    <input type="password" name='password' class="form-control" placeholder="Input password">
                                </div>
                            </div>
                            <div class="form-group row">
                                <span class="col-3"></span>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" name="flag_pimpinan" id="flag_pimpinan">
                                    <label class="form-check-label" for="flag_pimpinan">Jadikan Pimpinan</label>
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
<div id="url" style="display:none;">{{url('user/edit/')}}</div>
<div id="urldelete" style="display:none;">{{url('user/delete/')}}</div>
@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        $('#example1').DataTable();
        $('#form-add').validate({
            rules: {
                nik: {
                    required: true,
                    number:true,
                },
                name: {
                    required: true,
                },
                id_divisi: {
                    required: true,
                },
                role: {
                    required: true,
                },
                email: {
                    required: true,
                    email:true,
                },
                password: {
                    required: true,
                }
            },
            messages: {
                nik: {
                    required: "Nama Divisi tidak boleh kosong",
                    number: "tidak boleh mengandung karakter huruf",
                },
                name: {
                    required: "Nama tidak boleh kosong",
                },
                id_divisi: {
                    required: "Pilih salah satu divisi",
                },
                role: {
                    required: "Pilih salah satu Role",
                },
                email: {
                    required: "email tidak boleh kosong",
                    email:"format email tidak valid",
                },
                password: {
                    required: "password tidak boleh kosong",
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
                nik: {
                    required: true,
                    number:true,
                },
                name: {
                    required: true,
                },
                id_divisi: {
                    required: true,
                },
                role: {
                    required: true,
                },
                email: {
                    required: true,
                    email:true,
                },
            },
            messages: {
                nik: {
                    required: "Nama Divisi tidak boleh kosong",
                    number: "tidak boleh mengandung karakter huruf",
                },
                name: {
                    required: "Nama tidak boleh kosong",
                },
                id_divisi: {
                    required: "Pilih salah satu divisi",
                },
                role: {
                    required: "Pilih salah Role",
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
        $("#example1 tbody").on('click','.update', function(){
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
                    $("#nik").val(data.nik);
                    $("#nama_user").val(data.name);
                    $("#divisi").val(data.id_divisi).change();
                    $("#roleupdate").val(data.role_id).change();
                    $("#email").val(data.email);
                    if (data.flag_pimpinan == '1') {
                        $("#flag_pimpinan").prop('checked',true);
                    }else{
                        $("#flag_pimpinan").prop('checked',false);
                    }
                    $("#modal-update").modal('show');
                }
            });
        });

        $("#example1 tbody").on('click','.delete', function(){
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