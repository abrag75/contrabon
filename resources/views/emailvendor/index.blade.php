@extends('layouts.master')
@section('title','Email Vendor')
@section('title_wrapper','Email Vendor')
@section('breadcrumb','Email')
@section('breadcrumb_active','Email Vendor')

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
                                <th>Code</th>
                                <th>Vendor</th>
                                <th>Email</th>
                                <th>CC</th>
                                <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vendor as $row)
                            <tr>
                                <td>{{ $row->companyid }}</td>
                                <td>{{ $row->supplier }}</td>
                                <td>{{ $row->email }}</td>
                                <td>
                                    @forelse ($row->ccEmail as $item)
                                    <span class="badge badge-info mr-1 mb-1">{{ $item->email }}</span>
                                    @empty
                                    @endforelse
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-success update" data-id="{{$row->id}}">Update</button>
                                        <button type="button" class="btn btn-sm btn-danger delete" data-id="{{$row->id}}">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            @endforelse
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
                <h4 class="modal-title">Email Supplier</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-add" method="POST" action="{{route('emailvendor.store')}}">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Email</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="code" class="col-3 col-form-label">Code</label>
                                <div class="col-9">
                                    <input type="text" name='code' class="form-control" placeholder="Input Supplier">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="supplier" class="col-3 col-form-label">Supplier</label>
                                <div class="col-9">
                                    <input type="text" name='supplier' class="form-control" placeholder="Input Supplier">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="email" class="col-3 col-form-label">Email</label>
                                <div class="col-9">
                                    <input type="email" name='email' class="form-control" placeholder="Input Email">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="cc" class="col-3 col-form-label">Email CC</label>
                                <div class="col-9">
                                    <button type="button" class="btn btn-sm btn-success mb-3" id="btn-add-item">
                                        <i class="fa fa-plus"></i> Tambah Email CC
                                    </button>
                                    <div class="repeater" style="display: none;">
                                        <div data-repeater-list="emails">
                                            <div data-repeater-item class="mb-3">
                                                <div class="input-group">
                                                    <input type="text" name="email" class="form-control"/>
                                                    <button data-repeater-delete class="btn btn-outline-danger" type="button">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <input data-repeater-create type="button" class="d-none" id="btn-internal-add"/>
                                    </div>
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
<div class="modal fade" id="modal-update">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Email Supllier</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-edit" method="post" action="{{route('emailvendor.update',':id')}}">
                <input type="hidden" id="url" value="{{route('emailvendor.update',':id')}}">
                <input type="hidden" id="urldelete" value="{{route('emailvendor.destroy',':id')}}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Update Email</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="code" class="col-3 col-form-label">Code</label>
                                <div class="col-9">
                                    <input type="text" name='code' id="code" class="form-control" placeholder="Input Supplier">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="supplier" class="col-3 col-form-label">Supplier</label>
                                <div class="col-9">
                                    <input type="text" name='supplier' id="supplier_update" class="form-control" placeholder="Input Supplier">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="email" class="col-3 col-form-label">Email</label>
                                <div class="col-9">
                                    <input type="email" name='email' id="email_update" class="form-control" placeholder="Input Email">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="cc" class="col-3 col-form-label">Email CC</label>
                                <div class="col-9">
                                    <button type="button" class="btn btn-sm btn-success mb-3" id="btn-add-item-update">
                                        <i class="fa fa-plus"></i> Tambah Email CC
                                    </button>
                                    <div class="repeater">
                                        <div data-repeater-list="emails">
                                            <div data-repeater-item class="mb-3">
                                                <div class="input-group">
                                                    <input type="text" name="email" class="form-control"/>
                                                    <button data-repeater-delete class="btn btn-outline-danger" type="button">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <input data-repeater-create type="button" class="d-none" id="btn-internal-add-update"/>
                                    </div>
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
{{-- <div id="url" style="display:none;">{{route('vendoremail/edit/')}}</div> --}}
{{-- <div id="urldelete" style="display:none;">{{route('vendoremail/delete/')}}</div> --}}
@endsection
@section('js')
<script src="https://cdn.jsdelivr.net/npm/jquery.repeater@1.2.1/jquery.repeater.min.js"></script>
@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        $('#example1').DataTable();
        $('#form-add').validate({
            rules: {
                supplier: {
                    required: true,
                },
                email: {
                    required: true,
                    email:true,
                },
            },
            messages: {
                supplier: {
                    required: "Nama Divisi tidak boleh kosong"
                },
                email: {
                    required: "Nama Divisi tidak boleh kosong",
                    email: " Format Email Salah"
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

        $('.repeater').repeater({
            show: function () {
                $(this).slideDown();
            },
            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            },
            isFirstItemUndeletable: false
        });

        $("#btn-add-item").click(function() {
            $('.repeater').show();
            $("#btn-internal-add").trigger("click");
        });

        $("#btn-add-item-update").click(function() {
            $("#btn-internal-add-update").trigger("click");
        })

        $('#form-edit').validate({
            rules: {
                supplier: {
                    required: true,
                },
                email: {
                    required: true,
                    email:true,
                },
            },
            messages: {
                supplier: {
                    required: "Nama Supplier tidak boleh kosong"
                },
                email: {
                    required: "Nama Supplier tidak boleh kosong",
                    email: " Format Email Salah"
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

        $('#example1 tbody').on('click', '.update', function () {
            $("#form-edit")[0].reset();
            $("#form-edit").attr('action').replace(':id', $(this).data('id'));
            var row = $(this).closest('tr');
            var code = row.find('td').eq(0).html();
            var supplier = row.find('td').eq(1).html();
            var email = row.find('td').eq(2).html();
            var repeater = $('.repeater');
            $('[data-repeater-item]').remove();
            row.find('td').eq(3).find('.badge').each(function () {
                var ccEmail = $(this).text().trim();
                repeater.find('[data-repeater-create]').trigger('click');
                var lastItem = $('[data-repeater-item]').last();
                lastItem.find('input[name*="[email]"]').val(ccEmail);
            });
            $("#code").val(code);
            $("#supplier_update").val(supplier);
            $("#email_update").val(email);
            var url = $("#form-edit").attr('action').replace(':id',$(this).data('id'));
            $("#form-edit").attr('action',url);
            $("#modal-update").modal('show');
        });

        $('#example1 tbody').on('click', '.delete', function () {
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
                var url = $("#urldelete").val().replace(':id',id);
                var notif = false;
                var message = '';
                var selector = $(this);
                $.ajax({
                  url: url,
                  type: 'DELETE',
                  headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                  dataType:'json',
                  beforeSend:function(){},
                  success:function(data){
                    message = data.message;
                    if (data.info == 'success') {
                        selector.closest('tr').remove();
                    }
                  },
                  error:function(xhr, status, error){
                    notif = true;
                    message  = error;
                  },
                  complete:function(){
                    if (notif) {
                        Swal.fire({
                            title: 'Gagal Hapus',
                            text: message,
                            icon: 'error',
                        })
                    }
                  }
                });

              }
            });
        });
    })
</script>
@endsection
