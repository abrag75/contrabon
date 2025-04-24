$(document).ready(function(){
    $('#example1').DataTable({
      processing: true,
      serverSide: true,
      stateSave: true,
      ajax: {
        url: $('#example1').data('url'),
        type: 'GET',
        dataType: 'json',
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        data: function (d) {
          d.invoice_id = $("#invoice_id").val();
        },
        dataSrc: function (json) {
          $('#totalInvoice').html(parseFloat(json.totalInvoice));
          $('#totalWight').html(parseFloat(json.totalWeight));
          $('#totalBill').html(parseFloat(json.totalBill));
          $('#totalRatio').html(parseFloat(json.totalRatio));
          return json.data;
        }
      },
      columns: [
        {data: 'customer', name: 'customer', orderable: true, searchable: true},
        {data: 'no_sj', name: 'no_sj', orderable: true, searchable: true},
        {data: 'rate', name: 'rate', orderable: true, searchable: true},
        {data: 'total_invoice', name: 'total_invoice', orderable: true, searchable: true},
        {data: 'weight', name: 'weight', orderable: true, searchable: true},
        {data: 'bill_total', name: 'bill_total', orderable: true, searchable: true},
        {data: 'cost_ratio', name: 'cost_ratio', orderable: true, searchable: true},
        {data: 'action', name: 'action', orderable: true, searchable: true},
      ],
    });

    formValidate($('#form-input'));
    formValidate($('#form-edit'));

    $("body").on('click', '.btn-add', function () {
        $("#form-input")[0].reset();        
    });

    $('.numberinput').autoNumeric('init', {
      aSep: ',', 
      aDec: '.',
      aForm: true,
      vMax: '999999999999',
      vMin: '0',
      debug: true
    });

    $('body').on('submit', '#form-input', function (e) {
      e.preventDefault();
      if ($('#form-input').valid()) {
          var form = $('#form-input').serialize();
          var url = $('#form-input').attr('action');
          var method = $('#form-input').attr('method');
          var table = $('#example1');
          var modal = $('#modal-input');
          var btn = $('#btn-save');
          save(btn, url, method, form, table, modal);
      }
  });

  $('#example1 tbody').on('click', '.btn-edit', function () {
      let btn  = $(this);
      let btnBegin = btn.html();
      let isError = false;
      let message = '';
      $.ajax({
          url: $(this).data('edit'),
          type: 'get',
          headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
          dataType:'json',
          beforeSend:function(){
              btn.html('<span class="fa fa-spin fa-spinner"></span> Tunggu...');
              btn.attr('disabled', true);
          },
          success:function(data){
              $('#form-edit').attr('action', btn.data('update'));
              $("#no_sj").val(data.no_sj);
              $("#weight").val(data.weight);
          },
          error:function(xhr, status, error){
              isError = true;
              if(status == 500){
                  message = 'Internal Server Error';
              }
          },
          complete:function(){
              btn.html(btnBegin);
              btn.attr('disabled', false);
              if (isError) {
                  toastr.error(message);
              }else{
                  $('#modal-edit').modal('show');
              }
          }
      });
  });

  $('body').on('submit', '#form-edit', function (e) {
      e.preventDefault();
      if ($('#form-edit').valid()) {
          var form = $('#form-edit').serialize();
          var url = $('#form-edit').attr('action');
          var method = 'PUT';
          var table = $('#example1');
          var modal = $('#modal-edit');
          var btn = $('#btn-update');
          save(btn, url, method, form, table, modal);
      }
  });

  $('#example1 tbody').on('click', '.btn-delete', function () {
      Swal.fire({
          title: 'Hapus ??',
          text: "Data yang dipilih akan dihapus, Anda yakin?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Hapus',
      }).then((result) => {
        if (result.isConfirmed) {
          var url = $(this).data('delete');
          var table = $('#example1');
          var btn = $('#btn-delete');
          var modal = $('#modal-edit');
          save(btn, url, 'DELETE', '', table, modal);
        }
      });
  });
});

function formValidate(form) {
  form.validate({
      rules: {
          delivery_id: {
              required: function (element) {
                  return $('#modal-input').modal('show');
              },
          },
          no_sj: {
              required: true,
          },
          weight: {
              required: true,
          },
      },
      messages: {
          delivery_id: {
              required: 'Tidak boleh kosong',
          },
          no_sj: {
            required: 'Tidak boleh kosong',
          },
          weight: {
            required: 'Tidak boleh kosong',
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
}

function save(btn, url, method, form, table, modal) {
  var btnawal = btn.html();
  var response = false;
  var message = '';
  var response = false;
  $.ajax({
      url: url,
      type: method,
      data: form,
      headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
      dataType:'json',
      beforeSend:function(){
          btn.html('<span class="fa fa-spin fa-spinner"></span> Tunggu...');
      },
      success:function(data){
          response = true;
          message = data.message;
      },
      error:function(xhr, status, error){
          if (xhr.status === 422) {
              var errormessage = '';
              var errors = xhr.responseJSON.message;
              $.each(errors, function (key, value) {
                  errormessage += value.join('<br>') + '<br>';
              });
              message = errormessage;
          }else{
              message = error;
          }
      },
      complete:function(){
          btn.html(btnawal);
          if (response) {
              table.DataTable().draw();
              modal.modal('hide');
              toastr.success(message);
          }else{
              toastr.error(message);
          }
      }
  });
}