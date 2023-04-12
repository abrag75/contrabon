@extends('layouts.master')
@section('title','Kontrabon')
@section('title_wrapper','Kontrabon')
@section('breadcrumb','Kontrabon')
@section('breadcrumb_active','Kontrabon')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.theme.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.min.css')}}">
{{-- <link rel="stylesheet" type="text/css" href="{{asset('public/plugins/toastr/toastr.min.css')}}"> --}}
{{-- <link rel="stylesheet" type="text/css" href="{{asset('plugins/datatables/dataTables.checkboxes.css')}}"> --}}
<style>
    .scrollbar {
        background-color: #F5F5F5;
        float: left;
        height: 100px;
        margin-top: 5px;
        width: 100%;
        overflow-y: scroll;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col-8 row">
                    @can('tambah_contrabon')
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-block bg-gradient-secondary btn-sm"  data-toggle="modal" data-target="#modal-default"><span class="fa fa-plus"></span> Tambah</button>
                    </div>
                    @endcan
                    <div class="col-sm-4">
                        <button type="button" disabled class="btn btn-block bg-gradient-success btn-sm btn-teruskan"> Teruskan</button>
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive data">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                              <th>No Kontrabon</th>
                              <th>Tanggal</th>
                              <th>Jenis Suplier</th>
                              <th>Nama Suplier</th>
                              <th>Jumlah Tagihan</th>
                              <th>Tambahan</th>
                              <th>Total Tagihan</th>
                              <th>Note</th>
                              <th>Tanggal Bayar</th>
                              <th>Tanggal Lunas</th>
                              <th>ID smis</th>
                              <th>Reff</th>
                              <th>Status</th>
                              <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($data) > 0)
                            @foreach($data as $row)
                            <tr>
                                @php
                                    $cekallinvoice = $row->invoice->where('divisi_from',Auth::User()->id_divisi)->where('status_invoice',"!=",'1')->where('flag_split',0);
                                @endphp
                                <td><a href="{{route('tracking.kontrabon', $row->no_kontrabon)}}">{{$row->no_kontrabon}}</a></td>
                                <td>{{date('d/m/Y', strtotime($row->created_at))}}</td>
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
                                    <input type="hidden" class="totalkontrabon{{$row->id}}" value="{{$row->invoice->where('flag_split',0)->sum('nominal_invoice')}}">
                                    {{number_format($row->invoice->where('flag_split',0)->sum('nominal_invoice'))}}
                                </td>
                                <td class="totaltambah{{$row->id}}">
                                    @php
                                        $total = 0;
                                    @endphp
                                    @if(!$row->additional->isEmpty())
                                        @foreach ($row->additional as $item)
                                            @if ($item->param_regex != null)
                                                @php
                                                    $total -= $item->nominal_addition;
                                                @endphp
                                            @else
                                                @php
                                                    $total += $item->nominal_addition;
                                                @endphp
                                            @endif
                                        @endforeach
                                    @else
                                        @php
                                            $total = 0;
                                        @endphp
                                    @endif
                                    {{ number_format($total) }}
                                </td>
                                <td class="grandtotal{{$row->id}}">
                                    @php
                                        $nominal_kontrabon = $row->invoice->where('flag_split',0)->sum('nominal_invoice');
                                        $total_tambahan = $total;
                                        $total_kontrabon = $nominal_kontrabon + $total_tambahan;
                                    @endphp
                                    {{ number_format($total_kontrabon) }}
                                </td>
                                <td>
                                    @php
                                        $kata = substr($row->note,0,25) 
                                    @endphp
                                    @if(strlen($row->note) > 25)
                                        <a href="javascript:void(0)" class="detailnote" data-url="{{route('kontrabon.note')}}" data-id="{{$row->id}}" data-note = "{{$row->note}}">{{ $kata }} .....</a>
                                    @else
                                        <a href="javascript:void(0)" class="detailnote" data-url="{{route('kontrabon.note')}}" data-id="{{$row->id}}" data-note ="{{$row->note}}" >{{ $row->note }}</a>
                                    @endif
                                </td>
                                <td>
                                    @if($row->tanggal_bayar != null)
                                    {{date('d/m/Y', strtotime($row->tanggal_bayar))}} ({{number_format($row->nominal)}})
                                    @endif
                                    @if($row->tanggal_bayar2 != null)
                                    {{date('d/m/Y', strtotime($row->tanggal_bayar2))}} ({{number_format($row->nominal2)}})
                                    @endif
                                    @if($row->tanggal_bayar3 != null)
                                    {{date('d/m/Y', strtotime($row->tanggal_bayar3))}} ({{number_format($row->nominal3)}})
                                    @endif
                                </td>
                                <td>
                                    {{($row->tanggal_lunas != null) ? date('d/m/Y', strtotime($row->tanggal_lunas)) : ''}}
                                </td>
                                <td>
                                    @if(!$row->smis->isEmpty())
                                        @if (count($row->smis) > 0)
                                            @foreach ($row->smis as $item)
                                                {{$item->idsmis}}
                                            @endforeach
                                        @else
                                            @foreach ($row->smis as $item)
                                                {{$item->idsmis}} <br>
                                            @endforeach
                                        @endif
                                    @endif
                                </td>
                                <td>{{$row->remarks}}</td>
                                <td>
                                    @php
                                        $cekallinvoicereceipt = $row->invoice->where('status_invoice',2)->whereNotNull('tgl_from')->where('flag_split',0);
                                        $cekallinvoicenoreceipt = $row->invoice->where('status_invoice',1)->where('flag_split',0);
                                    @endphp
                                        @switch($row->status)
                                            @case(0)
                                                Draff
                                                @break
                                            @case(1)
                                            @case(3)
                                                @if (count($cekallinvoicereceipt) > 0)   
                                                    {{ count($cekallinvoicereceipt) }} Invoice sudah di terima oleh 
                                                    {{ $namadivisi->where('id', $cekallinvoicereceipt->first()->divisi_to)->first()->divisi }}
                                                @endif
                                                    <br>
                                                @if (count($cekallinvoicenoreceipt) > 0)
                                                    {{ count($cekallinvoicenoreceipt) }} Invoice menunggu di terima oleh 
                                                    {{ $namadivisi->where('id', $cekallinvoicenoreceipt->first()->divisi_to)->first()->divisi }}
                                                @endif
                                                @break
                                            @case(2)
                                                Menunggu Acc Manager
                                                @break
                                            @case(4)
                                                Menunggu Acc Directur
                                                @break
                                            @case(5)
                                                Acc Directur
                                                @break
                                            @case(6)
                                                Selesai
                                                @break
                                            @case(10)
                                                Batal
                                                @break
                                            @default
                                        @endswitch  
                                </td>
                                <td>
                                    <div class="form-group">
                                        <div class="btn-group ">
                                            <a href="{{route('invoice', $row->id)}}" class="btn btn-sm btn-info"><span>Invoice</span></a>
                                        </div>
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
<!-- Modal Show Note -->
<div class="modal fade" id="modal-detailnote" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Note Kontrabon</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
                <div class="modal-body">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Note Kontrabon</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div id="areanoteshow"></div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end modal -->

