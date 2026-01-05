
<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;


Route::get('/', function () {
    return view('welcome');
});

//  AUTH 
Route::get('/login', [AuthController::class, 'index'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.store');

Route::get('/register', [AuthController::class, 'indexRegister'])
    ->middleware('guest')->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('register.store');

/*

| Protected Routes (Login + Verified Email)

*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Student CRUD
    Route::resource('students', StudentController::class);

     Route::post('students/{id}/restore', [StudentController::class, 'restore'])
        ->name('students.restore');

    // Permanently delete student
    Route::delete('students/{id}/trash', [StudentController::class, 'trash'])
        ->name('students.trash');
});
