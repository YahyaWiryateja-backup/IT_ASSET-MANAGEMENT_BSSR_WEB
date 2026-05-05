<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\StorageController;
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

//home
Auth::routes();
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// Route::get('/monitoring', [App\Http\Controllers\HomeController::class, 'showMonitoring']);


//asset
Route::get('asset', [App\Http\Controllers\AssetController::class, 'index'])->name('asset.index');
Route::get('asset/import', [App\Http\Controllers\AssetController::class, 'showimport'])->name('asset.import');
Route::get('asset/data', [App\Http\Controllers\AssetController::class, 'dataTable'])->name('asset.data');
Route::prefix('asset')->group(function(){
	Route::post('/store', [App\Http\Controllers\AssetController::class, 'store'])->name('asset.store');
	Route::post('/get', [App\Http\Controllers\AssetController::class, 'get'])->name('asset.get');
	Route::post('/edit', [App\Http\Controllers\AssetController::class, 'edit'])->name('asset.edit');
	Route::post('/delete', [App\Http\Controllers\AssetController::class, 'destroy'])->name('asset.destroy');
	Route::get('/count', [App\Http\Controllers\AssetController::class, 'count'])->name('asset.count');
	Route::post('/import', [App\Http\Controllers\AssetController::class, 'import'])->name('assets.import');
	Route::get('/karyawan/search', [App\Http\Controllers\AssetController::class, 'search'])->name('karyawan.search');
	Route::get('/generateUniqueNumber', [App\Http\Controllers\AssetController::class, 'generateUniqueNumber'])->name('asset.generate');
});


//storage
Route::get('storage', [App\Http\Controllers\StorageController::class, 'index'])->name('storage.index');
Route::get('storage/chartview', [App\Http\Controllers\StorageController::class, 'index2'])->name('storage.index2');
Route::get('storage/data', [App\Http\Controllers\StorageController::class, 'dataTable'])->name('storage.data');
Route::get('storage/data2', [App\Http\Controllers\StorageController::class, 'dataTable2'])->name('storage.data2');
Route::get('storage/data4', [App\Http\Controllers\StorageController::class, 'dataTable4'])->name('storage.data4');
Route::get('storage/chart', [App\Http\Controllers\StorageController::class, 'dataTable4'])->name('storage.details');
Route::get('storage/countcapacity', [App\Http\Controllers\StorageController::class, 'countCapacity'])->name('storage.count');
Route::delete('/storage/history/delete/{id}', [App\Http\Controllers\StorageController::class, 'deleteStorageHistory'])->name('storage.history.delete');
Route::get('storage/latestAvailable', [App\Http\Controllers\StorageController::class, 'latestAvailable'])->name('storage.latestAvailable');
Route::get('storage/latestAvailable2', [App\Http\Controllers\StorageController::class, 'latestAvailable2'])->name('storage.latestAvailable2');
Route::get('/storage-chart', [App\Http\Controllers\StorageController::class, 'getStorageChartData']);
Route::prefix('storage')->group(function(){
	Route::post('/store', [App\Http\Controllers\StorageController::class, 'store'])->name('storage.store'); 
	Route::post('/store2', [App\Http\Controllers\StorageController::class, 'store2'])->name('storage.store2');
	Route::get('/history', [App\Http\Controllers\StorageController::class, 'history'])->name('storage.history');
	Route::post('/delete', [App\Http\Controllers\StorageController::class, 'destroy'])->name('storage.destroy');
});


//isp
Route::get('isp', [App\Http\Controllers\IspController::class, 'index'])->name('isp.index');
Route::get('isp/data', [App\Http\Controllers\IspController::class, 'dataTable'])->name('isp.data');
Route::get('isp/data2', [App\Http\Controllers\IspController::class, 'dataTable2'])->name('isp.data2');
Route::get('isp/details', [App\Http\Controllers\IspController::class, 'getDetails'])->name('isp.details');
Route::get('isp/chartdata', [App\Http\Controllers\IspController::class, 'getData'])->name('isp.chartdata');
Route::get('/get-isp/{id}', [App\Http\Controllers\IspController::class, 'getIsp']);
Route::post('isp/store2', [App\Http\Controllers\IspController::class, 'store2'])->name('isp.store2');
Route::post('isp/delete', [App\Http\Controllers\IspController::class, 'delete'])->name('isp.delete');
Route::get('isp/edit', [App\Http\Controllers\IspController::class, 'show'])->name('isp.performance.show');
Route::post('/isp-performance/update', [App\Http\Controllers\IspController::class, 'update'])->name('isp.performance.update');



//cctv
Route::get('cctv', [App\Http\Controllers\CctvController::class, 'index'])->name('cctv.index');
Route::get('cctv/data', [App\Http\Controllers\CctvController::class, 'dataTable'])->name('cctv.data');
Route::get('cctv/data2', [App\Http\Controllers\CctvController::class, 'dataTable2'])->name('cctv.data2');
Route::get('cctv/chartdata', [App\Http\Controllers\CctvController::class, 'getData'])->name('cctv.chartdata');
Route::get('/get-cctv/{id}', [App\Http\Controllers\CctvController::class, 'getCctv']);
Route::post('cctv/store', [App\Http\Controllers\CctvController::class, 'store'])->name('cctv.store');
Route::post('cctv/store2', [App\Http\Controllers\CctvController::class, 'store2'])->name('cctv.store2');
Route::post('cctv/delete', [App\Http\Controllers\CctvController::class, 'delete'])->name('cctv.delete');
Route::get('cctv/edit', [App\Http\Controllers\CctvController::class, 'show'])->name('cctv.performance.show');
Route::post('/cctv/update', [App\Http\Controllers\CctvController::class, 'update'])->name('cctv.performance.update');

