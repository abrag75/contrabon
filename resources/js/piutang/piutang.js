$(document).ready(function() {
    var table = $('#example1').DataTable({
        processing: true,
        serverSide: true,
        stateSave: true,
        ajax: {
            url : $('#example1').data('url'),
            type : 'get',
            data:function(d){
                d.companygroupid = $("#companygroupid").val();
                d.companyid = $("#companyid").val();
                d.area = $("#area").val();
                d.arno = $("#arno").val();
                d.invoiceno = $("#invoiceno").val();
                d.ardate = $("#ardate").val();
                d.duedate = $("#duedate").val();
                d.filterdate = $("#filterdate").val();
                d.isblacklist = $("#isblacklist").val();
            },
            dataSrc: function (json) {
                let selectedcompanygroupid = $('#companygroupid').val();
                let companygroupid = '<option value="">All</option>';
                $.each(json.companygroupid, function (key, value) {
                    companygroupid += `<option value="${value}">${value}</option>`
                });
                $('#companygroupid').html(companygroupid);

                let selectedcompanyid = $('#companyid').val();
                let companyid = '<option value="">All</option>';
                $.each(json.companyid, function (key, value) {
                    companyid += `<option value="${value}">${value}</option>`
                });
                $('#companyid').html(companyid);

                let selectedarea = $('#area').val();
                let area = '<option value="">All</option>';
                $.each(json.area, function (key, value) {
                    area += `<option value="${value}">${value}</option>`
                });
                $('#area').html(area);

                let selectedarno = $('#arno').val();
                let arno = '<option value="">All</option>';
                $.each(json.arno, function (key, value) {
                    arno += `<option value="${value}">${value}</option>`
                });
                $('#arno').html(arno);

                let selectedinvoiceno = $('#invoiceno').val();
                let invoiceno = '<option value="">All</option>';
                $.each(json.invoiceno, function (key, value) {
                    invoiceno += `<option value="${value}">${value}</option>`
                });
                $('#invoiceno').html(invoiceno);

                let selectedardate = $('#ardate').val();
                let ardate = '<option value="">All</option>';
                $.each(json.ardate, function (key, value) {
                    ardate += `<option value="${value}">${value}</option>`
                });
                $('#ardate').html(ardate);

                let selectedduedate = $('#duedate').val();
                let duedate = '<option value="">All</option>';
                $.each(json.duedate, function (key, value) {
                    duedate += `<option value="${value}">${value}</option>`
                });
                $('#duedate').html(duedate);

                let selectedisblacklist = $('#isblacklist').val();
                let isblacklist = '<option value="">All</option>';
                $.each(json.isblacklist, function (key, value) {
                    isblacklist += `<option value="${value}">${value}</option>`
                });
                $('#isblacklist').html(isblacklist);

                restoreFilter('#companygroupid', selectedcompanygroupid);
                restoreFilter('#companyid', selectedcompanyid);
                restoreFilter('#area', selectedarea);
                restoreFilter('#arno', selectedarno);
                restoreFilter('#invoiceno', selectedinvoiceno);
                restoreFilter('#ardate', selectedardate);
                restoreFilter('#duedate', selectedduedate);
                restoreFilter('#isblacklist', selectedisblacklist);

                function restoreFilter(selector, selected) {
                    if (selected && $(`${selector} option[value='${selected}']`).length > 0) {
                        $(selector).val(selected).trigger('change.select2');
                    } else {
                        $(selector).val('').trigger('change.select2');
                    }
                }
                return json.data;
            }
        },
        initComplete: function () {
            $('.select2').select2({
                width: '100%',
                dropdownParent: $('body')
            });
        },
        columns: [
            {data: 'id', name: 'id', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'companyidgroup', name: 'companyidgroup', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'companyid', name: 'companyid', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'company', name: 'company', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'area', name: 'area', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'arno', name: 'arno', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'invoiceno', name: 'invoiceno', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'ardate', name: 'ardate', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'duedate', name: 'duedate', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'aramount', name: 'aramount', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'amount', name: 'amount', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'isemail', name: 'isemail', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'date_lastsend', name: 'date_lastsend', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'isblacklist', name: 'isblacklist', className: 'text-nowrap', orderable: false, searchable: false},
            {data: 'action', name: 'action', className: 'text-nowrap', orderable: false, searchable: false},
        ],
        columnDefs: [{
            targets: 0,
            checkboxes: { selectRow: true, selectAll: true }
        }],
        select: { style: 'multi' }
    });

    $('.datepicker').datepicker({
        autoclose: true,
        format: "dd/mm/yyyy"
    });

    $("body").on('click', '#btn-sync', function() {
        var url = $(this).data('url');
        var type = 'get';
        var formData = null;
        var form = null;
        var button = $(this);
        var modal = $("#modal-sendEmail");
        var table = $('#example1');
        var state = false;
        savedata(url, type, formData, form, button, modal, table, state, true, null,)
    });

    $("body").on('change', '.datepicker', function() {
        $('#example1').DataTable().ajax.reload(null, false);
    })

    $("#example1 thead").on("change", ".select2", function() {
        $('#example1').DataTable().ajax.reload(null, false);
    });

    $('body').on('click', '#btn-send-email', function () {
        var btn = $(this);
        Swal.fire({
            title: 'Kirim Email !!',
            text: "Pastikan Faktur yang akan dikirim sudah Benar !!",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Kirim'
        }).then((result) => {
            if (result.isConfirmed) {
                var url = btn.data('url');
                var type = 'POST';
                var formData = new FormData();
                formData.append('ids', JSON.stringify(table.column(0).checkboxes.selected().toArray()));
                var form = null;
                var button = btn;
                var modal = $("#modal-input");
                var state = false;
                savedata(url, type, formData, form, button, modal, $('#example1'), state, isnotif = true, table2 = null)
            }
        });
    })

    $('body').on('click', '#btn-blacklist', function () {
        var btn = $(this);
        Swal.fire({
            title: 'Data Akan Di Blacklist !!',
            text: "Data yang sudah diblacklist tidak akan bisa dikirim Email !!, Data yang sudah di blacklist akan di unblacklist",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                var url = btn.data('url');
                var type = 'POST';
                var formData = new FormData();
                formData.append('ids', JSON.stringify(table.column(0).checkboxes.selected().toArray()));
                formData.append('_method', 'PUT');
                var form = null;
                var button = btn;
                var modal = $("#modal-input");
                var state = false;
                savedata(url, type, formData, form, button, modal, $('#example1'), state, isnotif = true, table2 = null)
            }
        });
    })

    table.on('select deselect', function(){
        var allRows = table.rows({ search: 'applied' }).count();
        var selectedRows = table.rows({ selected: true }).count();
        $('#select-all').prop('checked', allRows === selectedRows);
        $("#btn-send-email, #btn-blacklist").prop('disabled', selectedRows === 0);
    });

    $("#example1").on('draw.dt', function () {
        $("#btn-send-email, #btn-blacklist").prop('disabled', table.rows({ selected: true }).count() === 0);
    });

    $("body").on('click', '#btn-export', function() {
        let filterDate = $("#filterdate").val();
        let companygroupid = $("#companygroupid").val();
        let companyid = $("#companyid").val();
        let area = $("#area").val();
        let arno = $("#arno").val();
        let invoiceno = $("#invoiceno").val();
        let ardate = $("#ardate").val();
        let duedate = $("#duedate").val();
        let isblacklist = $("#isblacklist").val();
        let html = '<input type="hidden" name="filterdate" value="'+filterDate+'">';
        html += '<input type="hidden" name="companygroupid" value="'+companygroupid+'">';
        html += '<input type="hidden" name="companyid" value="'+companyid+'">';
        html += '<input type="hidden" name="area" value="'+area+'">';
        html += '<input type="hidden" name="arno" value="'+arno+'">';
        html += '<input type="hidden" name="invoiceno" value="'+invoiceno+'">';
        html += '<input type="hidden" name="ardate" value="'+ardate+'">';
        html += '<input type="hidden" name="duedate" value="'+duedate+'">';
        html += '<input type="hidden" name="isblacklist" value="'+isblacklist+'">';
        $("#data-export").html(html);
        $("#form-export").submit();
    });
});

