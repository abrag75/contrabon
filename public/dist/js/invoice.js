$(document).ready(function(){
    $('#example1').DataTable();
    $.validator.addMethod('filesize', function (value, element, param) {
        return this.optional(element) || (element.files[0].size <= param)
    });
    $('#form-add').validate({
        rules: {
            no_invoice: {
                required: true,
            },
            invoice_upload_name: {
                required: true,
                filesize: 1048576,
            },
            pajak_upload_name: {
                filesize: 1048576,
            },
            surat_jalan_merah_upload_name: {
                required: true,
                filesize: 1048576,
            },
            surat_jalan_hijau_upload_name: {
                required: true,
                filesize: 1048576,
            },
            copy_po_upload_name: {
                required: true,
                filesize: 1048576,
            },
            surat_jalan_asli_upload_name: {
                required: true,
                filesize: 1048576,
            },
            btb_upload_name: {
                required: true,
                filesize: 1048576,
            },
            copy_po_manual_upload_name: {
                required: true,
                filesize: 1048576,
            },
            tanda_terima_upload_name: {
                required: true,
                filesize: 1048576,
            },
        },
        messages: {
            no_invoice: {
                required: "No Invoice tidak boleh kosong",
            },
            invoice_upload_name: {
                required: "inputan tidak boleh kosong",
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            pajak_upload_name: {
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            surat_jalan_merah_upload_name: {
                required: "inputan tidak boleh kosong",
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            surat_jalan_hijau_upload_name: {
                required: "inputan tidak boleh kosong",
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            copy_po_upload_name: {
                required: "inputan tidak boleh kosong",
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            surat_jalan_asli_upload_name: {
                required: "inputan tidak boleh kosong",
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            btb_upload_name: {
                required: "inputan tidak boleh kosong",
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            copy_po_manual_upload_name: {
                required: "inputan tidak boleh kosong",
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            tanda_terima_upload_name: {
                required: "inputan tidak boleh kosong",
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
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
            invoice_upload_name: {
                filesize: 1048576,
            },
            pajak_upload_name: {
                filesize: 1048576,
            },
            surat_jalan_merah_upload_name: {
                filesize: 1048576,
            },
            surat_jalan_hijau_upload_name: {
                filesize: 1048576,
            },
            copy_po_upload_name: {
                filesize: 1048576,
            },
            surat_jalan_asli_upload_name: {
                filesize: 1048576,
            },
            btb_upload_name: {
                filesize: 1048576,
            },
            copy_po_manual_upload_name: {
                filesize: 1048576,
            },
            tanda_terima_upload_name: {
                filesize: 1048576,
            },
        },
        messages: {
            no_invoice: {
                required: "No Invoice tidak boleh kosong",
            },
            invoice_upload_name: {
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            pajak_upload_name: {
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            surat_jalan_merah_upload_name: {
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            surat_jalan_hijau_upload_name: {
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            copy_po_upload_name: {
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            surat_jalan_asli_upload_name: {
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            btb_upload_name: {
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            copy_po_manual_upload_name: {
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
            tanda_terima_upload_name: {
                filesize: "Ukuran file tidak boleh melebihi 1 MB",
            },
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
                $('#form-edit')[0].reset();
            },
            success:function(data){
                $("#id_invoice").val(data.id);
                $("#no_invoice_update").val(data.no_invoice);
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
});