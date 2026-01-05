@extends('layouts.master')
@section('title','Piutang')
@section('title_wrapper','Piutang')
@section('breadcrumb','Finance')
@section('breadcrumb_active','Piutang')
@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/gyrocode/jquery-datatables-checkboxes/css/dataTables.checkboxes.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker3.min.css">
@endsection
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col-6 row">
                    <div class="col-sm-4">
                        <button type="button" id="btn-sync" data-url="{{ route('piutang.create') }}" class="btn btn-block bg-gradient-secondary btn-sm mr-1"><span class="fas fa-sync mr-1"></span> Syncronize</button>
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-4">
                        <div class="form-group">
                            <label class="col-form-label" style="font-size: 13px">Filter Tanggal Jatuh Tempo</label>
                            <input type="text" id="filterdate" class="form-control datepicker" placeholder="Enter date">
                        </div>
                    </div>

                    <div class="col-12 col-md-6 d-flex align-items-end mr-1">
                        <div class="form-group">
                            <button disabled id="btn-send-email" data-url="{{ route('piutang.sendemail') }}" type="button" class="btn btn-block bg-gradient-secondary btn-sm">
                                <span class="fas fa-send"></span> Send Email
                            </button>
                        </div>
                        <div class="form-group ml-1">
                            <button disabled type="button" id="btn-blacklist" data-url="{{ route('piutang.update', ':id') }}" class="btn btn-block bg-gradient-secondary btn-sm">
                                <span class="fas fa-send"></span> Black List
                            </button>
                        </div>
                        <div class="form-group ml-1">
                            <button type="button" id="btn-export" class="btn btn-block bg-gradient-secondary btn-sm">
                                <span class="fas fa-file-excel"></span> Export
                            </button>
                            <form action="{{ route('piutang.store') }}" id="form-export" method="POST" class="d-none">
                                @csrf
                                <div id="data-export"></div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="example1" data-url="{{ route('piutang.index') }}" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th id="checkAll"></th>
                                <th>Group ID
                                    <div class="form-group">
                                        <select id="companygroupid" class="form-control select2"></select>
                                    </div>
                                </th>
                                <th>Company ID
                                    <div class="form-group">
                                        <select id="companyid" class="form-control select2"></select>
                                    </div>
                                </th>
                                <th>Company</th>
                                <th>Area
                                    <div class="form-group">
                                        <select id="area" class="form-control select2"></select>
                                    </div>
                                </th>
                                <th>No AR
                                    <div class="form-group">
                                        <select id="arno" class="form-control select2"></select>
                                    </div>
                                </th>
                                <th>No Faktur
                                    <div class="form-group">
                                        <select id="invoiceno" class="form-control select2"></select>
                                    </div>
                                </th>
                                <th>Tanggal
                                    <div class="form-group">
                                        <select id="ardate" class="form-control select2"></select>
                                    </div>
                                </th>
                                <th>Jatuh Tempo
                                    <div class="form-group">
                                        <select id="duedate" class="form-control select2"></select>
                                    </div>
                                </th>
                                <th>Jumlah Faktur</th>
                                <th>Jumlah</th>
                                <th>Last Send</th>
                                <th>Date Send</th>
                                <th>Is Blacklist
                                    <div class="form-group">
                                        <select id="isblacklist" class="form-control select2"></select>
                                    </div>
                                </th>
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

<!-- Modal Send Email -->
<div class="modal fade" id="modal-sendEmail" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Send Email</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- form start -->
            {{-- <form class="form-horizontal" id="form-input" method="POST" action="{{ route('distributor.store') }}">
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Distributor</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Code</label>
                                <div class="col-9">
                                    <input type="text" name='code' class="form-control" placeholder="Enter Code">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Name</label>
                                <div class="col-9">
                                    <input type="text" name='name' class="form-control" placeholder="Enter Unit">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">Area</label>
                                <div class="col-9">
                                    <input type="text" name='area' class="form-control" placeholder="Enter area">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-3 col-form-label">AS IS</label>
                                <div class="col-9">
                                    <select name="as_is" class="form-control">
                                        <option value="0">PO Manual</option>
                                        <option value="1">Supplier</option>
                                        <option value="2">Ekspedisi</option>
                                    </select>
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
            </form> --}}
            <form>
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Email address</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Enter email">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputFile">File input</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="exampleInputFile">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                      </div>
                      <div class="input-group-append">
                        <span class="input-group-text">Upload</span>
                      </div>
                    </div>
                  </div>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="exampleCheck1">
                    <label class="form-check-label" for="exampleCheck1">Check me out</label>
                  </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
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
    <script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/gyrocode/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script src="{{ asset(mix('js/piutang.js')) }}"></script>
@endsection
@section('javascript')

@endsection
