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
                    <table id="example1" class="table table-bordered table-striped" data-url="{{route('kontrabon.complete')}}">
                        <thead>
                            <tr>
                              {{-- <th width="10px">No</th> --}}
                              <th>No Kontrabon</th>
                              <th>Tanggal</th>
                              <th>Jenis Suplier</th>
                              <th>Nama Suplier</th>
                              <th>Jumlah Tagihan</th>
                              <th width="10px">Tanggal Bayar</th>
                              <th width="10px">Tanggal Lunas</th>
                              <th>note</th>
                              <th>idsmis</th>
                              <th>invoice</th>
                              <th><span class="fa fa-cog"></span></th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @if(count($data) > 0)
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
                                <td>{{date('d/m/Y', strtotime($row->tanggal_lunas))}}</td>
                                <td>
                                    @php
                                        $kata = substr($row->note,0,25) 
                                    @endphp
                                    @if(strlen($row->note) > 25)
                                        <a href="javascript:void(0)" class="detailnote" data-id="{{$row->id}}" data-note = "{{$row->note}}">{{ $kata }} .....</a>
                                    @else
                                        <a href="javascript:void(0)" class="detailnote" data-id="{{$row->id}}" data-note ="{{$row->note}}" >{{ $row->note }}</a>
                                    @endif
                                </td>
                                <td>
                                    @if(count($row->smis) > 0)
                                        @foreach ($row->smis as $item)
                                            {{$item->idsmis}}
                                        @endforeach
                                    @endif
                                </td>
                                <td>
                                    @if(count($row->invoice) > 0)
                                        @foreach ($row->invoice as $item)
                                            {{$item->no_invoice}}
                                        @endforeach
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group ">
                                        <a href="{{route('invoice', $row->id)}}" class="btn btn-sm btn-info mr-1"><span>Invoice</span></a>
                                        <button data-href="{{route('kontrabon.resend', $row->id)}}" class="btn btn-sm btn-success resend"><span>Resend</span></button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @endif --}}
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
<div id="urlnote" class="d-none">{{url('kontrabon/note')}}</div>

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
            {data: 'no_kontrabon', name: 'no_kontrabon', className:'text-nowrap'},
            {data: 'tanggal', name: 'tanggal'},
            {data: 'jenis_supplier', name: 'jenis_supplier', className:'text-nowrap'},
            {data: 'nama_supplier', name: 'nama_supplier', className:'text-nowrap'},
            {data: 'jumlah_tagihan', name: 'jumlah_tagihan', className:'text-nowrap'},
            {data: 'tanggal_bayar', name: 'tanggal_bayar'},
            {data: 'tanggal_lunas', name: 'tanggal_lunas'},
            {data: 'note', name: 'note', className:'text-nowrap'},
            {data: 'idsmis', name: 'idsmis'},
            {data: 'invoice', name: 'invoice'},
            {data: 'action', name: 'action', className:'text-nowrap'},
        ],
        columnDefs: [{
            targets: 10,
            searchable: true,
            visible: false
        }],
        orderCellsTop: true,
        order: [[ 1, 'desc' ]],
        orderable: false, 
        searchable: true
    })
        // var oTable = $('#example1').dataTable({
        //     stateSave: true,
        //     columnDefs: [{
        //         targets: 10,
        //         searchable: true,
        //         visible: false
        //     }],
        //     order: [[1, 'desc']]
        // });

        $("#example1 tbody").on('click', ".detailnote", function(){
            var id = $(this).data('id');
            var url = $("#urlnote").html();
            var note = $(this).data('note');
            $.ajax({
            url: url,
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

        $("#example1 tbody").on('click', ".resend", function(){
            var btn = $(this);
            var url = btn.data('href');
            var btnawal = btn.html();
            var message = '';
            var icon = 'error';
            Swal.fire({
                title: 'Resend Email',
                text: 'Kontrabon yang dipilih akan meresend ulang email',
                icon:'question',
                showCancelButton: true,
                confirmButtonText: 'Resend',
                cancelButtonText: 'Cancel',
                focusConfirm: false,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'Get',
                        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        dataType:'json',
                        beforeSend:function(){
                            btn.html('<span class="fa fa-spin fa-spinner"></span> Tunggu...');
                        },
                        success:function(data){
                            if (data.response) {
                                icon = 'success';
                            }
                            message = data.message;
                        },
                        error:function(xhr, status, error){
                            message = error;
                        },
                        complete:function(){
                            btn.html(btnawal);
                            Swal.fire({
                                title: 'Notif',
                                text: message,
                                icon: icon,
                            });
                        }
                    });
                }
            });
        });
    })
</script>
@endsection