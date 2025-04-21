$(document).ready(function() {
    // Unit DataTable
    $('#example1').DataTable({
        processing: true,
        serverSide: true,
        stateSave: true,
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        ajax: $('#example1').data('url'),
        columns: [
            {data: 'code', name: 'code', className: 'text-nowrap', orderable: true, searchable:true},
            {data: 'name', name: 'name', className: 'text-nowrap', orderable: true, searchable:true},
            {data: 'top', name: 'top', className: 'text-nowrap', orderable: true, searchable:true},
            {data: 'action', name: 'action', className: 'text-nowrap'},
        ],
        orderCellsTop: true,
        searchable: true,
    });

    formValidate($('#form-edit'));

    $('#example1 tbody').on('click', '.btn-edit', function () {
        let btn = $(this);
        $('#form-edit').attr('action', btn.data('update'));
        console.log("bre tombol ini bisa tau");
        let row = $(this).closest('tr').find('td');
        let name = row.eq(1).html();
        let top = row.eq(2).html();
        $("#name").val(name);
        $("#top").val(top);
        $("#modal-edit").modal('show');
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
});

function formValidate(form) {
    form.validate({
        rules: {
            top: {
                required: true,
                number: true,
            },
        },
        messages: {
            top: {
                required: 'TIdak boleh kosong',
                number: 'Hanya boleh angka',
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