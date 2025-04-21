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
/******/ 	return __webpack_require__(__webpack_require__.s = 8);
/******/ })
/************************************************************************/
/******/ ({

/***/ "./resources/js/delivery/delivery.js":
/*!*******************************************!*\
  !*** ./resources/js/delivery/delivery.js ***!
  \*******************************************/
/*! no static exports found */
/***/ (function(module, exports) {

$(document).ready(function () {
  // Unit DataTable
  $('#example1').DataTable({
    processing: true,
    serverSide: true,
    stateSave: true,
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    ajax: $('#example1').data('url'),
    columns: [{
      data: 'distributor_id',
      name: 'distributor_id',
      className: 'text-nowrap'
    }, {
      data: 'distributor',
      name: 'distributor',
      className: 'text-nowrap'
    }, {
      data: 'area',
      name: 'area',
      className: 'text-nowrap'
    }, {
      data: 'price',
      name: 'price',
      className: 'text-nowrap'
    }, {
      data: 'unit_id',
      name: 'unit_id',
      className: 'text-nowrap'
    }, {
      data: 'ekspedisi',
      name: 'ekspedisi',
      className: 'text-nowrap'
    }, {
      data: 'pic',
      name: 'pic',
      className: 'text-nowrap'
    }, {
      data: 'telp',
      name: 'telp',
      className: 'text-nowrap'
    }, {
      data: 'action',
      name: 'action',
      className: 'text-nowrap'
    }],
    orderCellsTop: true,
    searchable: true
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
  });
  $('#modal-input').on('show.bs.modal', function (e) {
    $('input[name="distributor_id"]').val('').change();
    $('input[name="ekspedition_id"]').val('').change();
    $('input[name="unit_id"]').val('').change();
    $('#form-input')[0].reset();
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
        $('#form-edit').attr('action', btn.data('url'));
        $("#distributor_id").val(data.distributor_id).change();
        $("#price").val(data.price).trigger('change');
        $("#unit_id").val(data.unit_id).change();
        $("#ekspedition_id").val(data.ekspedition_id).change();
        $("#rate").val(data.rate);
        $("#note").val(data.note);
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
      title: 'Hapus Unit',
      text: "Unit yang dipilih akan dihapus, Anda yakin?",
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
      distributor_id: {
        required: true
      },
      unit_id: {
        required: true
      },
      ekspedition_id: {
        required: true
      },
      price: {
        required: true
      }
    },
    messages: {
      distributor_id: {
        required: 'Distributor tidak boleh kosong'
      },
      unit_id: {
        required: 'Unit tidak boleh kosong'
      },
      ekspedition_id: {
        required: 'Ekspedisi tidak boleh kosong'
      },
      price: {
        required: 'Harga tidak boleh kosong'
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

/***/ 8:
/*!*************************************************!*\
  !*** multi ./resources/js/delivery/delivery.js ***!
  \*************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

module.exports = __webpack_require__(/*! C:\xampp\htdocs\contrabon\resources\js\delivery\delivery.js */"./resources/js/delivery/delivery.js");


/***/ })

/******/ });