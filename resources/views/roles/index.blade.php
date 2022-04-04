@extends('layouts.master')
@section('title','Role')
@section('title_wrapper','Role')
@section('breadcrumb','Managemen Pengguna')
@section('breadcrumb_active','Role')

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
                              <th>Role</th>
                              <th>Permission</th>
                              <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($roles) > 0)
                            @foreach($roles as $row)
                            <tr>
                                <td>{{$row->name}}</td>
                                @php
                                $id = $row->id;
                                $rolePermissions = \Spatie\Permission\Models\Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")->where("role_has_permissions.role_id",$id)->get();
                                @endphp
                                <td>
                                    @if(count($rolePermissions) > 0)
                                    @foreach($rolePermissions as $r)
                                    <span class="badge badge-info">{{$r->name}}</span>
                                    @endforeach
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-success update" data-id="{{$row->id}}">Update</button>
                                        <button type="button" class="btn btn-sm btn-info permission" data-id="{{$row->id}}">Permission</button>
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
                <h4 class="modal-title">Role</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-add" method="POST" action="{{route('roles.store')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Role</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Nama Role</label>
                                <div class="col-9">
                                    <input type="text" name='name' class="form-control" placeholder="Input nama role">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="permission" class="col-3 col-form-label">Permission</label>
                                <div class="col-9">
                                    <select class="select2 form-control" name="permission[]" multiple>
                                        @if(count($permission) > 0)
                                        @foreach($permission as $id => $value)
                                            <option value="{{$id}}">{{$value}}</option>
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
                <h4 class="modal-title">Role</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-edit" method="post" action="{{route('roles.update')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Update Role</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Role</label>
                                <div class="col-9">
                                    <input type="hidden" name="id" id="id_update">
                                    <input type="text" name='name' id="name_update" class="form-control" placeholder="Role">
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

<!-- Modal update Permission-->
<div class="modal fade" id="modal-permission" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Role Permission</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-permission" method="post" action="{{route('roles.updaterole')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Update Role Permission</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="permission" class="col-3 col-form-label">Permission</label>
                                <div class="col-9">
                                    <input type="hidden" name="id_roleupdate" id="id_roleupdate">
                                    <select class="select2 form-control" name="permission[]" multiple id="permissionupdate">
                                        @if(count($permissionupdate) > 0)
                                        @foreach($permissionupdate as $id => $value)
                                            <option value="{{$id}}">{{$value}}</option>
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
                <button type="submit" class="btn btn-info">simpan</button>
            </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->
<div id="url" style="display:none;">{{url('roles/edit/')}}</div>
<div id="urldelete" style="display:none;">{{url('roles/delete/')}}</div>
<div id="urlshow" style="display:none;">{{url('roles/show')}}</div>
@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        var table = $('#example1').DataTable();
        $('#form-add').validate({
            rules: {
                name: {
                    required: true,
                },
            },
            messages: {
                name: {
                    required: "Nama permission tidak boleh kosong"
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
                name: {
                    required: true,
                },
            },
            messages: {
                name: {
                    required: "Nama permission tidak boleh kosong"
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
        $("#example1 tbody").on('click', '.update', function(){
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
                    $("#name_update").val(data.name);
                    $("#modal-update").modal('show');
                }
            });
        })
        $("#example1 tbody").on('click', '.delete', function(){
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
        $("#example1 tbody").on('click', '.permission', function(){
            var id = $(this).data('id');
            var url = $("#urlshow").html();
            $.ajax({
                url :url+'/'+id,
                type :"get",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType : 'json',
                beforeSend:function(){
                    $('#form-permission')[0].reset();
                },
                success:function(data){
                    $("#id_roleupdate").val(data[0].role_id);
                    var val = [];
                    if (data != null) {
                        $.each(data, function(index, value){
                            val.push(value.permission_id);
                        });
                    }
                    $('#permissionupdate').val(val).change();
                    $("#modal-permission").modal('show');
                }
            });
        })

    })
</script>
@endsection