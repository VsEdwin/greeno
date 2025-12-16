<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Auth;

Route::get('/', fn()=>redirect()->route('login'));

Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login']);
Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register']);
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

Route::get('/ventas/{venta}/ticket', [VentaController::class, 'ticket'])->name('ventas.ticket');
Route::middleware('auth')->group(function(){
    Route::view('/admin','admin.dashboard')->name('admin.dashboard');
    Route::view('/vendedor','vendedor.dashboard')->name('vendedor.dashboard');
    Route::view('/cliente','cliente.dashboard')->name('cliente.dashboard');

    Route::resource('productos', ProductoController::class);
    Route::resource('ventas', VentaController::class);

    Route::get('/cliente/productos', [App\Http\Controllers\ProductoController::class, 'disponibles'])
    ->name('cliente.productos');

});

Route::get('/home', function () {
    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login');
    }

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'vendedor') {
        return redirect()->route('vendedor.dashboard');
    }

    return redirect()->route('cliente.dashboard');
})->middleware('auth')->name('home');
