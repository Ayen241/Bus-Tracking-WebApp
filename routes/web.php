<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusController;

use App\Http\Controllers\MapController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ScheduleController;

use App\Http\Controllers\MapDriverController;
use App\Http\Controllers\RegisterBusController;
use App\Http\Controllers\FeedbackUserController;
use App\Http\Controllers\ReportDriverController;
use App\Http\Controllers\ScheduleUserController;
use App\Http\Controllers\FeedbackDriverController;
use App\Http\Controllers\ScheduleDriverController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

//Route::get('/dashboard', function () {
  //  return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/home',[HomeController::class, 'index'])->middleware('auth')->name('home');

Route::get('post',[HomeController::class,'post'])->middleware(['auth','admin']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'verified'])->group(function () {
  // Existing routes...

  Route::get('/report', [ReportController::class, 'index'])->name('admin.pages.report');
  Route::get('/feedbackadmin', [FeedbackController::class, 'index'])->name('admin.pages.feedback');
  // Change this route definition
Route::get('/schedule', [ScheduleController::class, 'viewschedule'])->name('admin.pages.schedule');

  Route::get('/scheduleadmin/{id}/edit-schedule', [ScheduleController::class, 'editSchedule'])->name('admin.pages.edit-schedule');
  Route::patch('/scheduleadmin/{id}/update-schedule', [ScheduleController::class, 'updateSchedule'])->name('bus.update-schedule');
});

Route::middleware(['auth', 'verified'])->group(function () {
  // Existing routes...
  Route::get('/feedbackuser', [FeedbackUserController::class, 'index'])->name('user.pages.feedback');
  Route::get('/map', [MapController::class, 'index'])->name('user.pages.map');
  Route::get('/scheduleuser', [ScheduleUserController::class, 'index'])->name('user.pages.schedule');

});
Route::middleware(['auth', 'verified'])->group(function () {
  // Existing routes...
  Route::get('/reportdriver', [ReportDriverController::class, 'index'])->name('driver.pages.report');
  Route::get('/mapdriver', [MapDriverController::class, 'index'])->name('driver.pages.map');
  Route::get('/scheduledriver', [BusController::class, 'index'])->name('driver.pages.schedule');
  Route::get('/feedbackdriver', [FeedbackDriverController::class, 'index'])->name('driver.pages.feedback');
  Route::get('/registerbus', [RegisterBusController::class, 'index'])->name('driver.pages.registerbus');

  //Hong
  Route::post('/save-to-database', function (\Illuminate\Http\Request $request) {
    $selectedOption = $request->input('busregister');
    $user = Auth::user();
    
  DB::table('driver')->insert([
        'drivername' => $user->name, 
        'busregister' => $selectedOption,]);
        return response()->json(['success' => true]);});

  Route::post('/submitReport', function (\Illuminate\Http\Request $request) {
          $request->validate([]);
          $user = Auth::user();

  DB::table('reports')->insert([
              'report' => $request->input('report'),
              'driver' => $user->name, 
          ]);
          return redirect()->back()->with('success', 'Report submitted successfully!');
      })->name('submitReport');
  

});
require __DIR__.'/auth.php';

//Alip

Route::post('/feedback/store', [FeedbackUserController::class, 'store'])->name('feedback.store');
//Route::get('/viewschedule', [BusController::class, 'index'])->name('bus.index');
Route::get('/viewschedule', [BusController::class, 'index'])->name('viewschedule.index');
Route::get('/map', [MapController::class, 'track'])->name('user.pages.map');

//AdminSchedule
//Route::get('/scheduleadmin', [BusController::class, 'viewschedule'])->name('admin.pages.schedule');
