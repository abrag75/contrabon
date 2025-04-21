$(document).ready(function(){
  var oTable = $('#example1').dataTable({
    stateSave: true,
    columnDefs: [{
      orderable: false,
      targets: 0,
    },
    {
      targets: 13,
      searchable: true,
      visible: false
    }
    ],
    order: [[1, 'desc']]
  });
  var allPages = oTable.fnGetNodes();
  $('#checkAll').click( function () {
      if ($(this).hasClass('allChecked')) {
          $('input[type="checkbox"]', allPages).prop('checked', false);
          $(".btn-teruskan").attr('disabled','disabled');
      } else {
          $('input[type="checkbox"]', allPages).prop('checked', true);
          $(".btn-teruskan").removeAttr('disabled');
      }
      $(this).toggleClass('allChecked');
  });
  if ($('input[type="checkbox"]', allPages).length < 1) {
    $('#checkAll').attr('disabled','disabled');
  }else{
    $('#checkAll').removeAttr('disabled');
  }

  $( "#tanggal1" ).datepicker({dateFormat: 'dd-mm-yy'});
  $( "#tanggal2" ).datepicker({dateFormat: 'dd-mm-yy'});
  $( "#tanggal3" ).datepicker({dateFormat: 'dd-mm-yy'});
  $('input[name="created_at"]').datepicker({ 
    changeYear: true,
    changeMonth: true,
    // maxDate:0,
    dateFormat : 'dd/mm/yy'});
  $("#tanggal_lunas").datepicker({dateFormat: 'dd-mm-yy'});
  $('#form-add').validate({
    rules: {
      jenis: {
        required: true,
      },
      supplier: {
        required: true,
      },
      // jumlah_tagihan: {
      //   required: true,
      //   number:true,
      // }
    },
    messages: {
      jenis: {
        required: "Pilih salah satu jenis",
      },
      supplier: {
        required: "Nama supplier tidak boleh kosong",
      },
      // jumlah_tagihan: {
      //   required: "Tagihan tidak boleh kosong",
      //   number:"tidak boleh mengandung karakter huruf",
      // }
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
      jenis: {
        required: true,
      },
      supplier: {
        required: true,
      },
      jumlah_tagihan: {
        required: true,
        number:true,
      }
    },
    messages: {
      jenis: {
        required: "Pilih salah satu jenis",
      },
      supplier: {
        required: "Nama supplier tidak boleh kosong",
      },
      jumlah_tagihan: {
        required: "Tagihan tidak boleh kosong",
        number:"tidak boleh mengandung karakter huruf",
      }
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
  $('#form-teruskan').validate({
    rules:{
      pilih_invoice: {
        required: true,
      },
    },
    messages: {
      pilih_invoice: {
        required: 'Pilih salah satu invoice',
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
  })
  $('#form-tolak').validate({
    rules:{
      tolak: {
        required: true,
      },
    },
    messages: {
      tolak: {
        required: 'Alasan harus di isi tidak boleh kosong',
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
  })
  $('#form-note').validate({
    rules:{
      note: {
        required: true,
      },
    },
    messages: {
      note: {
        required: 'Note harus diisi tidak boleh kosong',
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
  })
  $('#form-tanggal_lunas').validate({
    rules:{
      tanggal_lunas: {
        required: true,
      },
    },
    messages: {
      tanggal_lunas: {
        required: 'Tanggal harus diisi tidak boleh kosong',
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
  })
  $('#form-smis').validate({
    rules:{
      idsmis: {
        required: true,
      },
    },
    messages: {
      idsmis: {
        required: 'ID harus diisi tidak boleh kosong',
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
  })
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
        $("#id_update").val(data.id);
        $("#jenis_cb").val(data.jenis).change();
        $("#supplier").val(data.supplier);
        $("#jumlah_tagihan").val(formatCurrency(data.jumlah_tagihan));
        $("#modal-update").modal('show');
      }
    });
  })

  $("#example1 tbody").on('click', ".acc_manager", function(){
    Swal.fire({
      title: 'Peringatan',
      text: "Kontrabon akan di teruskan ke Manager",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'OK'
    }).then((result) => {
      if (result.isConfirmed) {
        var id = $(this).data('id');
        var url = $("#urlrequestacc").html();
        window.location.href = url+'/'+id;
      }
    });
  });

  $("#example1 tbody").on('click', ".acc_direktur", function(){
      Swal.fire({
        title: 'Peringatan',
        text: "Kontrabon akan di teruskan ke Direktur",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'OK'
      }).then((result) => {
        if (result.isConfirmed) {
          var id = $(this).data('id');
          $("#id").val(id);
          $("#form-acc_direktur").submit();
          // $("#modal-default").modal('show');
        }
      });
  });

  $("#example1 tbody").on('click', ".terima_direktur", function(){
      Swal.fire({
        title: 'Peringatan',
        text: "Kontrabon Akan di Acc oleh Direktur",
        icon: 'question',
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'OK',
        denyButtonText: `Tolak`,
      }).then((result) => {
        if (result.isConfirmed) {
          var id = $(this).data('id');
          $("#id_terima").val(id);
          $("#ditolak").val("");
          $("#flag_acc").val("");
          $("#flag_acc").val("1");
          $("#form-terima_direktur").submit();
        } else if (result.isDenied) {
          Swal.fire({
            title: 'Tolak Kontrabon',
            text: "kontrabon ini akan di tolak ?",
            icon: 'warning',
            input : 'text',
            inputPlaceholder:'Masukan keterangan tolak',
            showCancelButton: true,
            confirmButtonText: 'Ok',
          }).then((result) => {
            if (result.isConfirmed) {
              var id = $(this).data('id');
              $("#id_terima").val(id);
              $("#ditolak").val("");
              $("#ditolak").val(result.value);
              $("#flag_acc").val("");
              $("#flag_acc").val("2");
              $("#form-terima_direktur").submit();
            }
          })

        }
      });
  });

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

  $("#example1 tbody").on('click', ".batal", function(){
    Swal.fire({
      title: 'Batalkan Kontrabon !',
      text: "Yakin akan membatalkan kontrabon ini ?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'OK'
    }).then((result) => {
      if (result.isConfirmed) {
        var id = $(this).data('id');
        var url = $("#urlbatal").html();
        window.location.href = url+'/'+id;
      }
    });
  });

  $("#example1 tbody").on('click', ".teruskan", function(){
    var id = $(this).data('id');
    var url = $("#urlteruskan").html();
    $.ajax({
      url :url,
      type :"post",
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data:{id:id},
      dataType : 'json',
      beforeSend:function(){
        $('#form-teruskan')[0].reset();
      },
      success:function(data){
        var html = '';
        $.each(data, function(index, value){
          html += '<div class="form-group row">'
          html += '<div class="col-6">'
          html += '<div class="form-check">'
          html += '<input type="checkbox" name="no_invoice[]" class="form-check-input" value="'+value.id+'">'
          html +='<label class="form-check-label">'+value.no_invoice+'</label>'
          html +='</div>'
          html +='</div>'
          html +='</div>'
        });
        $("#id_kontrabon_teruskan").val(data[0].id_kontrabon);
        $("#invoiceperkontrabon").html(html);
        $("#modal-teruskan").modal('show');
      }
    });
  });

  $("#example1 tbody").on('change', "input[type='checkbox']", function(){
    if ($(this).is(':checked')) {
      $(this).attr("checked", true);
      if ($("input[class='check']:checked").length > 0) {
        $(".btn-teruskan").removeAttr('disabled');
      }
    }else{
      $(this).attr("checked", false);
      if ($("input[class='check']:checked").length < 1) {
        $(".btn-teruskan").attr('disabled','disabled');
      }
    }
  });

  $(".btn-teruskan").click(function(){
    $("#id_kontrabon_teruskanany").val("");
    var idcb = $("#example1 input:checkbox:checked").map(function(){
      return $(this).val();
    }).get();
    $("#id_kontrabon_teruskanany").val(idcb);
    $("#modal-teruskanany").modal('show');
  });

  $(".simpan_teruskanany").click(function () {
    $("#form-teruskanany").submit();
  })

  $("#example1 tbody").on('click', ".note", function(){
    var id = $(this).data('id');
    $("#id_note").val(id);
    $("#modal-note").modal('show');
  });

  $("#example1 tbody").on('click', ".detailnote", function(){
    // $("#detail-note").html(" ");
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
  
  $("#pilih_invoice").change(function(){
    var select = $("#pilih_invoice option:selected").val();
    if (select == 'sebagian') {
      $("#invoiceperkontrabon").css('display','block');
    }else{
      $("#invoiceperkontrabon").css('display','none');
    }
  });

  $(".simpan_teruskan").click(function(){
    var select = $("#pilih_invoice option:selected").val();
    if (select == 'sebagian') {
      var inputarray = [];
      if ($("input[name='no_invoice[]']").is(':checked')) {
        inputarray.push(1);
      };
      if (inputarray.length > 0) {
        $("#form-teruskan").submit();
      }else{
        Swal.fire({
          title: 'Peringatan',
          text: "Harap pilih salah satu no invoice ",
          icon: 'warning',
        });
      }
    }else{
      $("#form-teruskan").submit();
    }
  });

  $("#example1 tbody").on('click', ".terima", function(){
    Swal.fire({
      title: 'Warning',
      text: "Yakin akan menerima Kontrabon ini beserta invoice nya",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'OK'
    }).then((result) => {
      if (result.isConfirmed) {
        var id = $(this).data('id');
        var url = $("#urlterima").html();
        $.ajax({
          url :url,
          type :"post",
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          data:{id:id},
          dataType : 'json',
          beforeSend:function(){
            $('.terima'+id).css('display','none');
            $('#loadingterima').css('display','block');
          },
          success:function(data){
            if (data == '1') {
              location.reload();
            }else{
              $('#loadingterima').css('display','none');
              $('.terima'+id).css('display','block');
            }
          }
        });
      }
    });
  });

  $("#example1 tbody").on('click', ".tolak", function(){
    Swal.fire({
      title: 'Tolak Kontrabon',
      text: "Yakin akan menolak Kontrabon ini beserta invoice nya",
      icon: 'error',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'OK'
    }).then((result) => {
      if (result.isConfirmed) {
        $("#id_tolak").val("");
        $("#alasan").val("");
        var id = $(this).data('id');
        $("#id_tolak").val(id);
        $("#modal-tolak").modal('show');
      }
    });
  });

  $(".simpan-note").click(function(){
    Swal.fire({
      title: 'Note akan di berikan',
      text: "Yakin akan memberikan note untuk kontrabon ini ? ",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'OK'
    }).then((result) => {
      if (result.isConfirmed) {
        $("#form-note").submit();
      }
    });
  });

  $("#example1 tbody").on('click', ".selesai", function(){
    Swal.fire({
      title: 'Yakin akan merubah status kontrabon ini menjadi selesai ?',
      html: '<label>Note Email (optional)</label><br><textarea class="swal2-input" id="input-field" placeholder="Note (Email)"></textarea>',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'OK',
      preConfirm: () => {
        const inputValue = $('#input-field').val();
        return inputValue;
      }
    }).then((result) => {
      if (result.isConfirmed) {
        var id = $(this).data('id');
        var btn = $(this);
        var btnawal = btn.html();
        var url = $("#urlselesai").html();
        $.ajax({
          url :url+'/'+id,
          type :"PUT",
          data :{emailnote: result.value},
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          dataType : 'json',
          beforeSend:function(){
            btn.attr('required',true);
            btn.html('<span class="fa fa-spinner fa-spin"></span>Mohon Tunggu');
          },
          success:function(data){
            if (data == '1') {
              var urlsend = $('#urlsendemail').html();
              $.ajax({
                url :urlsend+'/'+id,
                type :"get",
                headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend:function(){
                  $(".data").css('display','none');
                  $(".loading").css('display','block');
                },
                success:function(){
                  window.location.href = $('#urlredirect').html()+'/'+id;
                }
              });
            }else{
              Swal.fire({
                title: 'Peringatan',
                text: "Kontrabon Gagal Di Selesaikan",
                icon: 'danger'})
            }
          },
          complete:function(){
            btn.removeAttr('required');
            btn.html(btnawal);
          }
        });
      }
    })
  })

  $("#name_suplier").keyup(function () {
    var url = $("#urlsuggestion").html();
    var suplier = $(this).val();
    var jenis = $("#jenis option:selected").val();
    $.ajax({
        url: url,
        type: 'POST',
        data:{supplier:suplier, jenis:jenis},
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        dataType:'json',
        beforeSend:function(){
        },
        success:function(data){
          if (data.html != "") {
            $("#suggesstion-box").show();
            $("#suggesstion-box").html(data.html);
          }else{
            $("#suggesstion-box").hide();
          }
        },
        error:function(xhr, status, error){
        },
        complete:function(){
        }
    });
  });

  $("body").on("click",".pilihsuplier", function (){
    var val = $(this).data('value');
    $("#name_suplier").val(val);
    $("#suggesstion-box").hide();
  });

  $("#jenis").change(function(){
    var jenis = $("#jenis option:selected").val();
    if (jenis === 'RM') {
      resetformjenis();
      $(".invoice").css('display','block');
      $(".pajak").css('display','block');
      $(".surat_jalan").css('display','block');
      $(".surat_jalan_hijau").css('display','block');
    }else if(jenis === 'supplier'){
      resetformjenis();
      $(".invoice").css('display','block');
      $(".pajak").css('display','block');
      $(".copy_po").css('display','block');
      $(".surat_jalan_asli").css('display','block');
      $(".btb").css('display','block');
    }else if(jenis === 'po'){
      resetformjenis();
      $(".invoice").css('display','block');
      $(".pajak").css('display','block');
      $(".copy_po_manual").css('display','block');
      $(".tanda_terima").css('display','block');
    }else{
      resetformjenis();
    }
  });
  $(".simpan").click(function(){
    $("#form-add").submit();
            // var jenis = $("#jenis option:selected").val();
            // var array = [];
            // if (jenis === 'RM') {
            //     if ($(".isinvoice").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if ($(".ispajak").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if ($(".issurat_jalan").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if ($(".issurat_jalan_hijau").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if (array.length < 4) {
            //         Swal.fire({
            //           title: 'Peringatan',
            //           text: "Kontrabon tidak dapat disimpan, mohon cek semua kelengkapan dokumen",
            //           icon: 'warning',
            //         });
            //     }else{
            //         $("#form-add").submit();
            //     }
            // }else if(jenis === 'supplier'){
            //     if ($(".isinvoice").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if ($(".ispajak").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if ($(".iscopy_po").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if ($(".issurat_jalan_asli").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if ($(".isbtb").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if (array.length < 5) {
            //         Swal.fire({
            //           title: 'Peringatan',
            //           text: "Kontrabon tidak dapat disimpan, mohon cek semua kelengkapan dokumen",
            //           icon: 'warning',
            //         });
            //     }else{
            //         $("#form-add").submit();
            //     }
            // }else if(jenis === 'po'){
            //     if ($(".isinvoice").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if ($(".ispajak").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if ($(".iscopy_po_manual").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if ($(".istanda_terima").is(':checked') == true) {
            //         array.push(1);
            //     }
            //     if (array.length < 4) {
            //         Swal.fire({
            //           title: 'Peringatan',
            //           text: "Kontrabon tidak dapat disimpan, mohon cek semua kelengkapan dokumen",
            //           icon: 'warning',
            //         });
            //     }else{
            //         $("#form-add").submit();
            //     }
            // }else{
            //     Swal.fire({
            //       title: 'Peringatan',
            //       text: "Mohon Pilih Jenis Kontrabon",
            //       icon: 'warning',
            //     });
            // }
          });

  $(".simpantolak").click(function () {
    $(this).attr('disabled');
    $('#form-tolak').submit();
  })

  $('input[name="jumlah_tagihan"]').autoNumeric('init', {
    aSep: ',', 
    aDec: '.',
    aForm: true,
    vMax: '999999999999',
    vMin: '-999999999'
  });

  $("#example1 tbody").on('click', ".set_tanggal", function(){
    Swal.fire({
      title: 'Tanggal Bayar',
      text: "Yakin akan menentukan tanggal bayar ? ",
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'OK'
    }).then((result) => {
      if (result.isConfirmed) {
        var id = $(this).data('id');
        var url = $("#urlgetcb").html();
        $.ajax({
          url :url+'/'+id,
          type :"get",
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          dataType : 'json',
          beforeSend:function(){
            $("#form-tanggal")[0].reset();
            $("#infodata").html('');

          },
          success:function(data){
            $("#id_kontrabon").val(data.id);
            $("#ket_bayar").val(data.ket_tanggal_bayar);
            $("#modal-tanggal").modal('toggle');
          } 
        });
      }
    });
  });

  $("#example1 tbody").on('click', ".additional", function () {
    $("#id_kontrabonadditional").val($(this).data('id'));
    $.ajax({
      url: $("#urladditionalshow").html(),
      type: 'POST',
      data:{id_kontrabon:$(this).data('id')},
      headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
      dataType:'json',
      beforeSend:function(){
        $("#table-body").html("");
        $("#table-total").html('0');
      },
      success:function(data){
        if (data.response == true) {
          var html = '';
          total = 0;
          var regex = '';
          if (data.data != '') {
            $.each(data.data, function (index, value) {
              if (value.param_regex == null) {
                regex = '';
                total += value.nominal_addition;
              }else{
                regex = '-';
                total -= value.nominal_addition;
              }
              html +='<tr>';
              html +='<td>'+value.keterangan+'</td>';
              html +='<td>'+regex+new Intl.NumberFormat('en-US').format(value.nominal_addition)+'</td>';
              html +='</tr>';
            });
          }else{
            html +='<tr>';
            html +='<td colspan="2" style="text-align: center">Tidak ada data</td>';
            html +='</tr>';
          }
          $("#table-body").html(html);
          $("#table-total").html(new Intl.NumberFormat('en-US').format(total));
        }else{
          toastr.warning(data.msg);
        }
      },
      error:function(xhr, status, error){
        toastr.danger("Error Mohon reload ulang page")
      },
      complete:function(){
        $(".tambah").fadeIn().css('display','block');
        $(".sembunyikan").fadeIn().css('display','none');
        $("#input-additional").fadeIn().css('display','none');
      }
    });

    $("#modal-additional").modal("show");
  });

  function resetformjenis(){
    $(".invoice").css('display','none');
    $(".pajak").css('display','none');
    $(".surat_jalan").css('display','none');
    $(".surat_jalan_hijau").css('display','none');
    $(".copy_po").css('display','none');
    $(".surat_jalan_asli").css('display','none');
    $(".btb").css('display','none');
    $(".copy_po_manual").css('display','none');
    $(".tanda_terima").css('display','none');
    $(".isinvoice").prop('checked',false);
    $(".ispajak").prop('checked',false);
    $(".issurat_jalan").prop('checked',false);
    $(".issurat_jalan_hijau").prop('checked',false);
    $(".iscopy_po").prop('checked',false);
    $(".issurat_jalan_asli").prop('checked',false);
    $(".isbtb").prop('checked',false);
    $(".iscopy_po_manual").prop('checked',false);
    $(".istanda_terima").prop('checked',false);
  }

  function formatCurrency(angka, prefix){
    var number_string = angka.replace(/[^,\d]/g, '').toString(),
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

  $('#nominal').autoNumeric('init', {
    aSep: ',', 
    aDec: '.',
    aForm: true,
    vMax: '9999999999999',
    vMin: '-9999999999999'
  });

  $('#nominal2').autoNumeric('init', {
    aSep: ',', 
    aDec: '.',
    aForm: true,
    vMax: '9999999999999',
    vMin: '-9999999999999'
  });

  $('#nominal3').autoNumeric('init', {
    aSep: ',', 
    aDec: '.',
    aForm: true,
    vMax: '9999999999999',
    vMin: '-9999999999999'
  });

  $('.input').autoNumeric('init', {
    aSep: ',', 
    aDec: '.',
    aForm: true,
    vMax: '9999999999999',
    vMin: '-9999999999999'
  });


  $('.set_tanggal_simpan').click(function(){
    var empty = [];
    $('#form-tanggal input[type="text"]').each(function() {
       if ($(this).val() == "") {
          empty.push(1);
          return empty;
       }
    });
    if( empty.length > 5 ) {
      Swal.fire({
        title: 'Warning',
        text: "Mohon isi keterangan tanggal dan nominal",
        icon: 'warning',
      })
    }else{
      if ($("#tanggal").val() != "" && $("#nominal").val() == "" || $("#tanggal").val() == "" && $("#nominal").val() != "") {
        Swal.fire({
        title: 'Warning',
        text: "Mohon isi cek kembali inputan anda",
        icon: 'warning',
      })
        return false
      }
      if ($("#tanggal2").val() != "" && $("#nominal2").val() == "" || $("#tanggal2").val() == "" && $("#nominal2").val() != "") {
        Swal.fire({
        title: 'Warning',
        text: "Mohon isi cek kembali inputan anda",
        icon: 'warning',
      })
        return false
      }
      if ($("#tanggal3").val() != "" && $("#nominal3").val() == "" || $("#tanggal3").val() == "" && $("#nominal3").val() != "") {
        Swal.fire({
        title: 'Warning',
        text: "Mohon isi cek kembali inputan anda",
        icon: 'warning',
      })
        return false
      }
      $("#form-tanggal").submit();
    }
  })

  $("#example1 tbody").on('click', ".download", function(){
    var id = $(this).data('id');
    var url = $("#urlinvoicedownload").html();
    $.ajax({
      url :url,
      type :"post",
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data:{id:id},
      dataType : 'json',
      beforeSend:function(){
        $('#form-download')[0].reset();
      },
      success:function(data){
        var html = '';
        $.each(data, function(index, value){
          html += '<div class="form-group row">'
          html += '<div class="col-6">'
          html += '<div class="form-check">'
          html += '<input type="checkbox" name="no_invoice[]" class="form-check-input" value="'+value.id+'">'
          html +='<label class="form-check-label">'+value.no_invoice+'</label>'
          html +='</div>'
          html +='</div>'
          html +='</div>'
        });
        $("#id_kontrabon_download").val(data[0].id_kontrabon);
        $("#invoiceperkontrabondownload").html(html);
        $("#modal-download").modal('show');
      }
    });
  });

  $("body").on('click', '.btn-cekall', function () {
    $('#form-download input:checkbox').prop('checked',true);
  });

  $("body").on('click', '.btn-uncek', function () {
    $('#form-download input:checkbox').prop('checked',false);
  });

  $(".simpan_download").click(function(){
    var invempty = [];
    $('#form-download input:checkbox:checked').each(function() {
       if ($(this).val() != "") {
          invempty.push(1);
          return invempty;
       }
    });
    if (invempty.length < 1) {
      Swal.fire({
        title: 'Invoice tidak ditemukan',
        text: "Mohon Pilih Invoice untuk di download",
        icon: 'warning',
      })
    }else{
      $("#form-download").submit();
    }
  });

  $("#example1 tbody").on('click', ".split", function(){
    var id = $(this).data('id');
    var url = $("#urlinvoicedownload").html();
    $.ajax({
        url :url,
        type :"post",
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data:{id:id},
        dataType : 'json',
        beforeSend:function(){
          $('#form-split')[0].reset();
        },
        success:function(data){
            var html = '';
            $.each(data, function(index, value){
                html += '<div class="form-group row">'
                html += '<div class="col-6">'
                html += '<div class="form-check">'
                html += '<input type="checkbox" name="no_invoice[]" class="form-check-input" value="'+value.id+'">'
                html +='<label class="form-check-label">'+value.no_invoice+'</label>&nbsp;'
                html +='<span class="fa fa-times" style="color:red"></span>'
                html +='</div>'
                html +='</div>'
                html +='</div>'
            });
            $("#id_kontrabon_split").val(data[0].id_kontrabon);
            $("#invoiceperkontrabonsplit").html(html);
            $("#modal-split").modal('show');
        }
    });
  });

  $(".split_invoice").click(function () {
      Swal.fire({
        title: 'Peringatan',
        text: "Yakin akan melakukan split untuk Kontrabon ini",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'OK'
      }).then((result) => {
        if (result.isConfirmed) {
          // var id = $(this).data('id');
          // $("#id").val(id);
          $("#form-split").submit();
          // $("#modal-default").modal('show');
        }
      });
  });

  $("#example1 tbody").on('click', ".inputsmis", function(){
    $("#id_kontrabonsmis").val("");
    $("#idsmis").val("");
    var id = $(this).data('id');
    var smis = $(this).data('smis');
    $("#id_kontrabonsmis").val(id);
    $("#idsmis").val(smis);
    $("#modal-idsmis").modal('show');
  });

  $("#example1 tbody").on('click', ".set_tanggal_lunas", function(){
    $("#id_kontrabonlunas").val("");
    $("#tanggal_lunas").val("");
    var id = $(this).data('id');
    var tanggal_lunas = $(this).data('tanggal_lunas');
    $("#id_kontrabonlunas").val(id);
    $("#tanggal_lunas").val(tanggal_lunas);
    $("#modal-tanggal_lunas").modal('show');
  });

  $('html').on('click','.tambah', function(){
    $(this).fadeOut().css('display','none');
    $(".sembunyikan").fadeIn().css('display','block');
    $("#input-additional").fadeIn().css('display','block');
  });

  $('html').on('click','.sembunyikan', function(){
    $(this).fadeOut().css('display','none');
    $(".tambah").fadeIn().css('display','block');
    $("#input-additional").fadeIn().css('display','none');
  });
  
  $('html').on('click','.simpan-additional', function(){
    var keterangan = $("#additionalkontrabon").val();
        nominal = $("#nominal_additional").val();
        id = $("#id_kontrabonadditional").val();
        totalkontrabon = $(".totalkontrabon"+id).val();
    $.ajax({
      url: $("#urladditional").html(),
      type: 'POST',
      data:$("#form-additional").serialize(),
      headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
      dataType:'json',
      beforeSend:function(){
      },
      success:function(data){
        if (data.data == true) {
          var html = '';
          regex = '';
          total = 0;
          $.each(data.source, function (index, value) {
            if (value.param_regex == null) {
              regex = '';
              total += value.nominal_addition;
            }else{
              regex = '-';
              total -= value.nominal_addition;
            }
            html +='<tr>';
            html +='<td>'+value.keterangan+'</td>';
            html +='<td>'+regex+new Intl.NumberFormat('en-US').format(value.nominal_addition)+'</td>';
            html +='<tr>';
          });
          $("#table-body").html(html);
          $("#table-total").html(new Intl.NumberFormat('en-US').format(total));
          $(".totaltambah"+id).html(new Intl.NumberFormat('en-US').format(total));
          console.log(totalkontrabon);
          var totalall = parseInt(totalkontrabon) + parseInt(total);
          $(".grandtotal"+id).html(new Intl.NumberFormat('en-US').format(totalall));
        } else {
          toastr.warning(data.msg);
        }
      },
      error:function(xhr, status, error){
        toastr.error('Mohon reload ulang');
      },
      complete:function(){
      }
    });
  });

  $("#example1 tbody").on('click', ".selfstatus", function(){
    Swal.fire({
      title: 'Peringatan',
      text: "Yakin akan merubah status ini langsung sudah acc direktur",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'OK, Ubah'
    }).then((result) => {
      if (result.isConfirmed) {
        var id = $(this).data('id');
        $("#id_selfstatus").val(id);
        $("#form-selfstatus").submit();
      }
    });
  })
});