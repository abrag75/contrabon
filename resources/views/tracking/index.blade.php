@extends('layouts.master')
@section('title','Tracking')
@section('title_wrapper','Tracking')
@section('breadcrumb','Kontrabon')
@section('breadcrumb_active','Tracking')

@section('content')
<div class="row">
  <div class="col-md-12">
    <!-- The time line -->
    <div class="timeline">
    @if(count($data) > 0)
        @foreach($data as $k => $row)
        <!-- timeline time label -->
        <div class="time-label">
            <span class="bg-red">{{$row->tanggal}}</span>
        </div>
        <!-- /.timeline-label -->
        @php 
            $tracking = App\TrackingKontrabon::with(['kontrabon','namadivisi'])->where('id_kontrabon',$row->id_kontrabon)->whereRaw('date_format(created_at, "%Y-%m-%d") ="'.date('Y-m-d', strtotime($row->tanggal)).'"')->get();
        @endphp
            @foreach($tracking as $r => $value)
                <!-- timeline item -->
                <div>
                    @if($value->status == '0')
                    <i class="fas fa-plus bg-green"></i>
                    @elseif($value->status == '1')
                    <i class="fas fa-pause bg-gradient-teal"></i>
                    @elseif($value->status == '2')
                    <i class="fas fa-check bg-green"></i>
                    @elseif($value->status == '3')
                    <i class="fas fa-paper-plane bg-yellow"></i>
                    @elseif($value->status == '4')
                    <i class="fas fa-receipt bg-purple"></i>
                    @elseif($value->status == '5')
                    <i class="fas fa-money-bill bg-blue"></i>
                    @elseif($value->status == '6')
                    <i class="fas fa-bullseye-arrow bg-maroon"></i>
                    @elseif($value->status == '7')
                    <i class="fas fa-ban bg-maroon"></i>
                    @elseif($value->status == '8')
                    <i class="fas fa-edit bg-gradient-info"></i>
                    @elseif($value->status == '9')
                    <i class="fas fa-copy bg-gradient-gray-dark"></i>
                    @elseif($value->status == '10')
                    <i class="fa fa-window-close bg-maroon"></i>
                    @endif
                    @php
                    if ($value->status == '0') {
                        $status = 'Telah di buat';
                    }elseif($value->status == '1'){
                        $status = 'Menunggu di acc';
                    }elseif($value->status == '2'){
                        $status = 'Telah di acc';
                    }elseif($value->status == '3'){
                        $status = 'Telah di teruskan';
                    }elseif($value->status == '4'){
                        $status = 'Telah di terima';
                    }elseif($value->status == '5'){
                        $status = 'Telah di bayar';
                    }elseif($value->status == '6'){
                        $status = 'Telah selesai';
                    }elseif($value->status == '7'){
                        $status = 'Telah di Tolak dan di kembalikan';
                    }elseif($value->status == '8'){
                        $status = 'Penambahan Note';
                    }elseif($value->status == '9'){
                        $status = 'Split Kontrabon';
                    }elseif($value->status == '10'){
                        $status = 'Telah di batalkan';
                    }
                    @endphp
                    <div class="timeline-item">
                        <span class="time"><i class="fas fa-clock"></i> {{date('H:i:s', strtotime($value->created_at))}}</span>
                        <h3 class="timeline-header"><a href="#">{{$value->kontrabon->no_kontrabon ?? ''}}</a> {{$status}}</h3>

                        <div class="timeline-body">
                            <p>{{$value->deskripsi}}</p>
                        </div>
                        <div class="timeline-footer">
                            <a class="btn btn-primary btn-sm">{{$value->namadivisi->divisi ?? ''}}</a>
                        </div>
                    </div>
                </div>
                <!-- END timeline item -->
            @endforeach
        @endforeach
    @endif
    </div>
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->

<div class="row">
  <div class="col-md-12">
      <!-- /.card-header -->
      <div class="card-body">
        <!-- we are adding the accordion ID so Bootstrap's collapse plugin detects it -->
        <div id="accordion">
          <div class="card card-primary">
            <div class="card-header">
              <h4 class="card-title w-100">
                <a class="d-block w-100" data-toggle="collapse" href="#collapseTwo">
                  History
                </a>
              </h4>
            </div>
            <div id="collapseTwo" class="collapse" data-parent="#accordion">
                <div class="col-md-12">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>    
                                    <th>Tanggal</th>
                                    <th>Deskripsi</th>
                                    <th>By</th>
                                </thead>
                                <tbody>
                                    @if(count($logs) > 0)
                                    @foreach($logs as $logs)
                                    <tr>
                                        <td>{{date('d-m-Y', strtotime($logs->created_at))}}</td>
                                        <td>{{$logs->deskripsi}}</td>
                                        <td>{{$logs->divisi->divisi ?? ''}}</td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="3">Tidak ada data</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.col -->
            </div>
          </div>
        </div>
      </div>
    <!-- /.card -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
@endsection