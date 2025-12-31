$(document).ready(function() {
    // Unit DataTable
    $('#example1').DataTable({
        processing: true,
        serverSide: true,
        stateSave: true,
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        ajax: $('#example1').data('url'),
        columns: [
            {data: 'code', name: 'code', className: 'text-nowrap'},
            {data: 'name', name: 'name', className: 'text-nowrap'},
            {data: 'pic', name: 'pic', className: 'text-nowrap'},
            {data: 'telp', name: 'telp', className: 'text-nowrap'},
            {data: 'note', name: 'note', className: 'text-nowrap'},
            {data: 'action', name: 'action', className: 'text-nowrap'},
        ],
        orderCellsTop: true,
        searchable: true,
    });

    formValidate($('#form-input'));
    formValidate($('#form-edit'));

    $('#modal-input').on('show.bs.modal', function (e) {
        $('#form-input')[0].reset();
    })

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
                $('#form-edit').attr('action', btn.data('url'));
                $("#name").val(data.name);
                $("#pic").val(data.pic);
                $("#telp").val(data.telp);
                $("#note").val(data.note);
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
            title: 'Hapus Unit',
            text: "Unit yang dipilih akan dihapus, Anda yakin?",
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
            // code: {
            //     required: true,
            // },
            name: {
                required: true,
            },
            unit_id: {
                required: true,
            },
            distributor_code: {
                required: true,
            },
        },
        messages: {
            // code: {
            //     required: "Code tidak boleh kosong",
            // },
            name: {
                required: "Code tidak boleh kosong",
            },
            unit_id: {
                required: "Unit tidak boleh kosong",
            },
            distributor_code:{
                required: "Distributor tidak boleh kosong",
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