//local
Route::get('local', [App\Http\Controllers\LocalController::class, 'index'])->name('local.index');
Route::get('local/data', [App\Http\Controllers\LocalController::class, 'dataTable'])->name('local.data');
Route::get('local/data2', [App\Http\Controllers\LocalController::class, 'dataTable2'])->name('local.data2');
Route::post('local/store', [App\Http\Controllers\LocalController::class, 'store'])->name('local.store');
Route::post('local/store2', [App\Http\Controllers\LocalController::class, 'store2'])->name('local.store2');
Route::get('local/chartdata', [App\Http\Controllers\LocalController::class, 'getData'])->name('local.chartdata');
Route::get('/get-local/{id}', [App\Http\Controllers\LocalController::class, 'getLocal']);
Route::post('local/delete', [App\Http\Controllers\LocalController::class, 'delete'])->name('local.delete');
Route::get('local/edit', [App\Http\Controllers\LocalController::class, 'show'])->name('local.performance.show');
Route::post('/local-performance/update', [App\Http\Controllers\LocalController::class, 'update'])->name('local.performance.update');


//dailycheck
Route::get('daily', [App\Http\Controllers\DailycheckController::class, 'index'])->name('dailycheck.index');
Route::get('daily/maintenance', [App\Http\Controllers\DailycheckController::class, 'index2'])->name('dailycheck2.index');
Route::get('daily/checklog', [App\Http\Controllers\DailycheckController::class, 'index3'])->name('checklog.index');
Route::get('daily/checkhistory', [App\Http\Controllers\DailycheckController::class, 'index4'])->name('checkhistory.index');
Route::get('daily/maintenanceform', [App\Http\Controllers\DailycheckController::class, 'index3'])->name('dailycheck3.index');
Route::get('/api/combined-count', [App\Http\Controllers\DailycheckController::class, 'getCombinedCount']);
Route::post('daily/store', [App\Http\Controllers\DailycheckController::class, 'store'])->name('dailycheck.store');
Route::post('daily/store4', [App\Http\Controllers\DailycheckController::class, 'store4'])->name('dailycheck.store2');
Route::get('/dailycheck/pdf', [App\Http\Controllers\DailyCheckController::class, 'generatePDF'])->name('dailycheck.pdf');
Route::post('daily/store2', [App\Http\Controllers\DailyCheckController::class, 'store2'])->name('maintenance.store');
Route::post('daily/store3', [App\Http\Controllers\DailyCheckController::class, 'store3'])->name('maintenance.store2');
Route::get('/maintenance/{id}', [App\Http\Controllers\DailyCheckController::class, 'show'])->name('maintenance.show');
Route::get('daily/data', [App\Http\Controllers\DailyCheckController::class, 'dataTable'])->name('server.data');
route::get('daily/data4', [App\Http\Controllers\DailyCheckController::class, 'dataTable4'])->name('server.data2');
Route::get('daily/data2', [App\Http\Controllers\DailyCheckController::class, 'dataTable2'])->name('maintenance.data');
Route::get('daily/data3', [App\Http\Controllers\DailyCheckController::class, 'dataTable3'])->name('maintenance.data2');
Route::get('/maintenance/pdf/{id}', [App\Http\Controllers\DailyCheckController::class, 'generatePDF'])->name('maintenance.pdf');
Route::get('/server/pdf/{id}', [App\Http\Controllers\DailyCheckController::class, 'generatePDF2'])->name('server.pdf2');
route::get('/maintenance/{id}/edit', [App\Http\Controllers\DailyCheckController::class, 'edit'])->name('maintenance.edit');
Route::put('/maintenance/{id}', [App\Http\Controllers\DailyCheckController::class, 'update'])->name('maintenance.update');
Route::post('maintenance/delete', [App\Http\Controllers\DailyCheckController::class, 'destroy'])->name('maintenance.destroy');
Route::post('daily/delete', [App\Http\Controllers\DailyCheckController::class, 'destroy2'])->name('dailycheck.destroy');
Route::post('daily/checked', [App\Http\Controllers\DailyCheckController::class, 'checked'])->name('dailycheck.checked');
Route::post('maintenance/checked', [App\Http\Controllers\DailyCheckController::class, 'checked2'])->name('maintenance.checked');
Route::get('/dailycheck/{id}/edit', [App\Http\Controllers\DailyCheckController::class, 'edit2'])->name('dailycheck.edit');
route::put('/dailycheck/update', [App\Http\Controllers\DailyCheckController::class, 'update2'])->name('dailycheck.update');



//user management
Route::get('usermanagement', [App\Http\Controllers\UserController::class, 'index'])->name('usermanagement.index');
Route::get('usermanagement/data', [App\Http\Controllers\UserController::class, 'dataTable'])->name('user.data');
Route::post('users/store', [App\Http\Controllers\UserController::class, 'store'])->name('user.store');
Route::delete('users/delete/{id}', [App\Http\Controllers\UserController::class, 'deleteUsers'])->name('user.delete');
Route::get('users/get', [App\Http\Controllers\UserController::class, 'get'])->name('user.get');
Route::put('users/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('user.edit');





