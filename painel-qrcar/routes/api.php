<?php

use App\Http\Controllers\Api\v1\FipeController;
use App\Http\Controllers\Api\v1\IPVAController;
use App\Http\Controllers\Api\v1\MarcasController;
use App\Http\Controllers\Api\v1\MotosBlogController;
use App\Http\Controllers\Api\v1\ShopCarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->prefix('/v1')->group(function() {
    Route::get('/marcas', [MarcasController::class, 'index']);
    
    // API IPVA - Consultas principais
    Route::get('/consultar/{placa}', [IPVAController::class, 'consultarPorPlaca']);
    Route::post('/consultar', [IPVAController::class, 'consultar']);

    Route::get('/fichaTecnicaCarros', [ShopCarController::class, 'index']);
    
    // Novas rotas para múltiplas fontes
    Route::get('/consultar/{placa}/{fonte}', [IPVAController::class, 'consultarPorFonte']);
    Route::get('/fontes', [IPVAController::class, 'fontes']);
    Route::get('/saldo', [IPVAController::class, 'saldo']);

    Route::get('/fipe/referencias', [FipeController::class, 'referencias']);
    Route::get('/fipe/marcas/{tipo?}', [FipeController::class, 'marcas']);
    Route::get('/fipe/consultar/{codigoFipe}', [FipeController::class, 'consultarPorCodigo']);
    Route::post('/fipe/consultar', [FipeController::class, 'consultaCompleta']);

    Route::get('/shopcar/{id?}', [ShopCarController::class, 'index'])->name('shopcar.index');
    Route::post('/motoBlog/scrapper', [MotosBlogController::class, 'scrapper']);

});