<div style="display:none;">
    <div id="urlteruskan">{{url('kontrabon/data')}}</div>
    <div id="urlinvoicedownload">{{url('kontrabon/data/invoice')}}</div>
    <div id="urlnote">{{url('kontrabon/note')}}</div>
    <div id="urladditional">{{route('additional.store')}}</div>
    <div id="urladditionalshow">{{route('additional.display')}}</div>
</div>

@endsection
@section('js')
<script type="text/javascript" src="{{asset('plugins/autonumeric/autoNumeric.js')}}"></script>
<script type="text/javascript" src="{{asset('plugins/jquery-ui/jquery-ui.js')}}"></script>
<script src="{{asset('plugins/datatables/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('plugins/datatables/dataTables.select.min.js')}}"></script>
<script src="{{asset('public/plugins/toastr/toastr.min.js')}}"></script>
{{-- <script type="text/javascript" src="{{asset('dist/js/kontrabon.js')}}"></script> --}}
<script>
    $(document).ready(function(){
        $("#example1").dataTable();
        $("#example1 tbody").on('click', ".detailnote", function(){
            var id = $(this).data('id');
            var note = $(this).data('note');
            $.ajax({
            url: $(this).data('url'),
            type: 'POST',
            data:{id:id},
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            dataType:'json',
            beforeSend:function(){
            },
            success:function(data){
                var html = '';
                $.each(data, function (index, value) {
                html += '<div class="form-group row">';
                html += '<label for="note kontrabon" class="col-form-label">'+value.divisi+'</label>';
                html += '<textarea class="form-control" cols="30" rows="5" disabled style="text-align:justify">'+value.deskripsi.replace('Menambahkan Note : ','')+'</textarea>';
                html += '</div>';
                });
                $("#areanoteshow").html(html);
            },
            error:function(xhr, status, error){
                var html = 'error, Mohon reload ulang page anda jika terus berlanjut silahkan login ulang';
                $("#areanoteshow").html(html);
            },
            complete:function(){
                $("#modal-detailnote").modal('show');
            }
            });
        });
    })
</script>
@endsection