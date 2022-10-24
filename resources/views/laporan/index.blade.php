@extends('layouts.master')
@section('title','Laporan')
@section('title_wrapper','Laporan')
@section('breadcrumb','Laporan')
@section('breadcrumb_active','Laporan')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.theme.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.min.css')}}">
@endsection
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <!-- /.card-header -->
            <div class="card-body">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Download laporan</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <form method="post" action="{{route('laporan.download')}}">
                            @csrf
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label" for="nokontrabon">No Kontrabon</label>
                                        <input type="text" class="form-control" id="nokontrabon" placeholder="Enter No Kontrabon..." name="no_kontrabon">
                                        <select class="form-control" id="datanocontrabon" style="display:none;">
                                        </select>
                                        <small id="messageerror" style="display:none; color: red;">Mohon pilih salah satu no kontrabon</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label" for="noinvoice">No Invoice</label>
                                        <textarea name="invoice" id="noinvoice" cols="30" rows="5" placeholder="Enter No Invoice, susun ke bawah"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <!-- text input -->
                                    <div class="form-group">
                                        <label>Tanggal Dari</label>
                                        <input type="text" class="form-control" name="tanggal1" id="tanggal1" placeholder="Masukan tanggal ...">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label>Tanggal Sampai</label>
                                        <input type="text" class="form-control" name="tanggal2" id="tanggal2" placeholder="Masukan tanggal ..." >
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label>&nbsp;</label><br>
                                        <button class="btn btn-danger">Download Laporan</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->
<div id="urlnokontrabon" style="display:none">{{route('data.kontrabon')}}</div>

@endsection
@section('js')
<script type="text/javascript" src="{{asset('plugins/jquery-ui/jquery-ui.js')}}"></script>
@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){ 
        $('#tanggal1').datepicker({dateFormat: 'dd-mm-yy'});
        $('#tanggal2').datepicker({dateFormat: 'dd-mm-yy'});
        $('#nokontrabon').keyup(function(){  
            var no = $(this).val();  
            if(no != '')  
            {  
                $.ajax({  
                    url:$("#urlnokontrabon").html(),  
                    method:"POST", 
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data:{no:no},  
                    dataType : 'json',
                    beforeSend:function()
                    {
                        $('#datanocontrabon').html('');
                        $('#datanocontrabon').css('display','none');
                        $("#messageerror").css('display','none');
                        $('#nokontrabon').removeClass('is-valid');
                        $('#nokontrabon').addClass('is-invalid');

                    },
                    success:function(data)  
                    {
                        let html = [];
                        html +='<option value="">Pilih No Kontrabon</option>'
                        $.each(data, function(index, value){
                            html +='<option value="'+value.no_kontrabon+'">'+value.no_kontrabon+'</option>'
                        });
                        if (data != '') {
                        $('#datanocontrabon').html(html);
                        $('#datanocontrabon').css('display','block');  
                        }else{
                            $('#nokontrabon').addClass('is-invalid');
                        }
                    },
                    error: function(xhr, status, error){
                       var errorMessage = xhr.status + ': ' + xhr.statusText;
                       alert('Error - ' + errorMessage);
                   } 
                });  
            }  
        });
        $('#datanocontrabon').change(function(){
            let id = $('#datanocontrabon option:selected').val();
            if (id != '') {
                $('#nokontrabon').val(id);
                $('#datanocontrabon').css('display','none');
                $('#nokontrabon').removeClass('is-invalid');
                $('#nokontrabon').addClass('is-valid');
            }else{
                $("#messageerror").css('display','block');
            }
        });  
     });  
</script>
@endsection