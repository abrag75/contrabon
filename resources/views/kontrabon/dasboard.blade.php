@extends('layouts.master')
@section('title','Dasboard')
@section('title_wrapper','Dasboard')
@section('breadcrumb','Dasboard')
@section('breadcrumb_active','Dasboard')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.theme.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.min.css')}}">
@endsection

@section('content')

<!-- Info boxes -->
<div class="row">
  <!-- fix for small devices only -->
  <div class="clearfix hidden-md-up"></div>

  <div class="col-12 col-sm-6 col-md-6">
    <div class="info-box mb-3">
      <span class="info-box-icon bg-success elevation-1"><i class="fas fa-sitemap"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Total Divisi Pengguna</span>
        <span class="info-box-number">{{$totaldivisi}}</span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <!-- /.col -->
  <div class="col-12 col-sm-6 col-md-6">
    <div class="info-box mb-3">
      <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Total User</span>
        <span class="info-box-number">{{$totaluser}}</span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-footer">
        <div class="row">
          <div class="col-sm-3 col-6">
            <div class="description-block border-right">
              <h5 class="description-header">{{count($kontrabon)}}</h5>
              <span class="description-text">TOTAL CONTRABON</span>
            </div>
            <!-- /.description-block -->
          </div>
          <!-- /.col -->
          <div class="col-sm-3 col-6">
            <div class="description-block border-right">
              <h5 class="description-header">{{count($invoice)}}</h5>
              <span class="description-text">TOTAL INVOICE</span>
            </div>
            <!-- /.description-block -->
          </div>
          <!-- /.col -->
          <div class="col-sm-3 col-6">
            <div class="description-block border-right">
              <h5 class="description-header">{{count($cbbelumacc)}}</h5>
              <span class="description-text">TOTAL CB PROSES</span>
            </div>
            <!-- /.description-block -->
          </div>
          <!-- /.col -->
          <div class="col-sm-3 col-6">
            <div class="description-block">
              <h5 class="description-header">{{count($cbkomplit)}}</h5>
              <span class="description-text">TOTAL CB KOMPLIT</span>
            </div>
            <!-- /.description-block -->
          </div>
        </div>
        <!-- /.row -->
      </div>
      <!-- /.card-footer -->
    </div>
    <!-- /.card -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->

<!-- Main row -->
<div class="row">
  <!-- Left col -->
  <div class="col-md-12">
    <!-- /.card -->

    <!-- TABLE: LATEST ORDERS -->
    <div class="card">
      <div class="card-header border-transparent">
        <h3 class="card-title">Kontrabon</h3>

        <div class="card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="collapse">
            <i class="fas fa-minus"></i>
          </button>
          <button type="button" class="btn btn-tool" data-card-widget="remove">
            <i class="fas fa-times"></i>
          </button>
        </div>
        
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div class="row">
          <div class="col-sm-3">
            <!-- text input -->
            <div class="form-group">
                <label>Tanggal Dari</label>
                <input type="text" class="form-control" name="tanggal" id="date1" placeholder="Masukan tanggal ...">
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label>Tanggal Sampai</label>
                <input type="text" class="form-control" name="tanggal" id="date2" placeholder="Masukan tanggal ..." >
            </div>
        </div>
        <div class="col-sm-3">
          <div class="form-group">
              <label>Status</label>
              <select class="form-control" id="status">
                <option value="0"> Draft</option>
                <option value="1"> Proses</option>
                <option value="2"> Menunggu Acc Manager</option>
                <option value="3"> Acc Manager</option>
                <option value="4"> Menunggu Acc Direktur</option>
                <option value="5"> Acc Direktur</option>
                <option value="6"> Selesai</option>
              </select>
          </div>
      </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label>&nbsp;</label><br>
                <button class="btn btn-danger cari">Cari</button>
            </div>
        </div>
        </div>
        <div class="table-responsive">
          <table class="table m-0" id="tbcontabon">
            <thead>
              <tr>
              <th>No Kontrabon</th>
              <th>Supplier</th>
              <th>Jenis Kontrabon</th>
              <th>Status</th>
              <th>Total Invoice</th>
              </tr>
            </thead>
            {{-- <tbody> --}}
            {{-- @if(count($cbthismonth) > 0)
            @foreach($cbthismonth as $key => $value)
            <tr>
                <td><a href="{{route('tracking.kontrabon', $value->no_kontrabon)}}">{{$value->no_kontrabon}}</a></td>
                <td>
                    @if($value->jenis == 'RM')
                    Expedisi
                    @elseif($value->jenis == 'supplier')
                    Supplier
                    @elseif($value->jenis == 'po')
                    PO Manual
                    @endif
                </td>
                <td>
                    @if($value->status == 0)
                    <span class="badge badge-success">Draff</span></td>
                    @elseif($value->status == 1)
                    <span class="badge badge-warning">Proses</span></td>
                    @elseif($value->status == 2)
                    <span class="badge badge-info">Menuggu Acc Manager</span></td>
                    @elseif($value->status == 3)
                    <span class="badge badge-danger">Acc Manager</span></td>
                    @elseif($value->status == 4)
                    <span class="badge badge-info">Menuggu Acc Direktur</span></td>
                    @elseif($value->status == 5)
                    <span class="badge badge-danger">Acc Direktur</span></td>
                    @elseif($value->status == 6)
                    <span class="badge badge-primary">Selesai</span></td>
                    @endif
                <td>
                    @if(count($value->invoice) > 0)
                        {{count($value->invoice)}}
                    @else
                        0
                    @endif
                </td>
            </tr>
            @endforeach
            @endif --}}
            {{-- </tbody> --}}
          </table>
        </div>
        <!-- /.table-responsive -->
      </div>
      <!-- /.card-body -->
      {{-- <div class="card-footer clearfix">
        <a href="javascript:void(0)" class="btn btn-sm btn-info float-left">Place New Order</a>
        <a href="javascript:void(0)" class="btn btn-sm btn-secondary float-right">View All Orders</a>
      </div> --}}
      <!-- /.card-footer -->
    </div>
    <!-- /.card -->
  </div>
  <!-- /.col -->

  {{-- <div class="col-md-4">
    <!-- Info Boxes Style 2 -->
    <a href="{{route('index.kontrabon.status','proses')}}">
      <div class="info-box mb-3 bg-danger">
        <span class="info-box-icon"><i class="fas fa-cloud-download-alt"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">CB PROSES</span>
          <span class="info-box-number">{{count($datakontrabon->whereIn('status',['2','4'])->get())}}</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
    <div class="info-box mb-3 bg-warning">
      <span class="info-box-icon"><i class="fas fa-tag"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Invoice Proses</span>
        <span class="info-box-number">{{$totalinvoiceproses}}</span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
    <div class="info-box mb-3 bg-info">
      <span class="info-box-icon"><i class="far fa-comment"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Invoice Komplit</span>
        <span class="info-box-number">{{$totalinvhascash}}</span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
    <a href="{{route('index.kontrabon.status','complete')}}">
      <div class="info-box mb-3 bg-success">
        <span class="info-box-icon"><i class="far fa-heart"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">CB Komplit</span>
          <span class="info-box-number">{{count($cbkomplit)}}</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div> --}}
  <!-- /.col -->
  <div id="urldasboard" style="display: none">{{url('contrabon/dasboard')}}</div>
  <div id="urldasboardcari" style="display: none">{{route('dasboard.filter')}}</div>

