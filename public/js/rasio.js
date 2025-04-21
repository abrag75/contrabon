/******/ (function(modules) { // webpackBootstrap
/******/ 	// The module cache
/******/ 	var installedModules = {};
/******/
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/
/******/ 		// Check if module is in cache
/******/ 		if(installedModules[moduleId]) {
/******/ 			return installedModules[moduleId].exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = installedModules[moduleId] = {
/******/ 			i: moduleId,
/******/ 			l: false,
/******/ 			exports: {}
/******/ 		};
/******/
/******/ 		// Execute the module function
/******/ 		modules[moduleId].call(module.exports, module, module.exports, __webpack_require__);
/******/
/******/ 		// Flag the module as loaded
/******/ 		module.l = true;
/******/
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/
/******/
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = modules;
/******/
/******/ 	// expose the module cache
/******/ 	__webpack_require__.c = installedModules;
/******/
/******/ 	// define getter function for harmony exports
/******/ 	__webpack_require__.d = function(exports, name, getter) {
/******/ 		if(!__webpack_require__.o(exports, name)) {
/******/ 			Object.defineProperty(exports, name, { enumerable: true, get: getter });
/******/ 		}
/******/ 	};
/******/
/******/ 	// define __esModule on exports
/******/ 	__webpack_require__.r = function(exports) {
/******/ 		if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 			Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 		}
/******/ 		Object.defineProperty(exports, '__esModule', { value: true });
/******/ 	};
/******/
/******/ 	// create a fake namespace object
/******/ 	// mode & 1: value is a module id, require it
/******/ 	// mode & 2: merge all properties of value into the ns
/******/ 	// mode & 4: return value when already ns object
/******/ 	// mode & 8|1: behave like require
/******/ 	__webpack_require__.t = function(value, mode) {
/******/ 		if(mode & 1) value = __webpack_require__(value);
/******/ 		if(mode & 8) return value;
/******/ 		if((mode & 4) && typeof value === 'object' && value && value.__esModule) return value;
/******/ 		var ns = Object.create(null);
/******/ 		__webpack_require__.r(ns);
/******/ 		Object.defineProperty(ns, 'default', { enumerable: true, value: value });
/******/ 		if(mode & 2 && typeof value != 'string') for(var key in value) __webpack_require__.d(ns, key, function(key) { return value[key]; }.bind(null, key));
/******/ 		return ns;
/******/ 	};
/******/
/******/ 	// getDefaultExport function for compatibility with non-harmony modules
/******/ 	__webpack_require__.n = function(module) {
/******/ 		var getter = module && module.__esModule ?
/******/ 			function getDefault() { return module['default']; } :
/******/ 			function getModuleExports() { return module; };
/******/ 		__webpack_require__.d(getter, 'a', getter);
/******/ 		return getter;
/******/ 	};
/******/
/******/ 	// Object.prototype.hasOwnProperty.call
/******/ 	__webpack_require__.o = function(object, property) { return Object.prototype.hasOwnProperty.call(object, property); };
/******/
/******/ 	// __webpack_public_path__
/******/ 	__webpack_require__.p = "/";
/******/
/******/
/******/ 	// Load entry module and return exports
/******/ 	return __webpack_require__(__webpack_require__.s = 9);
/******/ })
/************************************************************************/
/******/ ({

/***/ "./resources/js/rasio/rasio.js":
/*!*************************************!*\
  !*** ./resources/js/rasio/rasio.js ***!
  \*************************************/
/*! no static exports found */
/***/ (function(module, exports) {

$(document).ready(function () {
  $('#example1').DataTable({
    processing: true,
    serverSide: true,
    stateSave: true,
    ajax: {
      url: $('#example1').data('url'),
      type: 'GET',
      dataType: 'json',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data: function data(d) {
        d.invoice_id = $("#invoice_id").val();
      },
      dataSrc: function dataSrc(json) {
        $('#totalInvoice').html(parseFloat(json.totalInvoice));
        $('#totalWight').html(parseFloat(json.totalWeight));
        $('#totalBill').html(parseFloat(json.totalBill));
        $('#totalRatio').html(parseFloat(json.totalRatio));
        return json.data;
      }
    },
    columns: [{
      data: 'customer',
      name: 'customer',
      orderable: true,
      searchable: true
    }, {
      data: 'no_sj',
      name: 'no_sj',
      orderable: true,
      searchable: true
    }, {
      data: 'rate',
      name: 'rate',
      orderable: true,
      searchable: true
    }, {
      data: 'total_invoice',
      name: 'total_invoice',
      orderable: true,
      searchable: true
    }, {
      data: 'weight',
      name: 'weight',
      orderable: true,
      searchable: true
    }, {
      data: 'bill_total',
      name: 'bill_total',
      orderable: true,
      searchable: true
    }, {
      data: 'cost_ratio',
      name: 'cost_ratio',
      orderable: true,
      searchable: true
    }, {
      data: 'action',
      name: 'action',
      orderable: true,
      searchable: true
    }]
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
    var btn = $(this);
    var btnBegin = btn.html();
    var isError = false;
    var message = '';
    $.ajax({
      url: $(this).data('edit'),
      type: 'get',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      dataType: 'json',
      beforeSend: function beforeSend() {
        btn.html('<span class="fa fa-spin fa-spinner"></span> Tunggu...');
        btn.attr('disabled', true);
      },
      success: function success(data) {
        $('#form-edit').attr('action', btn.data('update'));
        $("#no_sj").val(data.no_sj);
        $("#weight").val(data.weight);
      },
      error: function error(xhr, status, _error) {
        isError = true;
        if (status == 500) {
          message = 'Internal Server Error';
        }
      },
      complete: function complete() {
        btn.html(btnBegin);
        btn.attr('disabled', false);
        if (isError) {
          toastr.error(message);
        } else {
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
    var _this = this;
    Swal.fire({
      title: 'Hapus ??',
      text: "Data yang dipilih akan dihapus, Anda yakin?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Hapus'
    }).then(function (result) {
      if (result.isConfirmed) {
        var url = $(_this).data('url');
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
        required: function required(element) {
          return $('#modal-input').modal('show');
        }
      },
      no_sj: {
        required: true
      },
      weight: {
        required: true
      }
    },
    messages: {
      delivery_id: {
        required: 'Tidak boleh kosong'
      },
      no_sj: {
        required: 'Tidak boleh kosong'
      },
      weight: {
        required: 'Tidak boleh kosong'
      }
    },
    errorElement: 'span',
    errorPlacement: function errorPlacement(error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function highlight(element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function unhighlight(element, errorClass, validClass) {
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
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    dataType: 'json',
    beforeSend: function beforeSend() {
      btn.html('<span class="fa fa-spin fa-spinner"></span> Tunggu...');
    },
    success: function success(data) {
      response = true;
      message = data.message;
    },
    error: function error(xhr, status, _error2) {
      if (xhr.status === 422) {
        var errormessage = '';
        var errors = xhr.responseJSON.message;
        $.each(errors, function (key, value) {
          errormessage += value.join('<br>') + '<br>';
        });
        message = errormessage;
      } else {
        message = _error2;
      }
    },
    complete: function complete() {
      btn.html(btnawal);
      if (response) {
        table.DataTable().draw();
        modal.modal('hide');
        toastr.success(message);
      } else {
        toastr.error(message);
      }
    }
  });
}

/***/ }),

/***/ 9:
/*!*******************************************!*\
  !*** multi ./resources/js/rasio/rasio.js ***!
  \*******************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

module.exports = __webpack_require__(/*! C:\xampp\htdocs\contrabon\resources\js\rasio\rasio.js */"./resources/js/rasio/rasio.js");


/***/ })

/******/ });