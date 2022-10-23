@extends('layouts.master')
@section('title',$title)
@section('title_wrapper',$title)
@section('breadcrumb','Kontrabon')
@section('breadcrumb_active',$title)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                              <th width="10px">No</th>
                              <th>No Kontrabon</th>
                              <th>Tanggal</th>
                              <th>Jenis Suplier</th>
                              <th>Nama Suplier</th>
                              <th>Jumlah Tagihan</th>
                              <th width="10px">Tanggal Bayar</th>
                              <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($data) > 0)
                            @php $no = 1; @endphp
                            @foreach($data as $row)
                            <tr>
                                <td>{{$no++}}</td>
                                <td>{{$row->no_kontrabon}}</td>
                                <td>{{date('d/m/Y', strtotime($row->tanggal))}}</td>
                                <td>
                                    @if($row->jenis == 'RM')
                                    Expedisi
                                    @elseif($row->jenis == 'supplier')
                                    Supplier
                                    @elseif($row->jenis == 'po')
                                    PO Manual
                                    @endif
                                </td>
                                <td>{{$row->supplier}}</td>
                                <td>
                                    {{number_format($row->invoice->where('flag_split',0)->sum('nominal_invoice'))}} 
                                    {{-- {{number_format((int)($row->jumlah_tagihan))}} --}}
                                </td>
                                <td>{{$row->ket_tanggal_bayar}}</td>
                                <td>
                                    <div class="btn-group ">
                                        <a href="{{route('invoice', $row->id)}}" class="btn btn-sm btn-info"><span>Invoice</span></a>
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

<!-- end modal -->

@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        $('#example1').DataTable();
    })
</script>
@endsection