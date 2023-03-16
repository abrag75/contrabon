$(document).ready(function(){
    var oTable = $('#example1').dataTable({
        columnDefs: [{
            orderable: false,
            targets: 0,
        }],
        order: [[1, 'desc']]
    });
    var allPages = oTable.fnGetNodes();
    $('#checkAll').click( function () {
        if ($(this).hasClass('allChecked')) {
            $('input[type="checkbox"]', allPages).prop('checked', false);
            $(".btn-bayar").attr('disabled','disabled');
        } else {
            $('input[type="checkbox"]', allPages).prop('checked', true);
            $(".btn-bayar").removeAttr('disabled');
        }
        $(this).toggleClass('allChecked');
    });

    if ($('input[type="checkbox"]', allPages).length < 1) {
        $('#checkAll').attr('disabled','disabled');
    }else{
        $('#checkAll').removeAttr('disabled');
    }

    $("#example1 tbody").on('change', "input[type='checkbox']", function(){
        if ($(this).is(':checked')) {
          $(this).attr("checked", true);
          if ($("input[class='check']:checked").length > 0) {
            $(".btn-bayar").removeAttr('disabled');
          }
        }else{
          $(this).attr("checked", false);
          if ($("input[class='check']:checked").length < 1) {
            $(".btn-bayar").attr('disabled','disabled');
          }
        }
      });

    $('input[name="tgl_faktur"]').datepicker({ 
        changeYear: true,
        changeMonth: true,
        maxDate:0,
        dateFormat : 'dd/mm/yy'});
    $.validator.addMethod('filesize', function (value, element, param) {
        return this.optional(element) || (element.files[0].size <= param)
    });
    $('#form-add').validate({
        rules: {
            no_invoice: {
                required: true,
            },
            tgl_faktur: {
                required: true,
            },
            nominal_invoice: {
                required: true,
            },
            // checkinvoice: {
            //     required: true,
            // },
            // checkpajak: {
            //     required: true,
            // },
            // checksurat_jalan_merah: {
            //     required: true,
            // },
            // checksurat_jalan_hijau: {
            //     required: true,
            // },
            // checkcopy_po: {
            //     required: true,
            // },
            // checksurat_jalan_asli: {
            //     required: true,
            // },
            // checkbtb: {
            //     required: true,
            // },
            // checkcopy_po_manual: {
            //     required: true,
            // },
            // checktanda_terima: {
            //     required: true,
            // },
            // invoice_upload_name: {
            //     required: true,
            //     filesize: 1048576,
            // },
            // pajak_upload_name: {
            //     filesize: 1048576,
            // },
            // surat_jalan_merah_upload_name: {
            //     required: true,
            //     filesize: 1048576,
            // },
            // surat_jalan_hijau_upload_name: {
            //     required: true,
            //     filesize: 1048576,
            // },
            // copy_po_upload_name: {
            //     required: true,
            //     filesize: 1048576,
            // },
            // surat_jalan_asli_upload_name: {
            //     required: true,
            //     filesize: 1048576,
            // },
            // btb_upload_name: {
            //     required: true,
            //     filesize: 1048576,
            // },
            // copy_po_manual_upload_name: {
            //     required: true,
            //     filesize: 1048576,
            // },
            // tanda_terima_upload_name: {
            //     required: true,
            //     filesize: 1048576,
            // },
        },
        messages: {
            no_invoice: {
                required: "No Invoice tidak boleh kosong",
            },
            tgl_faktur: {
                required: "Tanggal Faktur tidak boleh kosong",
            },
            nominal_invoice: {
                required: "Nominal Invoice tidak boleh kosong",
            },
            // checkinvoice: {
            //     required: "File tidak boleh kosong",
            // },
            // checkpajak: {
            //     required: "File tidak boleh kosong",
            // },
            // checksurat_jalan_merah: {
            //     required: "File tidak boleh kosong",
            // },
            // checksurat_jalan_hijau: {
            //     required: "File tidak boleh kosong",
            // },
            // checkcopy_po: {
            //     required: "File tidak boleh kosong",
            // },
            // checksurat_jalan_asli: {
            //     required: "File tidak boleh kosong",
            // },
            // checkbtb: {
            //     required: "File tidak boleh kosong",
            // },
            // checkcopy_po_manual: {
            //     required: "File tidak boleh kosong",
            // },
            // checktanda_terima: {
            //     required: "File tidak boleh kosong",
            // },
            // invoice_upload_name: {
            //     required: "inputan tidak boleh kosong",
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // pajak_upload_name: {
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // surat_jalan_merah_upload_name: {
            //     required: "inputan tidak boleh kosong",
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // surat_jalan_hijau_upload_name: {
            //     required: "inputan tidak boleh kosong",
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // copy_po_upload_name: {
            //     required: "inputan tidak boleh kosong",
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // surat_jalan_asli_upload_name: {
            //     required: "inputan tidak boleh kosong",
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // btb_upload_name: {
            //     required: "inputan tidak boleh kosong",
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // copy_po_manual_upload_name: {
            //     required: "inputan tidak boleh kosong",
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // tanda_terima_upload_name: {
            //     required: "inputan tidak boleh kosong",
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        }
    });
    $('#form-edit').validate({
        rules: {
            no_invoice: {
                required: true,
            },
            tgl_faktur: {
                required: true,
            },
            nominal_invoice: {
                required: true,
            },
            // invoice_upload_name: {
            //     filesize: 1048576,
            // },
            // pajak_upload_name: {
            //     filesize: 1048576,
            // },
            // surat_jalan_merah_upload_name: {
            //     filesize: 1048576,
            // },
            // surat_jalan_hijau_upload_name: {
            //     filesize: 1048576,
            // },
            // copy_po_upload_name: {
            //     filesize: 1048576,
            // },
            // surat_jalan_asli_upload_name: {
            //     filesize: 1048576,
            // },
            // btb_upload_name: {
            //     filesize: 1048576,
            // },
            // copy_po_manual_upload_name: {
            //     filesize: 1048576,
            // },
            // tanda_terima_upload_name: {
            //     filesize: 1048576,
            // },
        },
        messages: {
            no_invoice: {
                required: "No Invoice tidak boleh kosong",
            },
            tgl_faktur: {
                required: "Tanggal Faktur tidak boleh kosong",
            },
            nominal_invoice: {
                required: "Nominal Invoice tidak boleh kosong",
            },
            // invoice_upload_name: {
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // pajak_upload_name: {
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // surat_jalan_merah_upload_name: {
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // surat_jalan_hijau_upload_name: {
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // copy_po_upload_name: {
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // surat_jalan_asli_upload_name: {
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // btb_upload_name: {
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // copy_po_manual_upload_name: {
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
            // tanda_terima_upload_name: {
            //     filesize: "Ukuran file tidak boleh melebihi 1 MB",
            // },
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        }
    });
    $("#example1 tbody").on('click', ".update", function(){
        var id = $(this).data('id');
        var url = $("#url").html();
        $.ajax({
            url :url+'/'+id,
            type :"get",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType : 'json',
            beforeSend:function(){
                $("#id_invoice").val("");
                $("#no_invoice_update").val("");
                $("#tgl_faktur_update").val("");
                $("#nominal_invoice_update").val("");
                $('#form-edit')[0].reset();
            },
            success:function(data){
                $("#id_invoice").val(data.id);
                $("#no_invoice_update").val(data.no_invoice);
                $("#tgl_faktur_update").val(formattanggal(data.tgl_faktur));
                $("#nominal_invoice_update").val(formatCurrency(data.nominal_invoice));
                $("#modal-update").modal('show');
            }
        });
    })

    $("#example1 tbody").on('click', ".delete", function(){
        Swal.fire({
          title: 'Data Akan Di Hapus',
          text: "Yakin akan menghapus data ini",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                var id = $(this).data('id');
                var url = $("#urldelete").html();
                window.location.href = url+'/'+id;
            }
        });
    });

    $("#example1 tbody").on('click', ".teruskan", function(){
      $("#no_invoice_teruskan").val('');
      var id = $(this).data('id');
      $("#no_invoice_teruskan").val(id);
      $("#modal-teruskan").modal('show');
    });

    $("#example1 tbody").on('click', ".viewfile", function(){
        var id = $(this).data('invoice');
        var name = $(this).data('name');
        var url = $("#urlviewfile").html();
        var urldownload = $("#downloadfile").html();
        var path = $(this).data('path');
        $.ajax({
            url :url,
            type :"post",
            data :{id:id, name:name},
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType : 'json',
            beforeSend:function(){
                $("#table-image").html('');
            },
            success:function(data){
                var html = '';
                var no = 1;
                $.each(data, function (index, value) {
                    if (name == 'invoice') {
                        var point = value.invoice_upload;
                    }else if(name == 'pajak') {
                        var point = value.pajak_upload;
                    }else if(name == 'surat_jalan_merah') {
                        var point = value.surat_jalan_merah_upload;
                    }else if(name == 'surat_jalan_hijau') {
                        var point = value.surat_jalan_hijau_upload;
                    }else if(name == 'copy_po') {
                        var point = value.copy_po_upload;
                    }else if(name == 'surat_jalan_asli') {
                        var point = value.surat_jalan_asli_upload;
                    }else if(name == 'btb') {
                        var point = value.btb_hijau_upload;
                    }else if(name == 'copy_po_manual') {
                        var point = value.copy_po_manual_upload;
                    }else if(name == 'tanda_terima') {
                        var point = value.tanda_terima_upload;
                    }
                    html +='<tr>';
                    html +='<td>'+ no++ +'</td>'
                    html +='<td><a href="'+urldownload+'/'+path+'/'+id+'/'+point+'">'+point+'</td>';
                    html +='</tr>';
                });
                $("#table-image").html(html);
                $("#modal-download").modal('show');
            }
        });
    });

    $(".simpan_teruskan").click(function(){
        $("#form-teruskan").submit();
    });

    $("#example1 tbody").on('click', ".bayar", function(){
        Swal.fire({
          title: 'Peringatan',
          text: "Pastikan invoice ini sudah lunas sebelum memilih bayar",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                var id = $(this).data('id');
                var url = $("#urlbayar").html();
                window.location.href = url+'/'+id;
            }
        });
    });

    $(".btn-bayar").click(function(){
        Swal.fire({
            title: 'Peringatan',
            text: "Invoice yang di cek akan dinyatakan lunas ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                var html = '';
                var idinv = $("#example1 input[name='id_invoice[]']:checked").map(function(){
                    html += '<input type="hidden" name="id[]" value="'+$(this).val()+'">'
                    // return $(this).val();
                }).get();
                $("#idinvoices").html(html);
                $("#form-bayar").submit();
            }
        });
    })

    $("#invoice_upload").change(function(){
        var browse = $("#invoice_upload")[0].files.length;
        if (browse == 0) {
            $("#invoice_upload").val('');
            $("#checkinvoice").prop('checked',false);   
        }else{
            $("#checkinvoice").prop('checked',true);   
        }
    });

    $("#checkinvoice").click(function(){
        if ($("#checkinvoice").is(':checked') == false) {
            $("#invoice_upload").val('');
        }
    });

    $("#pajak_upload").change(function(){
        var browse = $("#pajak_upload")[0].files.length;
        if (browse == 0) {
            $("#pajak_upload").val('');
            $("#checkpajak").prop('checked',false);   
        }else{
            $("#checkpajak").prop('checked',true);   
        }
    });
    
    $("#checkpajak").click(function(){
        if ($("#checkpajak").is(':checked') == false) {
            $("#pajak_upload").val('');
        }
    });

    $("#surat_jalan_merah_upload").change(function(){
        var browse = $("#surat_jalan_merah_upload")[0].files.length;
        if (browse == 0) {
            $("#surat_jalan_merah_upload").val('');
            $("#checksurat_jalan_merah").prop('checked',false);   
        }else{
            $("#checksurat_jalan_merah").prop('checked',true);   
        }
    });

    $("#checksurat_jalan_merah").click(function(){
        var chek = $("#checksurat_jalan_merah").is(':checked');
        if (chek == false) {
            $("#surat_jalan_merah_upload").val('');
        }
    });

    $("#surat_jalan_hijau_upload").change(function(){
        var browse = $("#surat_jalan_hijau_upload")[0].files.length;
        if (browse == 0) {
            $("#surat_jalan_hijau_upload").val('');
            $("#checksurat_jalan_hijau").prop('checked',false);   
        }else{
            $("#checksurat_jalan_hijau").prop('checked',true);   
        }
    });

    $("#checksurat_jalan_hijau").click(function(){
        var chek = $("#checksurat_jalan_hijau").is(':checked');
        if (chek == false) {
            $("#surat_jalan_hijau_upload").val(''); 
        }
    });

    $("#copy_po_upload").change(function(){
        var browse = $("#copy_po_upload")[0].files.length;
        if (browse == 0) {
            $("#copy_po_upload").val('');
            $("#checkcopy_po").prop('checked',false);   
        }else{
            $("#checkcopy_po").prop('checked',true);   
        }
    });

    $("#checkcopy_po").click(function(){
        var chek = $("#checkcopy_po").is(':checked');
        if (chek == false) {
            $("#copy_po_upload").val('');
        }
    });

    $("#surat_jalan_asli_upload").change(function(){
        var browse = $("#surat_jalan_asli_upload")[0].files.length;
        if (browse == 0) {
            $("#surat_jalan_asli_upload").val('');
            $("#checksurat_jalan_asli").prop('checked',false);   
        }else{
            $("#checksurat_jalan_asli").prop('checked',true);   
        }
    });

    $("#checksurat_jalan_asli").click(function(){
        var chek = $("#checksurat_jalan_asli").is(':checked');
        if (chek == false) {
            $("#surat_jalan_asli_upload").val('');
        }
    });

    $("#btb_upload").change(function(){
        var browse = $("#btb_upload")[0].files.length;
        if (browse == 0) {
            $("#btb_upload").val('');
            $("#checkbtb").prop('checked',false);   
        }else{
            $("#checkbtb").prop('checked',true);   
        }
    });

    $("#checkbtb").click(function(){
        var chek = $("#checkbtb").is(':checked');
        if (chek == false) {
            $("#btb_upload").val('');
        }
    });

    $("#copy_po_manual_upload").change(function(){
        var browse = $("#copy_po_manual_upload")[0].files.length;
        if (browse == 0) {
            $("#copy_po_manual_upload").val('');
            $("#checkcopy_po_manual").prop('checked',false);   
        }else{
            $("#checkcopy_po_manual").prop('checked',true);   
        }
    });

    $("#checkcopy_po_manual").click(function(){
        var chek = $("#checkcopy_po_manual").is(':checked');
        if (chek == false) {
            $("#copy_po_manual_upload").val('');
        }
    });

    $("#tanda_terima_upload").change(function(){
        var browse = $("#tanda_terima_upload")[0].files.length;
        if (browse == 0) {
            $("#tanda_terima_upload").val('');
            $("#checktanda_terima").prop('checked',false);   
        }else{
            $("#checktanda_terima").prop('checked',true);   
        }
    });

    $("#checktanda_terima").click(function(){
        var chek = $("#checktanda_terima").is(':checked');
        if (chek == false) {
            $("#tanda_terima_upload").val('');
        }
    });

    $('input[name="nominal_invoice"]').autoNumeric('init', {
      aSep: ',', 
      aDec: '.',
      aForm: true,
      vMax: '999999999999',
      vMin: '-999999999'
    });

    function formattanggal(now) {
        let date = new Date(now);
        let year = date.getFullYear();
        let month = (1 + date.getMonth()).toString().padStart(2, '0');
        let day = date.getDate().toString().padStart(2, '0');
      
        return day + '/' + month + '/' + year;
    }

    function formatCurrency(angka, prefix){
        if (angka == null) {
            angka = 0;
        }
      var number_string = angka.toString(),
      split           = number_string.split(','),
      sisa            = split[0].length % 3,
      rupiah          = split[0].substr(0, sisa),
      ribuan          = split[0].substr(sisa).match(/\d{3}/gi);

      // tambahkan titik jika yang di input sudah menjadi angka ribuan
      if(ribuan){
        separator = sisa ? ',' : '';
        rupiah += separator + ribuan.join(',');
      }
      rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
      return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }
});