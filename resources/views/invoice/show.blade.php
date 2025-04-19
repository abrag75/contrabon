@extends('layouts.master')
@section('title','Rasio')
@section('title_wrapper','Rasio')
@section('breadcrumb','Invoice')
@section('breadcrumb_active','Rasio')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.theme.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.min.css')}}">
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col-8 row">
                    <div class="col-sm-4">
                        <a href="{{ route('invoice', $invoice->kontrabon->id) }}" class="btn btn-block bg-gradient-secondary btn-sm"><span class="fa fa-home"></span> Kembali</a>
                    </div>
                    {{-- @can('tambah_rasio') --}}
                    <div class="col-sm-4">
                        <button class="btn btn-block bg-gradient-secondary btn-sm btn-add" data-target="#modal-input" data-toggle="modal"><span class="fa fa-plus"></span> Tambah</button>
                    </div>
                    {{-- @endcan --}}
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped" data-url="{{ route('rasio.index') }}">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>NO. SJ</th>
                                <th>Rate</th>
                                <th>Nilai Faktur</th>
                                <th>Berat/Volume</th>
                                <th>Nilai Tagihan</th>
                                <th>Cost Ratio</th>
                                <th><span class="fa fa-cogs text-center"></span></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align: right">Total</td>
                                <td id="totalInvoice"></td>
                                <td id="totalWight"></td>
                                <td id="totalBill"></td>
                                <td id="totalRatio"></td>
                                <th></th>
                            </tr>
                        </tfoot>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Ratio</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-input" method="POST" action="{{route('rasio.store')}}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="invoice_id" name="invoice_id" value="{{ $invoice->id }}">
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Ratio</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-check">
                                <div class="form-group row">
                                    <label for="delivery_id" class="col-2 col-form-label">Delivery</label>
                                    <div class="col-10">
                                        <select name="delivery_id" class="form-control select2">
                                            @forelse ($delivery as $item)
                                                <option value="{{ $item->id }}"> {{ $item->id }} | {{ $item->expedition->name ?? '' }} ke {{ $item->distributor->name ?? ''}}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <label for="no_sj" class="col-2 col-form-label">No Surat Jalan</label>
                                    <div class="col-10">
                                        <input type="text" name='no_sj' class="form-control" placeholder="Input No Surat Jalan">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <label for="weight" class="col-2 col-form-label">Berat/Volume</label>
                                    <div class="col-10">
                                        <input type="text" name='weight' class="form-control numberinput" placeholder="Input Berat/Volume">
                                    </div>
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

<!-- Modal update -->
<div class="modal fade" id="modal-edit" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Rasio</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            <form class="form-horizontal" id="form-edit" method="POST" action="{{route('invoice.update')}}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Edit Ratio</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-check">
                                <div class="form-group row">
                                    <label for="no_sj" class="col-2 col-form-label">No Surat Jalan</label>
                                    <div class="col-10">
                                        <input type="text" name='no_sj' id="no_sj" class="form-control" placeholder="Input No Surat Jalan">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <label for="weight" class="col-2 col-form-label">Berat/Volume</label>
                                    <div class="col-10">
                                        <input type="text" name='weight' id="weight" class="form-control numberinput" placeholder="Input Berat/Volume">
                                    </div>
                                </div>
                            </div>                    
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-info btn-update">Simpan</button>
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
<script type="text/javascript" src="{{asset( mix('js/rasio.js')) }}"></script>
@endsection