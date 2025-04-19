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
                    <p>Jika ada pertanyaan mohon hubungi Finance di email : </p>
                    <ul>
                        <li><a href="mailto:finance1@unitamasarimas.co.id">finance1@unitamasarimas.co.id</a>/ Whatsapp Only : 081291618114</li>
                        <li><a href="mailto:finance1@unitamasarimas.co.id">logistics@unitamasarimas.co.id</a></li>
                        <li><a href="mailto:finance1@unitamasarimas.co.id">logistic.distribusi@unitamasarimas.co.id</a></li>
                    </ul>
                </div>
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                              <th>PIC</th>
                              <th>Tanggal Faktur</th>
                              <th>No Invoice</th>
                              <th>Nominal</th>
                              <th>Status</th>
                              <th>Note</th>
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
                {data: 'tgl_faktur', name: 'tgl_faktur', className:'text-nowrap'},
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
        })
    })
</script>
@endsection