function savedata(url, type, formData, form, button, modal, table, state, isnotif = true, table2 = null) {
    var btn         = button;
    var btnawal     = btn.html();
    var response    = false;
    var message     = '';
    $.ajax({
        url : url,
        type : type,
        data : formData,
        processData : false,
        contentType : false,
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        beforeSend:function(){
            btn.attr('disabled',true);
            btn.html('<span class="fa fa-spin fa-spinner"></span> Tunggu...');
        },
        success : function(data){
            response = true
            message = data.message;
        },
        error : function(xhr, status, error){
            isnotif = true;
            if (xhr.status === 422) {
                var allmessage = xhr.responseJSON.message;
                var messages = [];
                $.each(allmessage, function (index, value) {
                    messages.push(value);
                })
                message = messages;
            }else{
                message = error;
            }
        },
        complete : function () {
            btn.removeAttr('disabled');
            btn.html(btnawal);
            if (response) {
                modal.modal('hide');
                if (type == 'POST') {
                    if (form && form instanceof jQuery) {
                        form.reset();
                    }
                }
                if (isnotif) {
                    toastr.success(message);
                }
                table.DataTable().draw(state);
                if (table2 && $.fn.dataTable.isDataTable(table2)) {
                    table2.DataTable().draw(state);
                }
            }else{
                toastr.error(message);
            }
        }
    });
}
