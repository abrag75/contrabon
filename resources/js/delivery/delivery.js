$(document).ready(function() {
    // Unit DataTable
    $('#example1').DataTable({
        processing: true,
        serverSide: true,
        stateSave: true,
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        ajax: $('#example1').data('url'),
        columns: [
            {data: 'ekspedisi', name: 'ekspedisi', className: 'text-nowrap'},
            {data: 'distributor_id', name: 'distributor_id', className: 'text-nowrap'},
            {data: 'area', name: 'area', className: 'text-nowrap'},
            {data: 'price', name: 'price', className: 'text-nowrap text-right'},
            {data: 'unit_id', name: 'unit_id', className: 'text-nowrap'},
            {data: 'distributor', name: 'distributor', className: 'text-nowrap'},
            {data: 'pic', name: 'pic', className: 'text-nowrap'},
            {data: 'telp', name: 'telp', className: 'text-nowrap'},
            {data: 'action', name: 'action', className: 'text-nowrap'},
        ],
        orderCellsTop: true,
        searchable: true,
    });

    formValidate($('#form-input'));
    formValidate($('#form-edit'));

    $('.autonumeric').autoNumeric('init', {
        aSep: '.',
        aDec: ',',
        aForm: true,
        vMax: '999999999999',
        vMin: '-999999999'
    });

    $('body').on('click', '.btn-add', function () {
        $("#form-input")[0].reset();
    })

    $('#modal-input').on('show.bs.modal', function (e) {
        $('input[name="distributor_id"]').val('').change();
        $('input[name="ekspedition_id"]').val('').change();
        $('input[name="unit_id"]').val('').change();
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
                $("#distributor_id").val(data.company_id).change();
                $("#ekspedition_id").val(data.distributor_id).change();
                $("#price").val(data.price).trigger('change');
                $("#unit_id").val(data.unit_id).change();
                $("#rate").val(data.rate);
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

    $('body').on('submit', '#form-import', function (e) {
        e.preventDefault();
        var formData = new FormData($('#form-import')[0]);
        var url = $('#form-import').attr('action');
        var method = 'POST';
        var table = $('#example1');
        var modal = $('#modal-import');
        var btn = $('#btn-import');
        saveFile(btn, url, method, formData, table, modal);
    });
});

function formValidate(form) {
    form.validate({
        rules: {
            distributor_id: {
                required: true,
            },
            unit_id: {
                required: true,
            },
            ekspedition_id: {
                required: true,
            },
            price: {
                required: true,
            },
        },
        messages: {
            distributor_id: {
                required: 'Distributor tidak boleh kosong',
            },
            unit_id: {
                required: 'Unit tidak boleh kosong',
            },
            ekspedition_id: {
                required: 'Ekspedisi tidak boleh kosong',
            },
            price: {
                required: 'Harga tidak boleh kosong',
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

function saveFile(btn, url, method, form, table, modal) {
    var btnawal = btn.html();
    var response = false;
    var message = '';
    var response = false;
    $.ajax({
        url: url,
        type: method,
        data: form,
        processData: false,
        contentType: false,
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
