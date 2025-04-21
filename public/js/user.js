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
/******/ 	return __webpack_require__(__webpack_require__.s = 3);
/******/ })
/************************************************************************/
/******/ ({

/***/ "./resources/js/User/user.js":
/*!***********************************!*\
  !*** ./resources/js/User/user.js ***!
  \***********************************/
/*! no static exports found */
/***/ (function(module, exports) {

$(document).ready(function () {
  $('#example1').DataTable({
    processing: true,
    serverSide: true,
    stateSave: true,
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    searchDelay: 500,
    ajax: $('#example1').data('url'),
    columns: [{
      data: 'nik',
      name: 'nik',
      orderable: true,
      searchable: true,
      className: 'text-nowrap'
    }, {
      data: 'name',
      name: 'name',
      orderable: true,
      searchable: true,
      className: 'text-nowrap'
    }, {
      data: 'divisi',
      name: 'divisi',
      orderable: true,
      searchable: true,
      className: 'text-nowrap'
    }, {
      data: 'email',
      name: 'email',
      orderable: true,
      searchable: true,
      className: 'text-nowrap'
    }, {
      data: 'flag_pimpinan',
      name: 'flag_pimpinan',
      orderable: true,
      searchable: true,
      className: 'text-nowrap'
    }, {
      data: 'action',
      name: 'action',
      orderable: false,
      searchable: false
    }]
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
    var btn = $(this);
    var btnawal = btn.html();
    var message = '';
    $.ajax({
      url: btn.data('edit'),
      type: 'get',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      dataType: 'json',
      beforeSend: function beforeSend() {
        btn.html('<span class="fa fa-spin fa-spinner"></span> Tunggu...');
      },
      success: function success(data) {
        $("#nik").val(data.nik);
        $("#name").val(data.name);
        $("#divisi").val(data.id_divisi).change();
        $("#role").val(data.role).change();
        $("#email").val(data.email);
        $("#flag_pimpinan").val(data.flag_pimpinan == 1 ? 'checked' : '');
      },
      error: function error(xhr, status, _error) {
        if (xhr.status === 422) {
          var errormessage = '';
          var errors = xhr.responseJSON.errors;
          $.each(errors, function (key, value) {
            errormessage += value.join('<br>') + '<br>';
          });
          message = errormessage;
        } else {
          message = _error;
        }
      },
      complete: function complete() {
        btn.html(btnawal);
        $('#modal-edit').modal('show');
      }
    });
  });
});
function formValidate(form) {
  form.validate({
    rules: {
      nik: {
        required: true,
        number: true
      },
      name: {
        required: true
      },
      id_divisi: {
        required: true
      },
      role: {
        required: true
      },
      email: {
        required: true,
        email: true
      },
      password: {
        required: function required(element) {
          if ($('#modal-input').hasclass('show')) {
            return true;
          }
        }
      }
    },
    messages: {
      nik: {
        required: "Nama Divisi tidak boleh kosong",
        number: "tidak boleh mengandung karakter huruf"
      },
      name: {
        required: "Nama tidak boleh kosong"
      },
      id_divisi: {
        required: "Pilih salah satu divisi"
      },
      role: {
        required: "Pilih salah satu Role"
      },
      email: {
        required: "email tidak boleh kosong",
        email: "format email tidak valid"
      },
      password: {
        required: "password tidak boleh kosong"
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
      if (data.response) {
        response = true;
      }
      message = data.message;
    },
    error: function error(xhr, status, _error2) {
      if (xhr.status === 422) {
        var errormessage = '';
        var errors = xhr.responseJSON.errors;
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

/***/ 3:
/*!*****************************************!*\
  !*** multi ./resources/js/User/user.js ***!
  \*****************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

module.exports = __webpack_require__(/*! C:\xampp\htdocs\contrabon\resources\js\User\user.js */"./resources/js/User/user.js");


/***/ })

/******/ });