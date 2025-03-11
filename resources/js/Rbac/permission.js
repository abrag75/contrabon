$(document).ready(function() {
    // Permission DataTable
    $('#example1').DataTable({
        processing: true,
        serverSide: true,
        stateSave: true,
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        ajax: $('#example1').data('url'),
        columns: [
            {data: 'name', name: 'name', className: 'text-nowrap'},
            {data: 'action', name: 'action', className: 'text-nowrap'},
        ],
        orderCellsTop: true,
        searchable: true,
    });

    formValidate($('#form-input'));
    formValidate($('#form-edit'));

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
        var row = $(this).closest('tr').find('td').eq(0).text();
        $('#name_edit').val(row);
        $('#form-edit').attr('action', $(this).data('url'));
        $('#modal-edit').modal('show');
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
            title: 'Hapus Permission',
            text: "Permission yang dipilih akan dihapus, Anda yakin?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Hapus',
        }).then((result) => {
          if (result.isConfirmed) {
            var url = $(this).data('url');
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
            name: {
                required: true,
            },
        },
        messages: {
            name: {
                required: "Nama permission tidak boleh kosong"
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
            if (data.response) {
                response = true;
            }
            message = data.message;
        },
        error:function(xhr, status, error){
            if (xhr.status === 422) {
                var errormessage = '';
                var errors = xhr.responseJSON.errors;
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