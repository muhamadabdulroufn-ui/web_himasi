<?php

use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\AgendaAttendanceController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\CashPaymentController;
use App\Http\Controllers\Admin\ProfilesController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DetailGalleryController;
use App\Http\Controllers\Admin\DivisiController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HomeBackgroundController;
use App\Http\Controllers\Admin\MemberDivisiController;
use App\Http\Controllers\Admin\NewsCategoryController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PeriodeController;
use App\Http\Controllers\Admin\ProkerController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\InformationController;
use Illuminate\Support\Facades\Route;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes(['register' => false]);


// route for front
Route::group([], function () {
  Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
  Route::get('/tentang', [InformationController::class, 'tentang']);
  Route::get('/artikel', [InformationController::class, 'indexNews']);
  Route::get('/artikel/{slug}', [InformationController::class, 'showNews']);
  Route::get('/divisi', [InformationController::class, 'divisi']);
  Route::get('/program-kerja', [InformationController::class, 'proker']);
  Route::get('/galeri', [InformationController::class, 'gallery']);
  Route::get('/galeri/{id}/detail', [InformationController::class, 'galleryDetail']);
  Route::get('/agenda', [InformationController::class, 'agenda']);
  Route::get('/agendaDetail', [InformationController::class, 'agendaShow'])->name('agendaDetail');
  Route::get('/kontak-kami', [InformationController::class, 'contact']);
});

// route for admin
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'checkRole:admin,pembina,pengurus,bendahara,humas,koordinator']], function () {
  Route::get('/program-kerja', [ProkerController::class, 'index'])->name('program-kerja.index');
});
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'checkRole:admin,koordinator']], function () {
  Route::resource('/program-kerja', ProkerController::class)->except(['index', 'show']);
  Route::post('/comment/{id}', [CommentController::class, 'store'])->name('addComment');
});
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'checkRole:admin,bendahara']], function () {
  Route::resource('/periode', PeriodeController::class);
});
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'checkRole:admin,pembina,pengurus,bendahara,humas,koordinator']], function () {
  Route::get('/program-kerja/{program_kerja}', [ProkerController::class, 'show'])->name('program-kerja.show');
});
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'checkRole:admin,bendahara']], function () {
  Route::get('/dashboard', [DashboardController::class, 'index']);
});
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'checkRole:admin,pengurus,bendahara,humas,koordinator']], function () {
  Route::get('/kas-pengurus', [CashPaymentController::class, 'index'])->name('kas-pengurus.index');
  Route::get('/kas-pengurus/create', [CashPaymentController::class, 'create'])
    ->middleware('checkRole:admin,bendahara')
    ->name('kas-pengurus.create');
  Route::post('/kas-pengurus', [CashPaymentController::class, 'store'])
    ->middleware('checkRole:admin,bendahara')
    ->name('kas-pengurus.store');
  Route::get('/kas-pengurus/{id}/edit', [CashPaymentController::class, 'edit'])
    ->middleware('checkRole:admin,bendahara')
    ->name('kas-pengurus.edit');
  Route::put('/kas-pengurus/{id}', [CashPaymentController::class, 'update'])
    ->middleware('checkRole:admin,bendahara')
    ->name('kas-pengurus.update');
  Route::delete('/kas-pengurus/{id}', [CashPaymentController::class, 'destroy'])
    ->middleware('checkRole:admin,bendahara')
    ->name('kas-pengurus.destroy');
});
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'checkRole:admin']], function () {
  Route::get('/home-background', [HomeBackgroundController::class, 'index'])->name('home-background.index');
  Route::post('/home-background', [HomeBackgroundController::class, 'update'])->name('home-background.update');
  Route::get('/profile/{id}', [ProfilesController::class, 'index']);
  Route::post('/profile/{id}', [ProfilesController::class, 'update']);
  Route::resource('/divisi', DivisiController::class);
  Route::resource('/member-divisi', MemberDivisiController::class);
  Route::resource('/kategori-berita', NewsCategoryController::class);
  Route::resource('/galeri', GalleryController::class);
  Route::get('/agenda/{agenda}/absensi', [AgendaAttendanceController::class, 'index'])->name('agenda.attendance.index');
  Route::put('/agenda/{agenda}/absensi/panitia', [AgendaAttendanceController::class, 'updateCommittee'])->name('agenda.attendance.committee.update');
  Route::patch('/agenda/{agenda}/absensi/{attendance}', [AgendaAttendanceController::class, 'update'])->name('agenda.attendance.update');
  Route::get('/agenda/{agenda}/absensi/export', [AgendaAttendanceController::class, 'export'])->name('agenda.attendance.export');
  Route::get('/agenda/{agenda}/absensi/pdf', [AgendaAttendanceController::class, 'print'])->name('agenda.attendance.print');
  Route::resource('/agenda', AgendaController::class);
  Route::resource('/users', UserController::class);

  // Detail Gallery
  Route::get('/detail-galeri/{id}', [DetailGalleryController::class, 'index']);
  Route::get('/detail-galeri/{id}/create', [DetailGalleryController::class, 'create']);
  Route::post('/detail-galeri/{id}', [DetailGalleryController::class, 'store']);
  Route::get('/detail-galeri/{id}/{galeri_id}/edit', [DetailGalleryController::class, 'edit']);
  Route::put('/detail-galeri/{id}/{galeri_id}/edit', [DetailGalleryController::class, 'update']);
  Route::delete('/detail-galeri/{id}/{galeri_id}', [DetailGalleryController::class, 'destroy']);
});
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'checkRole:admin,humas']], function () {
  Route::resource('/berita', NewsController::class);
});
