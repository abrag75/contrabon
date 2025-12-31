<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//  {
//     return redirect()->route('login');
// });

use App\Http\Controllers\AdditionController;
use App\Http\Controllers\EmailVendorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\InvoiceController;

Route::get('/', 'DasboardController@login');
Route::group(['middleware' => 'auth'], function(){
Route::get('/dasboard', 'DasboardController@index')->name('kontrabon.dasboard');
Route::resource('permissions', 'PermissionController');
#Route::post('permissions/update', 'PermissionController@update')->name('permissions.update');
#Route::get('permissions/edit/{id}', 'PermissionController@edit');
#Route::get('permissions/delete/{id}', 'PermissionController@destroy');

Route::resource('roles', RoleController::class);
Route::get('roles/edit/{id}', 'RoleController@edit')->name('roles.edit');
Route::post('roles/update', 'RoleController@update')->name('roles.update');
Route::get('roles/delete/{id}', 'RoleController@destroy')->name('roles.delete');
Route::get('roles/show/{id}', 'RoleController@show')->name('roles.show');
Route::post('roles/updaterole', 'RoleController@updaterole')->name('roles.updaterole');

#Route::resource('user_managements', User_managementController::class);
Route::resource('divisi', 'DivisiController');
// Route::get('divisi', 'DivisiController@index')->name('divisi.index');
// Route::post('divisi/store', 'DivisiController@store')->name('divisi.store');
// Route::get('divisi/edit/{id}', 'DivisiController@edit')->name('divisi.edit');
// Route::post('divisi/update', 'DivisiController@update')->name('divisi.update');
// Route::get('divisi/delete/{id}', 'DivisiController@destroy')->name('divisi.delete');

Route::get('user/profile', 'UserController@profile')->name('user.profile');
Route::get('user/edit/profile', 'UserController@editprofile')->name('user.edit.profile');
Route::post('user/profile/update', 'UserController@updateprofile')->name('user.updateprofile');
Route::resource('user', 'UserController');
// Route::post('user/store', 'UserController@store')->name('user.store');
// Route::get('user/edit/{id}', 'UserController@edit')->name('user.edit');
// Route::post('user/update', 'UserController@update')->name('user.update');
// Route::get('user/delete/{id}', 'UserController@destroy')->name('user.delete');

Route::get('kontrabon','KontrabonController@index')->name('kontrabon.index');
Route::post('kontrabon/name/suplier','KontrabonController@supliername')->name('kontrabon.suplier.name');
Route::post('kontrabon/store','KontrabonController@store')->name('kontrabon.store');
Route::get('kontrabon/edit/{id}', 'KontrabonController@edit')->name('kontrabon.edit');
Route::get('kontrabon/edit/tanggal/{id}', 'KontrabonController@edittanggal')->name('kontrabon.edit.tanggal');
Route::post('kontrabon/tanggal/bayar', 'KontrabonController@addtanggalbayar')->name('kontrabon.add.tanggal_bayar');
Route::post('kontrabon/update','KontrabonController@update')->name('kontrabon.update');
Route::get('kontrabon/delete/{id}', 'KontrabonController@destroy')->name('kontrabon.delete');
Route::get('kontrabon/batal/{id}', 'KontrabonController@cancel')->name('kontrabon.batal');
Route::get('kontrabon/request/acc/{id}', 'KontrabonController@requestacc');
Route::post('kontrabon/split','KontrabonController@split')->name('kontrabon.split');
Route::post('kontrabon/tanggal/lunas', 'KontrabonController@addtanggallunas')->name('kontrabon.add.tanggal_lunas');
Route::post('kontrabon/smis/id', 'KontrabonController@addsmis')->name('kontrabon.add.smis');

Route::get('kontrabon/acc','AcckontrabonController@index')->name('kontrabon.acc');
Route::get('kontrabon/acc/direct','AcckontrabonController@direct')->name('Acckontrabon.acc.direct');
Route::post('kontrabon/acc/store','AcckontrabonController@store')->name('Acckontrabon.store');
Route::post('kontrabon/acc/tolak','AcckontrabonController@tolak')->name('Acckontrabon.tolak');
Route::post('kontrabon/acc/direktur','AcckontrabonController@accdirektur')->name('Acckontrabon.acc.direktur');
Route::post('kontrabon/acc/terima/direktur','AcckontrabonController@terimadirektur')->name('Acckontrabon.terima.direktur');
Route::get('kontrabon/{status}','KontrabonController@status')->name('index.kontrabon.status');

Route::get('invoice/{id}','InvoiceController@index')->name('invoice');
Route::get('invoice/create/{id}','InvoiceController@create')->name('invoice.create');
Route::post('invoice/store','InvoiceController@store')->name('invoice.store');
Route::get('invoice/edit/{id}','InvoiceController@edit')->name('invoice.edit');
Route::post('invoice/update','InvoiceController@update')->name('invoice.update');
Route::get('invoice/delete/{id}', 'InvoiceController@destroy')->name('invoice.delete');
Route::post('invoice/deletefile', 'InvoiceController@deletefile')->name('invoice.deletefile');
Route::post('invoice/upload','InvoiceController@upload')->name('invoice.upload');
Route::get('invoice/download/{path}/{id}/{name}','InvoiceController@download')->name('invoice.download.file');
Route::post('viewfile', 'InvoiceController@viewfile')->name('invoice.viewfile');

Route::post('kontrabon/data', 'InvoiceController@data')->name('invoice.data');
Route::post('invoice/teruskan', 'InvoiceController@teruskan')->name('invoice.teruskan');
#15/07/2022
Route::post('invoice/teruskan/kontrabons', 'InvoiceController@teruskananykontrabon')->name('invoice.teruskan.kontrabon');

Route::post('invoice/note', 'InvoiceController@note')->name('invoice.note');
Route::get('invoice/bayar/{id}', 'InvoiceController@bayar')->name('invoice.bayar');
Route::post('invoice/bayars', 'InvoiceController@bayars')->name('invoice.bayars');
Route::post('kontrabon/terima', 'InvoiceController@terima')->name('invoice.terima');
Route::post('kontrabon/reject', 'InvoiceController@reject')->name('invoice.reject');
Route::put('kontrabon/selesai/{id}', 'KontrabonController@selesai')->name('kontrabon.selesai');
Route::get('kontrabon/redirect/{id}', 'KontrabonController@redirect')->name('kontrabon.redirect');
Route::post('kontrabon/data/invoice', 'InvoiceController@datainvoice')->name('invoice.data.invoice');
Route::post('kontrabon/invoice/download', 'LaporanController@invoicedownload')->name('invoice.download');
Route::post('kontrabon/note', 'KontrabonController@note')->name('kontrabon.note');

Route::resource('media', 'MediaController', ['except' => ['show']]);
Route::post('media/show', 'MediaController@show')->name('media.show');
Route::post('media/deletefile', 'MediaController@destroy')->name('media.deletefile');

Route::get('tracking/kontrabon/{id}', 'TrackingkontrabonController@index')->name('tracking.kontrabon');

Route::get('mail/send/{id}', 'EmailController@sendmail')->name('mail.send');

Route::get('kontrabon/tab/complete','KontrabonController@complete')->name('kontrabon.complete');
Route::get('kontrabon/tab/cancelled','KontrabonController@cancelled')->name('kontrabon.cancelled');
Route::get('kontrabon/tab/purchasing','KontrabonController@purchasing')->name('kontrabon.purchasing');
Route::get('kontrabon/resend/email/{id}', 'KontrabonController@resendemail')->name('kontrabon.resend');

Route::resource('tagihan', 'TagihanController');
Route::resource('additional', 'AdditionController');
Route::post('additional/display', 'AdditionController@display')->name('additional.display');

Route::get('laporan','LaporanController@index')->name('laporan.index');
Route::post('search','KontrabonController@search')->name('data.kontrabon');
Route::post('download','LaporanController@download')->name('laporan.download');
Route::get('panduan','LaporanController@userguide')->name('download.userguide');

Route::post('dasboard/filter','DasboardController@filter')->name('dasboard.filter');

Route::post('kontrabon/status/selfstatus','KontrabonController@selfstatus')->name('kontrabon.selfstatus');

Route::resource('emailvendor', 'EmailVendorController');

Route::resource('unit', 'UnitController');
Route::resource('distributor', 'DistributorController');
Route::resource('ekspedition', 'EkspeditionController');
Route::resource('deliverydistributor', 'DeliveryDistributorController');
Route::post('deliverydistributor/import', 'DeliveryDistributorController@import')->name('deliverydistributor.import');
Route::resource('rasio', 'RasioController');
Route::resource('top', 'TopCompanyController');
Route::resource('company', 'CompanyController');
Route::post('updatepassword', 'UserController@updatepassword')->name('user.updatepassword');
Route::get('testsendemail', 'KontrabonController@sendtestemail');

Route::resource('piutang', 'Finance\PiutangController');
Route::post('piutang/sendemail', 'Finance\PiutangController@sendemails')->name('piutang.sendemail');

});
Auth::routes();

#Route::get('/home', 'HomeController@index')->name('home');

// Auth::routes();

// Route::get('/home', 'HomeController@index')->name('home');
