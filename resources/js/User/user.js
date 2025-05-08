$(document).ready(function() {
    $('#example1').DataTable({
        processing: true,
        serverSide: true,
        stateSave: true,
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        searchDelay: 500,
        ajax: $('#example1').data('url'),
        columns: [
            {data: 'nik', name: 'nik', orderable: true, searchable: true, className: 'text-nowrap'},
            {data: 'name', name: 'name', orderable: true, searchable: true, className: 'text-nowrap'},
            {data: 'divisi', name: 'divisi', orderable: true, searchable: true, className: 'text-nowrap'},
            {data: 'email', name: 'email', orderable: true, searchable: true, className: 'text-nowrap'},
            {data: 'flag_pimpinan', name: 'flag_pimpinan', orderable: true, searchable: true, className: 'text-nowrap'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
    })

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
        var btn = $(this);
        var btnawal = btn.html();
        var message = '';
        $.ajax({
            url: btn.data('edit'),
            type: 'get',
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            dataType:'json',
            beforeSend:function(){
                btn.html('<span class="fa fa-spin fa-spinner"></span> Tunggu...');
            },
            success:function(data){
                $("#form-edit").attr('action', btn.data('update'));
                $("#nik").val(data.nik);
                $("#name").val(data.name);
                $("#divisi").val(data.id_divisi).change();
                $("#role").val(data.role).change();
                $("#email").val(data.email);
                $("#flag_pimpinan").val((data.flag_pimpinan == 1) ? 'checked' : '');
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
                $('#modal-edit').modal('show');
            }
        });
    });

    $('body').on('submit', '#form-edit', function (e) {
        e.preventDefault();
        if ($('#form-edit').valid()) {
            var form = $('#form-edit').serialize();
            var url = $('#form-edit').attr('action');
            var method = $('#form-edit').attr('method');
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
            nik: {
                required: true,
                number:true,
            },
            name: {
                required: true,
            },
            id_divisi: {
                required: true,
            },
            role: {
                required: true,
            },
            email: {
                required: true,
                email:true,
            },
            password: {
                required: function(element) {
                    if ($('#modal-input').hasclass('show')) {
                        return true;
                    }
                }
            }
        },
        messages: {
            nik: {
                required: "Nama Divisi tidak boleh kosong",
                number: "tidak boleh mengandung karakter huruf",
            },
            name: {
                required: "Nama tidak boleh kosong",
            },
            id_divisi: {
                required: "Pilih salah satu divisi",
            },
            role: {
                required: "Pilih salah satu Role",
            },
            email: {
                required: "email tidak boleh kosong",
                email:"format email tidak valid",
            },
            password: {
                required: "password tidak boleh kosong",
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