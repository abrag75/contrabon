@extends('layouts.master')
@section('title','Invoice')
@section('title_wrapper','Invoice')
@section('breadcrumb','Kontrabon')
@section('breadcrumb_active','Invoice')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.theme.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jquery-ui/jquery-ui.min.css')}}">
<!-- dropzonejs -->
<link rel="stylesheet" href="{{asset('plugins/dropzone/dropzone.css')}}">
<style>
    .ui-datepicker{z-index: 99999999 !important};
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <a href="{{route('invoice',$kontrabon->id)}}" class="btn btn-block bg-gradient-secondary btn-sm"><span class="fa fa-home"></span> Kembali</a>
                </h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form  id="form-add" method="POST" action="{{route('invoice.store')}}" enctype="multipart/form-data">
                    @csrf
                    {{-- class="form-horizontal" --}}
                    <div class="card card-info">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-check">
                                <div class="form-group row">
                                    <label for="jenis" class="col-6 col-form-label">No Invoice</label>
                                    <div class="col-6">
                                        <input type="hidden" name="id_kontrabon" id="id_kontrabon" value="{{$kontrabon->id}}">
                                        <input type="text" name='no_invoice' id="no_invoice" class="form-control" placeholder="Input No Invoice">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <label for="jenis" class="col-6 col-form-label">Tanggal Faktur</label>
                                    <div class="col-6">
                                        <input type="text" name='tgl_faktur' id="tgl_faktur" class="form-control" placeholder="Input Tanggal Faktur">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <label for="jenis" class="col-6 col-form-label">Nominal Invoice</label>
                                    <div class="col-6">
                                        <input type="text" name='nominal_invoice' id="nominal_invoice" class="form-control" placeholder="Input Nominal Invoice">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" name="checkinvoice" id="checkinvoice" onclick="return false">
                                    <label for="invoice_upload_name" class="col-6 font-weight-bold">Invoice</label>
                                    <div class="col-lg-6 col-xs-offset-12">
                                        <div id="invoice" class="dropzone">
                                            <div class="dz-default dz-message"></div>
                                        </div>
                                        {{-- <input type="file" name='invoice_upload_name' id="invoice_upload" class="form-control" placeholder="Upload Invoice"> --}}
                                    </div>
                                    <div id="invoice_upload"></div>
                                </div>
                            </div>

                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" name="checkpajak" id="checkpajak" onclick="return false">
                                    <label for="pajak_upload_name" class="col-6 font-weight-bold">Faktur Pajak</label>
                                    {{-- <div class="col-6">
                                        <input type="file" name='pajak_upload_name' id="pajak_upload" class="form-control" placeholder="Upload Faktur Pajak">
                                    </div> --}}
                                    <div class="col-lg-6 col-xs-offset-12">
                                        <div id="pajak" class="dropzone">
                                            <div class="dz-default dz-message"></div>
                                        </div>
                                    </div>
                                    <div id="pajak_upload"></div>
                                </div>
                            </div>
                            @if($kontrabon->jenis == 'RM')
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" name="checksurat_jalan_merah" id="checksurat_jalan_merah" onclick="return false">
                                    <label for="surat_jalan_merah_upload_name" class="col-6 font-weight-bold">Surat Jalan Merah</label>
                                    {{-- <div class="col-6">
                                        <input type="file" name='surat_jalan_merah_upload_name' id="surat_jalan_merah_upload" class="form-control" placeholder="Upload Surat Jalan Merah">
                                    </div> --}}
                                    <div class="col-lg-6 col-xs-offset-12">
                                        <div id="surat_jalan_merah" class="dropzone">
                                            <div class="dz-default dz-message"></div>
                                        </div>
                                    </div>
                                    <div id="surat_jalan_merah_upload"></div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" name="checksurat_jalan_hijau" id="checksurat_jalan_hijau" onclick="return false">
                                    <label for="surat_jalan_hijau_upload_name" class="col-6 font-weight-bold">Surat Jalan Hijau</label>
                                    {{-- <div class="col-6">
                                        <input type="file" name='surat_jalan_hijau_upload_name' id="surat_jalan_hijau_upload" class="form-control" placeholder="Upload Surat Jalan Hijau">
                                    </div> --}}
                                    <div class="col-lg-6 col-xs-offset-12">
                                        <div id="surat_jalan_hijau" class="dropzone">
                                            <div class="dz-default dz-message"></div>
                                        </div>
                                    </div>
                                    <div id="surat_jalan_hijau_upload"></div>
                                </div>
                            </div>
                            @elseif($kontrabon->jenis == 'supplier')
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" name="checkcopy_po" id="checkcopy_po" onclick="return false">
                                    <label for="copy_po_upload_name" class="col-6 font-weight-bold">Copy PO</label>
                                    {{-- <div class="col-6">
                                        <input type="file" name='copy_po_upload_name' id="copy_po_upload" class="form-control" placeholder="Upload copy PO">
                                    </div> --}}
                                    <div class="col-lg-6 col-xs-offset-12">
                                        <div id="copy_po" class="dropzone">
                                            <div class="dz-default dz-message"></div>
                                        </div>
                                    </div>
                                    <div id="copy_po_upload"></div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" name="checksurat_jalan_asli" id="checksurat_jalan_asli" onclick="return false">
                                    <label for="surat_jalan_asli_upload_name" class="col-6 font-weight-bold">Surat Jalan Asli</label>
                                    {{-- <div class="col-6">
                                        <input type="file" name='surat_jalan_asli_upload_name' id="surat_jalan_asli_upload" class="form-control" placeholder="Upload Surat Jalan Asli">
                                    </div> --}}
                                    <div class="col-lg-6 col-xs-offset-12">
                                        <div id="surat_jalan_asli" class="dropzone">
                                            <div class="dz-default dz-message"></div>
                                        </div>
                                    </div>
                                    <div id="surat_jalan_asli_upload"></div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" name="checkbtb" id="checkbtb" onclick="return false">
                                    <label for="btb_upload_name" class="col-6 font-weight-bold">BTB</label>
                                    {{-- <div class="col-6">
                                        <input type="file" name='btb_upload_name' id="btb_upload" class="form-control" placeholder="Upload BTB">
                                    </div> --}}
                                    <div class="col-lg-6 col-xs-offset-12">
                                        <div id="btb" class="dropzone">
                                            <div class="dz-default dz-message"></div>
                                        </div>
                                    </div>
                                    <div id="btb_upload"></div>
                                </div>
                            </div>
                            @elseif($kontrabon->jenis == 'po')
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" name="checkcopy_po_manual" id="checkcopy_po_manual" onclick="return false">
                                    <label for="copy_po_manual_upload_name" class="col-6 font-weight-bold">Copy PO Manual</label>
                                    {{-- <div class="col-6">
                                        <input type="file" name='copy_po_manual_upload_name' id="copy_po_manual_upload" class="form-control" placeholder="Upload Copy PO Manual">
                                    </div> --}}
                                    <div class="col-lg-6 col-xs-offset-12">
                                        <div id="copy_po_manual" class="dropzone">
                                            <div class="dz-default dz-message"></div>
                                        </div>
                                    </div>
                                    <div id="copy_po_manual_upload"></div>
                                </div>
                            </div>
                            <div class="form-check">
                                <div class="form-group row">
                                    <input type="checkbox" class="form-check-input" name="checktanda_terima" id="checktanda_terima" onclick="return false">
                                    <label for="tanda_terima_upload_name" class="col-6 font-weight-bold">Tanda Terima </label>
                                    {{-- <div class="col-6">
                                        <input type="file" name='tanda_terima_upload_name' id="tanda_terima_upload" class="form-control" placeholder="Upload Tanda Terima">
                                    </div> --}}
                                    <div class="col-lg-6 col-xs-offset-12">
                                        <div id="tanda_terima" class="dropzone">
                                            <div class="dz-default dz-message"></div>
                                        </div>
                                    </div>
                                    <div id="tanda_terima_upload"></div>
                                </div>
                            </div>
                            @endif                      
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <button type="submit" class="btn btn-info simpan">Simpan</button>
                </form>
            </div>
            <div class="card-footer">
                
            </div>
        </div>
    </div>
    <!-- /.col-->
  </div>
