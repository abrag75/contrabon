@extends('layouts.master')
@section('title','Ekspedisi')
@section('title_wrapper','Ekspedisi')
@section('breadcrumb','Ekspedisi')
@section('breadcrumb_active','Ekspedisi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col-8 row">
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-block bg-gradient-secondary btn-sm"  data-toggle="modal" data-target="#modal-input"><span class="fa fa-plus"></span> Tambah</button>
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" data-url="{{ route('ekspedition.index') }}" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Nama Ekspedisi</th>
                                <th>PIC</th>
                                <th>No Telp</th>
                                <th>Note</th>
                                <th><span class="fa fa-cogs text-center"></span></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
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
<div class="modal fade" id="modal-input" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Ekspedisi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-input" method="POST" action="{{ route('ekspedition.store') }}">
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Ekspedisi</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            {{-- <div class="form-group row">
                                <label for="code" class="col-3 col-form-label">Kode</label>
                                <div class="col-9">
                                    <input type="text" name='code' class="form-control" placeholder="Enter kode Ekspedisi">
                                </div>
                            </div> --}}
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Name</label>
                                <div class="col-9">
                                    <input type="text" name='name' class="form-control" placeholder="Enter Ekspedisi">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">PIC</label>
                                <div class="col-9">
                                    <input type="text" name='pic' class="form-control" placeholder="Enter area">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Telp</label>
                                <div class="col-9">
                                    <input type="text" name='telp' class="form-control" placeholder="Enter area">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Note</label>
                                <div class="col-9">
                                    <textarea name="note" class="form-control" cols="10" rows="5"></textarea>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-info" id="btn-save">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<!-- Modal update -->
<div class="modal fade" id="modal-edit" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Distributor</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-edit" method="post" action="#">
                @method('PUT')
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Update Ekspedisi</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Name</label>
                                <div class="col-9">
                                    <input type="text" id="name" name='name' class="form-control" placeholder="Enter Ekspedisi">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">PIC</label>
                                <div class="col-9">
                                    <input type="text" id="pic" name='pic' class="form-control" placeholder="Enter area">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Telp</label>
                                <div class="col-9">
                                    <input type="text" id="telp" name='telp' class="form-control" placeholder="Enter area">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Note</label>
                                <div class="col-9">
                                    <textarea name="note" id="note" class="form-control" cols="10" rows="5"></textarea>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-info" id="btn-update">simpan</button>
            </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

@endsection
@section('js')
    <script src="{{ asset(mix('js/ekspedition.js')) }}"></script>
@endsection
