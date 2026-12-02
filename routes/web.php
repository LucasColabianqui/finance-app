<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Redirecionar rotas de autenticação padrão do Laravel
Route::redirect('/home', '/dashboard');

// Página inicial
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

// Rotas de autenticação
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rotas protegidas (requer login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Consultar ações
    Route::get('/consultar', [StockController::class, 'showConsult'])->name('stocks.consult');
    Route::post('/consultar', [StockController::class, 'consult']);
    
    // Comprar ações
    Route::get('/comprar', [StockController::class, 'showBuy'])->name('stocks.buy');
    Route::post('/comprar', [StockController::class, 'buy']);
    
    // Vender ações
    Route::get('/vender', [StockController::class, 'showSell'])->name('stocks.sell');
    Route::post('/vender', [StockController::class, 'sell']);
    
    // Portfolio
    Route::get('/portfolio', [StockController::class, 'portfolio'])->name('stocks.portfolio');
    
    // Histórico
    Route::get('/historico', [StockController::class, 'history'])->name('stocks.history');
});