</div>
<!-- /.row -->
@endsection
@section('js')
<script type="text/javascript" src="{{asset('plugins/jquery-ui/jquery-ui.js')}}"></script>
<script>
  $(document).ready(function(){
    $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    $('input[name="tanggal"]').datepicker({ 
        changeYear: true,
        changeMonth: true,
        dateFormat : 'dd-mm-yy'});

    var url = $("#urldasboardcari").html();
    var oTable = $('#tbcontabon').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
          url: url,
          method:'POST',
          data: function (d) {
              d.date1 = $("#date1").val();
              d.date2 = $("#date2").val();
              d.status = $("#status").val();
          }
      },
      columns: [
        {data: 'no_kontrabon', name: 'no_kontrabon'},
        {data: 'supplier', name: 'supplier'},
        {data: 'jenis', name: 'jenis'},
        {data: 'status', name: 'status'},
        {data: 'total_invoice', name: 'total_invoice'},
      ]
    });

    $('.cari').on('click', function(e) {
        oTable.draw();
    });

    
    // var table = $('#tbcontabon').DataTable({
    //   ajax: '',
    //   serverSide: true,
    //   processing: true,
    //   aaSorting:[[0,"desc"]],
    //   retrieve: true,
    //   columns: [
    //     {data: 'no_kontrabon', name: 'no_kontrabon'},
    //     {data: 'jenis', name: 'jenis'},
    //     {data: 'status', name: 'status'},
    //     {data: 'total_invoice', name: 'total_invoice'},
    //   ]
    // });

    // $(".cari").click(function () {
    //   var date1 = $("#date1").val();
    //   var date2 = $("#date2").val();
    //   var status = $("#status").val();
    //   var url = $("urldasboardcari").html();
    //   var table = $('#tbcontabon').DataTable({
    //   ajax: url,
    //   serverSide: true,
    //   processing: true,
    //   aaSorting:[[0,"desc"]],
    //   retrieve: true,
    //   columns: [
    //     {data: 'no_kontrabon', name: 'no_kontrabon'},
    //     {data: 'jenis', name: 'jenis'},
    //     {data: 'status', name: 'status'},
    //     {data: 'total_invoice', name: 'total_invoice'},
    //   ]

    //     $.ajax({
    //       url: url,
    //       method: 'POST',
    //       data: {
    //           date1: date1,
    //           date2: date2,
    //           status: status,
    //       },
    //       dataType: 'json',
    //       success: function(result) {
    //         table.draw();
    //         // $('#tbcontabon').DataTable().ajax.reload();
    //       }
    //     });
    //   });
    //   // var table = $('#tbcontabon').DataTable({
    //   //   ajax: {
    //   //     'type': 'POST',
    //   //     'url': url,
    //   //     'data':{
    //   //       'date1':date1,
    //   //       'date2':date2,
    //   //       'status':status
    //   //     },
    //   //     'headers': {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
    //   //   },
    //   //   serverSide: true,
    //   //   processing: true,
    //   //   aaSorting:[[0,"desc"]],
    //   //   retrieve: true,
    //   //   columns: [
    //   //     {data: 'no_kontrabon', name: 'no_kontrabon'},
    //   //     {data: 'jenis', name: 'jenis'},
    //   //     {data: 'status', name: 'status'},
    //   //     {data: 'total_invoice', name: 'total_invoice'},
    //   //   ]
    //   // });
    // // });
  });
</script>    
@endsection