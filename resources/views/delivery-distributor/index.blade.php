@extends('layouts.master')
@section('title','Delivery')
@section('title_wrapper','Delivery')
@section('breadcrumb','Ekspedisi')
@section('breadcrumb_active','Delivery')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col-8 row">
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-block bg-gradient-secondary btn-sm btn-add"  data-toggle="modal" data-target="#modal-input"><span class="fa fa-plus"></span> Tambah</button>
                    </div>
                    <div class="col-4">
                        <button type="button" class="btn btn-block bg-gradient-secondary btn-sm"  data-toggle="modal" data-target="#modal-import"><span class="fa fa-upload"></span> Import</button>
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" data-url="{{ route('deliverydistributor.index') }}" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                              <th>Company ID</th>
                              <th>Nama Ekspesidi</th>
                              <th>Area</th>
                              <th>Harga</th>
                              <th>Keterangan</th>
                              <th>Distributor</th>
                              <th>PIC</th>
                              <th>NO. Telp</th>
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
                <h4 class="modal-title">Pengiriman</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-input" method="POST" action="{{ route('deliverydistributor.store') }}">
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Pengiriman</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="distributor_id" class="col-3 col-form-label">Distributor</label>
                                <div class="col-9">
                                    <select name="distributor_id" class="form-control select2">
                                        <option value="">Pilih Distributor</option>
                                        @forelse ($data['distributor'] as $item)
                                            <option value="{{ $item->id }}">{{ $item->code }} | {{ $item->name }} | {{ $item->area }}</option>
                                        @empty
                                            <option value="">Tidak ada data</option>
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="ekspedition_id" class="col-3 col-form-label">Ekspedisi</label>
                                <div class="col-9">
                                    <select name="ekspedition_id" class="form-control select2">
                                        <option value="">Pilih Ekspedisi</option>
                                        @forelse ($data['expedition'] as $value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                        @empty
                                            <option value="">Tidak ada data</option>
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="unit_id" class="col-3 col-form-label">Unit</label>
                                <div class="col-9">
                                    <select name="unit_id" class="form-control select2">
                                        <option value="">Pilih Unit</option>
                                        @forelse ($data['unit'] as $unit)
                                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                        @empty
                                            <option value="">Tidak ada data</option>
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Price</label>
                                <div class="col-9">
                                    <input type="text" name="price" class="form-control autonumeric">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="rate" class="col-3 col-form-label">Rate</label>
                                <div class="col-9">
                                    <input type="text" name="rate" class="form-control">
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
                                <label for="distributor_id" class="col-3 col-form-label">Distributor</label>
                                <div class="col-9">
                                    <select name="distributor_id" id="distributor_id" class="form-control select2">
                                        <option value="">Pilih Distributor</option>
                                        @forelse ($data['distributor'] as $item)
                                            <option value="{{ $item->id }}">{{ $item->code }} | {{ $item->name }} | {{ $item->area }}</option>
                                        @empty
                                            <option value="">Tidak ada data</option>
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="ekspedition_id" class="col-3 col-form-label">Ekspedisi</label>
                                <div class="col-9">
                                    <select name="ekspedition_id" id="ekspedition_id" class="form-control select2">
                                        <option value="">Pilih Distributor</option>
                                        @forelse ($data['expedition'] as $items)
                                            <option value="{{ $items->id }}">{{ $items->name }}</option>
                                        @empty
                                            <option value="">Tidak ada data</option>
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="unit_id" class="col-3 col-form-label">Unit</label>
                                <div class="col-9">
                                    <select name="unit_id" id="unit_id" class="form-control select2">
                                        <option value="">Pilih Unit</option>
                                        @forelse ($data['unit'] as $unit)
                                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                        @empty
                                            <option value="">Tidak ada data</option>
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Price</label>
                                <div class="col-9">
                                    <input type="text" id="price" name="price" class="form-control autonumeric">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="rate" class="col-3 col-form-label">Rate</label>
                                <div class="col-9">
                                    <input type="text" id="rate" name="rate" class="form-control">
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

<!-- Modal Import -->
<div class="modal fade" id="modal-import" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Import Pengiriman</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-import" method="POST" action="{{ route('deliverydistributor.import') }}" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="card">
                        <div class="card-header">
                            <a href="{{ route('deliverydistributor.create') }}" class="btn btn-block bg-gradient-secondary btn-sm"><span class="fa fa-file-download"></span> Template</a>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="file" class="col-3 col-form-label">File</label>
                                <div class="col-9">
                                    <input type="file" name="file" class="form-control" accept="">
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-info" id="btn-import">Import</button>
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
    <script type="text/javascript" src="{{asset('plugins/autonumeric/autoNumeric.js')}}"></script>
    <script src="{{ asset(mix('js/delivery.js')) }}"></script>
@endsection