<!-- /.row -->

<!-- end modal -->
{{-- <div id="url" style="display:none;">{{route('media.show')}}</div> --}}
<div id="urldeletefile" style="display:none;">{{route('media.deletefile')}}</div>
<div id="urlupload" style="display:none;">{{route('media.store')}}</div>
<input type="hidden" id="kontrabonid" value="{{$kontrabon->id}}">
@endsection
@section('js')
<script type="text/javascript" src="{{asset('plugins/autonumeric/autoNumeric.js')}}"></script>
<script type="text/javascript" src="{{asset('plugins/jquery-validation/additional-methods.min.js')}}"></script>
<script type="text/javascript" src="{{asset('plugins/jquery-ui/jquery-ui.js')}}"></script>
<!-- dropzonejs -->
<script src="{{asset('plugins/dropzone/dropzone.js')}}"></script>
<script type="text/javascript" src="{{asset('dist/js/invoice.js')}}"></script>
@endsection
@section('javascript')
<script>
    Dropzone.autoDiscover = false;
    $(document).ready(function () {
        var idkontrabon = $("#kontrabonid").val();
        uncheckcekbox();
        if ($('#invoice').length) {
        var dropzoneinvoice = new Dropzone("div#invoice",{
            url: $("#urlupload").html(),
            method:"post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            acceptedFiles : "image/*,application/pdf",
            addRemoveLinks: true,
            init: function() {
                // $.ajax({
                //     url: $("#url").html(),
                //     type: 'post',
                //     headers: {
                //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                //     },
                //     data: {invoice_upload: 'invoice'},
                //     dataType: 'json',
                //     success: function(response){
                //         $.each(response, function(key,value) {
                //             var mockFile = { name: value.name, size: value.size };
                //             myDropzone.emit("addedfile", mockFile);
                //             myDropzone.emit("thumbnail", mockFile, value.path);
                //             myDropzone.emit("complete", mockFile);
                //         });
                //     }
                // });
                this.on("sending", function(file, xhr, formData){
                    formData.append('image', 'invoice');
                    formData.append('id_kontrabon', idkontrabon);
                });
            },
            success: function (file, response) {
                var count = dropzoneinvoice.getAcceptedFiles().length;
                if (response.status == 200) {
                    $("#invoice_upload").append('<input type="hidden" name="invoice_upload_name[]" value="'+response.newname+'">');
                    file.previewElement.classList.add("dz-success");
                    if (count > 0) {
                        $("#checkinvoice").prop('checked',true);
                        var fileuploded = file.previewElement.querySelector("[data-dz-name]");
                        fileuploded.innerHTML = response.newname; 
                        //Mengganti nama file asli dengan nama file dari respon server
                    }else{
                        $("#checkinvoice").prop('checked',false);
                    }
                }else{
                    file.previewElement.classList.add("dz-error");
                }
            },
            error: function (file, response) {
                file.previewElement.classList.add("dz-error");
            },
            removedfile: function(file, response) {
                var name = file.previewElement.querySelector('[data-dz-name]').innerHTML; 
                $.ajax({
                    type: 'POST',
                    url: $("#urldeletefile").html(),
                    data: {name: name, jenis:'invoice'},
                    dataType:'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success:function(data){
                        if (data.status == 200) {
                            var status = 'true';
                        }else if(data.status == 500){
                            var status = 'false';
                        }
                        if (status == 'true') {
                            var count = dropzoneinvoice.getAcceptedFiles().length;
                            if (count > 0) {
                                $("#checkinvoice").prop('checked',true);
                            }else{
                                $("#checkinvoice").prop('checked',false);
                            }
                            $("input[value='"+name+"'").remove();
                            var _ref;
                            return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
                        }else{
                            file.previewElement.classList.add("dz-error");
                        }
                    }
                });
            },
        })};
        if ($('#pajak').length) {
        var dropzonepajak = new Dropzone("div#pajak",{
            url: $("#urlupload").html(),
            method:"post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            acceptedFiles : "image/*,application/pdf",
            addRemoveLinks: true,
            init: function() {
                this.on("sending", function(file, xhr, formData){
                    formData.append('image', 'pajak');
                    formData.append('id_kontrabon', idkontrabon);
                });
            },
            success: function (file, response) {
                var count = dropzonepajak.getAcceptedFiles().length;
                if (response.status == 200) {
                    $("#pajak_upload").append('<input type="hidden" name="pajak_upload_name[]" value="'+response.newname+'">');
                    file.previewElement.classList.add("dz-success");
                    if (count > 0) {
                        var fileuploded = file.previewElement.querySelector("[data-dz-name]");
                        fileuploded.innerHTML = response.newname; 
                        $("#checkpajak").prop('checked',true);
                    }else{
                        $("#checkpajak").prop('checked',false);
                    }
                }else{
                    file.previewElement.classList.add("dz-error");
                }
            },
            error: function (file, response) {
                file.previewElement.classList.add("dz-error");
            },
            removedfile: function(file) {
                var name = file.previewElement.querySelector('[data-dz-name]').innerHTML;
                $.ajax({
                    type: 'POST',
                    url: $("#urldeletefile").html(),
                    data: {name: name, jenis:'pajak'},
                    dataType:'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success:function(data){
                        if (data.status == 200) {
                            var status = 'true';
                        }else if(data.status == 500){
                            var status = 'false';
                        }
                        if (status == 'true') {
                            var count = dropzonepajak.getAcceptedFiles().length;
                            if (count > 0) {
                                $("#checkpajak").prop('checked',true);
                            }else{
                                $("#checkpajak").prop('checked',false);
                            }
                            $("input[value='"+name+"'").remove();
                            var _ref;
                            return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
                        }else{
                            file.previewElement.classList.add("dz-error");
                        }
                    }
                });
            },
        })};
        if ($('#surat_jalan_merah').length) {
        var dropzonesuratjalanmerah = new Dropzone("div#surat_jalan_merah",{
            url: $("#urlupload").html(),
            method:"post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            acceptedFiles : "image/*,application/pdf",
            addRemoveLinks: true,
            init: function() {
                this.on("sending", function(file, xhr, formData){
                    formData.append('image', 'surat_jalan_merah');
                    formData.append('id_kontrabon', idkontrabon);
                });
            },
            success: function (file, response) {
                var count = dropzonesuratjalanmerah.getAcceptedFiles().length;
                if (response.status == 200) {
                    $("#surat_jalan_merah_upload").append('<input type="hidden" name="surat_jalan_merah_upload_name[]" value="'+response.newname+'">');
                    file.previewElement.classList.add("dz-success");
                    if (count > 0) {
                        var fileuploded = file.previewElement.querySelector("[data-dz-name]");
                        fileuploded.innerHTML = response.newname;
                        $("#checksurat_jalan_merah").prop('checked',true);
                    }else{
                        $("#checksurat_jalan_merah").prop('checked',false);
                    }
                }else{
                    file.previewElement.classList.add("dz-error");
                }
            },
            error: function (file, response) {
                file.previewElement.classList.add("dz-error");
            },
            removedfile: function(file) {
                var name = file.previewElement.querySelector('[data-dz-name]').innerHTML;
                $.ajax({
                    type: 'POST',
                    url: $("#urldeletefile").html(),
                    data: {name: name,jenis:'surat_jalan_merah'},
                    dataType:'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success:function(data){
                        if (data.status == 200) {
                            var status = 'true';
                        }else if(data.status == 500){
                            var status = 'false';
                        }
                        if (status == 'true') {
                            var count = dropzonesuratjalanmerah.getAcceptedFiles().length;
                            if (count > 0) {
                                $("#checksurat_jalan_merah").prop('checked',true);
                            }else{
                                $("#checksurat_jalan_merah").prop('checked',false);
                            }
                            $("input[value='"+name+"'").remove();
                            var _ref;
                            return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
                        }else{
                            file.previewElement.classList.add("dz-error");
                        }
                    }
                });
            },
        })};
        if ($('#surat_jalan_hijau').length) {
        var dropzonesuratjalanhijau = new Dropzone("div#surat_jalan_hijau",{
            url: $("#urlupload").html(),
            method:"post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            acceptedFiles : "image/*,application/pdf",
            addRemoveLinks: true,
            init: function() {
                this.on("sending", function(file, xhr, formData){
                    formData.append('image', 'surat_jalan_hijau');
                    formData.append('id_kontrabon', idkontrabon);
                });
            },
            success: function (file, response) {
                var count = dropzonesuratjalanhijau.getAcceptedFiles().length;
                if (response.status == 200) {
                    $("#surat_jalan_hijau_upload").append('<input type="hidden" name="surat_jalan_hijau_upload_name[]" value="'+response.newname+'">');
                    file.previewElement.classList.add("dz-success");
                    if (count > 0) {
                        var fileuploded = file.previewElement.querySelector("[data-dz-name]");
                        fileuploded.innerHTML = response.newname;
                        $("#checksurat_jalan_hijau").prop('checked',true);
                    }else{
                        $("#checksurat_jalan_hijau").prop('checked',false);
                    }
                }else{
                    file.previewElement.classList.add("dz-error");
                }
            },
            error: function (file, response) {
                file.previewElement.classList.add("dz-error");
            },
            removedfile: function(file) {
                var name = file.previewElement.querySelector('[data-dz-name]').innerHTML; 
                $.ajax({
                    type: 'POST',
                    url: $("#urldeletefile").html(),
                    dataType:'json',
                    data: {name: name, jenis:'surat_jalan_hijau'},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success:function(data){
                        if (data.status == 200) {
                            var status = 'true';
                        }else if(data.status == 500){
                            var status = 'false';
                        }
                        if (status == 'true') {
                            var count = dropzonesuratjalanhijau.getAcceptedFiles().length;
                            if (count > 0) {
                                $("#checksurat_jalan_hijau").prop('checked',true);
                            }else{
                                $("#checksurat_jalan_hijau").prop('checked',false);
                            }
                            $("input[value='"+name+"'").remove();
                            var _ref;
                            return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
                        }else{
                            file.previewElement.classList.add("dz-error");
                        }
                    }
                });
                
            },
        })};
        if ($('#copy_po').length) {
        var dropzonecopypo = new Dropzone("div#copy_po",{
            url: $("#urlupload").html(),
            method:"post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            acceptedFiles : "image/*,application/pdf",
            addRemoveLinks: true,
            init: function() {
                this.on("sending", function(file, xhr, formData){
                    formData.append('image', 'copy_po');
                    formData.append('id_kontrabon', idkontrabon);
                });
            },
            success: function (file, response) {
                var count = dropzonecopypo.getAcceptedFiles().length;
                if (response.status == 200) {
                    $("#copy_po_upload").append('<input type="hidden" name="copy_po_upload_name[]" value="'+response.newname+'">');
                    file.previewElement.classList.add("dz-success");
                    if (count > 0) {
                        var fileuploded = file.previewElement.querySelector("[data-dz-name]");
                        fileuploded.innerHTML = response.newname;
                        $("#checkcopy_po").prop('checked',true);
                    }else{
                        $("#checkcopy_po").prop('checked',false);
                    }
                }else{
                    file.previewElement.classList.add("dz-error");
                }
            },
            error: function (file, response) {
                file.previewElement.classList.add("dz-error");
            },
            removedfile: function(file) {
                var name = file.previewElement.querySelector('[data-dz-name]').innerHTML; 
                $.ajax({
                    type: 'POST',
                    url: $("#urldeletefile").html(),
                    dataType:'json',
                    data: {name: name, jenis:'copy_po'},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success:function(data){
                        if (data.status == 200) {
                            var status = 'true';
                        }else if(data.status == 500){
                            var status = 'false';
                        }
                        if (status == 'true') {
                            var count = dropzonecopypo.getAcceptedFiles().length;
                            if (count > 0) {
                                $("#checkcopy_po").prop('checked',true);
                            }else{
                                $("#checkcopy_po").prop('checked',false);
                            }
                            $("input[value='"+name+"'").remove();
                            var _ref;
                            return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
                        }else{
                            file.previewElement.classList.add("dz-error");
                        }
                    }
                });
                
            },
        })};
        if ($('#surat_jalan_asli').length) {
        var dropzonesuratjalanasli = new Dropzone("div#surat_jalan_asli",{
            url: $("#urlupload").html(),
            method:"post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            acceptedFiles : "image/*,application/pdf",
            addRemoveLinks: true,
            init: function() {
                this.on("sending", function(file, xhr, formData){
                    formData.append('image', 'surat_jalan_asli');
                    formData.append('id_kontrabon', idkontrabon);
                });
            },
            success: function (file, response) {
                var count = dropzonesuratjalanasli.getAcceptedFiles().length;
                if (response.status == 200) {
                    $("#surat_jalan_asli_upload").append('<input type="hidden" name="surat_jalan_asli_upload_name[]" value="'+response.newname+'">');
                    file.previewElement.classList.add("dz-success");
                    if (count > 0) {
                        var fileuploded = file.previewElement.querySelector("[data-dz-name]");
                        fileuploded.innerHTML = response.newname;
                        $("#checksurat_jalan_asli").prop('checked',true);
                    }else{
                        $("#checksurat_jalan_asli").prop('checked',false);
                    }
                }else{
                    file.previewElement.classList.add("dz-error");
                }
            },
            error: function (file, response) {
                file.previewElement.classList.add("dz-error");
            },
            removedfile: function(file) {
                var name = file.previewElement.querySelector('[data-dz-name]').innerHTML;  
                $.ajax({
                    type: 'POST',
                    url: $("#urldeletefile").html(),
                    dataType:'json',
                    data: {name: name, jenis:'surat_jalan_asli'},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success:function(data){
                        if (data.status == 200) {
                            var status = 'true';
                        }else if(data.status == 500){
                            var status = 'false';
                        }
                        if (status == 'true') {
                            var count = dropzonesuratjalanasli.getAcceptedFiles().length;
                            if (count > 0) {
                                $("#checksurat_jalan_asli").prop('checked',true);
                            }else{
                                $("#checksurat_jalan_asli").prop('checked',false);
                            }
                            $("input[value='"+name+"'").remove();
                            var _ref;
                            return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
                        }else{
                            file.previewElement.classList.add("dz-error");
                        }
                    }
                });
                
            },
        })};
        if ($('#btb').length) {
        var dropzonebtb = new Dropzone("div#btb",{
            url: $("#urlupload").html(),
            method:"post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            acceptedFiles : "image/*,application/pdf",
            addRemoveLinks: true,
            init: function() {
                this.on("sending", function(file, xhr, formData){
                    formData.append('image', 'btb');
                    formData.append('id_kontrabon', idkontrabon);
                });
            },
            success: function (file, response) {
                var count = dropzonebtb.getAcceptedFiles().length;
                if (response.status == 200) {
                    $("#btb_upload").append('<input type="hidden" name="btb_upload_name[]" value="'+response.newname+'">');
                    file.previewElement.classList.add("dz-success");
                    if (count > 0) {
                        var fileuploded = file.previewElement.querySelector("[data-dz-name]");
                        fileuploded.innerHTML = response.newname;
                        $("#checkbtb").prop('checked',true);
                    }else{
                        $("#checkbtb").prop('checked',false);
                    }
                }else{
                    file.previewElement.classList.add("dz-error");
                }
            },
            error: function (file, response) {
                file.previewElement.classList.add("dz-error");
            },
            removedfile: function(file) {
                var name = file.previewElement.querySelector('[data-dz-name]').innerHTML; 
                $.ajax({
                    type: 'POST',
                    url: $("#urldeletefile").html(),
                    dataType:'json',
                    data: {name: name, jenis:'btb'},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success:function(data){
                        if (data.status == 200) {
                            var status = 'true';
                        }else if(data.status == 500){
                            var status = 'false';
                        }
                        if (status == 'true') {
                            var count = dropzonebtb.getAcceptedFiles().length;
                            if (count > 0) {
                                $("#checkbtb").prop('checked',true);
                            }else{
                                $("#checkbtb").prop('checked',false);
                            }
                            $("input[value='"+name+"'").remove();
                            var _ref;
                            return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
                        }else{
                            file.previewElement.classList.add("dz-error");
                        }
                    }
                });
            },
        })};
        if ($('#copy_po_manual').length) {
        var dropzonecopypomanual = new Dropzone("div#copy_po_manual",{
            url: $("#urlupload").html(),
            method:"post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            acceptedFiles : "image/*,application/pdf",
            addRemoveLinks: true,
            init: function() {
                this.on("sending", function(file, xhr, formData){
                    formData.append('image', 'copy_po_manual');
                    formData.append('id_kontrabon', idkontrabon);
                });
            },
            success: function (file, response) {
                var count = dropzonecopypomanual.getAcceptedFiles().length;
                if (response.status == 200) {
                    $("#copy_po_manual_upload").append('<input type="hidden" name="copy_po_manual_upload_name[]" value="'+response.newname+'">');
                    file.previewElement.classList.add("dz-success");
                    if (count > 0) {
                        var fileuploded = file.previewElement.querySelector("[data-dz-name]");
                        fileuploded.innerHTML = response.newname;
                        $("#checkcopy_po_manual").prop('checked',true);
                    }else{
                        $("#checkcopy_po_manual").prop('checked',false);
                    }
                }else{
                    file.previewElement.classList.add("dz-error");
                }
            },
            error: function (file, response) {
                file.previewElement.classList.add("dz-error");
            },
            removedfile: function(file) {
                var name = file.previewElement.querySelector('[data-dz-name]').innerHTML; 
                $.ajax({
                    type: 'POST',
                    url: $("#urldeletefile").html(),
                    dataType:'json',
                    data: {name: name, jenis:'copy_po_manual'},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success:function(data){
                        if (data.status == 200) {
                            var status = 'true';
                        }else if(data.status == 500){
                            var status = 'false';
                        }
                        if (status == 'true') {
                            var count = dropzonecopypomanual.getAcceptedFiles().length;
                            if (count > 0) {
                                $("#checkcopy_po_manual_upload").prop('checked',true);
                            }else{
                                $("#checkcopy_po_manual_upload").prop('checked',false);
                            }
                            $("input[value='"+name+"'").remove();
                            var _ref;
                            return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
                        }else{
                            file.previewElement.classList.add("dz-error");
                        }
                    }
                });
            },
        })};
        if ($('#tanda_terima').length) {
        var dropzonetandaterima = new Dropzone("div#tanda_terima",{
            url: $("#urlupload").html(),
            method:"post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            acceptedFiles : "image/*,application/pdf",
            addRemoveLinks: true,
            init: function() {
                this.on("sending", function(file, xhr, formData){
                    formData.append('image', 'tanda_terima');
                    formData.append('id_kontrabon', idkontrabon);
                });
            },
            success: function (file, response) {
                var count = dropzonetandaterima.getAcceptedFiles().length;
                if (response.status == 200) {
                    $("#tanda_terima_upload").append('<input type="hidden" name="tanda_terima_upload_name[]" value="'+response.newname+'">');
                    file.previewElement.classList.add("dz-success");
                    if (count > 0) {
                        var fileuploded = file.previewElement.querySelector("[data-dz-name]");
                        fileuploded.innerHTML = response.newname;
                        $("#checktanda_terima").prop('checked',true);
                    }else{
                        $("#checktanda_terima").prop('checked',false);
                    }
                }else{
                    file.previewElement.classList.add("dz-error");
                }
            },
            error: function (file, response) {
                file.previewElement.classList.add("dz-error");
            },
            removedfile: function(file) {
                var name = file.previewElement.querySelector('[data-dz-name]').innerHTML; 
                $.ajax({
                    type: 'POST',
                    url: $("#urldeletefile").html(),
                    dataType:'json',
                    data: {name: name, jenis:'tanda_terima'},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success:function(data){
                        if (data.status == 200) {
                            var status = 'true';
                        }else if(data.status == 500){
                            var status = 'false';
                        }
                        if (status == 'true') {
                            var count = dropzonetandaterima.getAcceptedFiles().length;
                            if (count > 0) {
                                $("#checktanda_terima").prop('checked',true);
                            }else{
                                $("#checktanda_terima").prop('checked',false);
                            }
                            $("input[value='"+name+"'").remove();
                            var _ref;
                            return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
                        }else{
                            file.previewElement.classList.add("dz-error");
                        }
                    }
                });
            },
        })};

        function uncheckcekbox(){
            $("#checkinvoice").prop('checked',false);
            $("#checkpajak").prop('checked',false);
            $("#checksurat_jalan_merah").prop('checked',false);
            $("#checksurat_jalan_hijau").prop('checked',false);
            $("#checkcopy_po").prop('checked',false);
            $("#checksurat_jalan_asli").prop('checked',false);
            $("#checkbtb").prop('checked',false);
            $("#checkcopy_po_manual").prop('checked',false);
            $("#checktanda_terima").prop('checked',false);
        }
    });
</script>
    
@endsection