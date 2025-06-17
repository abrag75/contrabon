@extends('layouts.master')
@section('title','Tagihan')
@section('title_wrapper','Tagihan')
@section('breadcrumb','Tagihan')
@section('breadcrumb_active','Tagihan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <!-- /.card-header -->
            <div class="card-body">
                <div class="alert alert-info">
                    <input type="hidden" id="ischange" value="{{ $ischange }}">
                    <p>Jika ada pertanyaan mohon hubungi Finance di email : </p>
                    <ul>
                        <li><a href="mailto:finance1@unitamasarimas.co.id">finance1@unitamasarimas.co.id</a>/ Whatsapp Only : 081291618114</li>
                        <li><a href="mailto:finance1@unitamasarimas.co.id">logistics@unitamasarimas.co.id</a></li>
                        <li><a href="mailto:finance1@unitamasarimas.co.id">logistic.distribusi@unitamasarimas.co.id</a></li>
                    </ul>
                </div>
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped" data-url="{{ route('tagihan.index') }}">
                        <thead>
                            <th>PIC</th>
                            <th>Tanggal Kontrabon</th>
                            <th>Tanggal Faktur</th>
                            <th>Tanggal Bayar</th>
                            <th>No Invoice</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Note</th>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <!-- Modal update -->
                <div class="modal fade" id="modal-update" aria-hidden="true" data-backdrop="static" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Password</h4>
                            </div>
                            <!-- form start -->
                            <form class="form-horizontal" id="form-edit" method="post" action="{{route('user.updatepassword')}}">
                                @csrf
                                <div class="modal-body">
                                    <div class="card card-info">
                                        <div class="card-header">
                                            <p>Mohon lakukan penggantian password untuk pertama kali login</p>
                                        </div>
                                        <!-- /.card-header -->
                                        <div class="card-body">
                                            <div class="form-group row">
                                                <label for="password" class="col-4 col-form-label">Password Baru</label>
                                                <div class="col-8">
                                                    <input type="password" name='password' id="password" class="form-control" placeholder="Input password">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="password" class="col-4 col-form-label">Re-Type Password</label>
                                                <div class="col-8">
                                                    <input type="password" name='password_confirmation' class="form-control" placeholder="Input password">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.card-body -->
                                    </div>
                                </div>
                            <div class="modal-footer justify-content-between">
                                <button type="submit" class="btn btn-info">simpan</button>
                            </div>
                            </form>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <!-- end modal -->
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->
@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        $('#example1').DataTable({
          processing: true,
          serverSide: true,
          stateSave: true,
          headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
          ajax: $('#example1').data('url'),
               columns: [
                {data: 'pic', name: 'pic', className:'text-nowrap'},
                {data: 'tanggal_kontrabon', name: 'tanggal_kontrabon', className:'text-nowrap'},
                {data: 'tgl_faktur', name: 'tgl_faktur', className:'text-nowrap'},
                {data: 'tgl_bayar', name: 'tgl_bayar', className:'text-nowrap'},
                {data: 'no_invoice', name: 'no_invoice', className:'text-nowrap'},
                {data: 'nominal_invoice', name: 'nominal', className:'text-nowrap'},
                {data: 'status', name: 'status', className:'text-nowrap'},
                {data: 'note', name: 'note', className:'text-nowrap'},
               ],
               orderCellsTop: true,
               orderable: true, 
               searchable: true,
            //    dom: 'Blfrtip',
            //    buttons:["copy", "csv", "excel", "pdf", "print", "colvis"],
        });

        $('#form-edit').validate({
            rules: {
                password: {
                    required: true,
                    minlength: 8
                },
                password_confirmation: {
                    required: true,
                    minlength: 8,
                    equalTo: "#password"
                },
            },
            messages: {
                password: {
                    required: "Tidak boleh kosong",
                    minlength: "Minimal 8 karakter"
                },
                password_confirmation: {
                    required: "Tidak boleh kosong",
                    equalTo: "Password tidak sama"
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

        if ($('#ischange').val() == 1) {
            $("#modal-update").modal('show');
        }
    });
</script>
@endsection