<?php

use App\Http\Controllers\Api\v1\ShopCarController;
use App\Http\Controllers\AssinantesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\FichaTecnica\GerenciarCaminhoesController;
use App\Http\Controllers\FichaTecnica\GerenciarCarrosController;
use App\Http\Controllers\FichaTecnica\GerenciarMotosController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PlanoController;
use App\Http\Controllers\PopupsController;
use App\Http\Controllers\SlidesController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::middleware(['guest'])->group(function() {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.entrar');

    Route::get('/recuperar-senha', [AuthController::class, 'recuperarSenhaForm'])->name('login.recuperar-senha');
    Route::post('/recuperar-senha', [AuthController::class, 'recuperarSenha'])->name('login.recuperar');
    Route::post('/recuperar-senha/token', [AuthController::class, 'enviarToken'])->name('login.enviar-token');
});

Route::middleware(['auth'])->group(function() {
    Route::get("/", [MainController::class, "index"])->name("home");
    Route::get("/logout", [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth'])->prefix('/usuarios')->group(function() {
    Route::get("/", [UsersController::class, "index"])->name("users");
    Route::get("/create", [UsersController::class, "createForm"])->name("users-createForm");
    Route::post("/create", [UsersController::class, "create"])->name("users-create");
    Route::get("/editar/{id}", [UsersController::class, "updateForm"])->name("users-updateForm");
    Route::post("/editar/{id}", [UsersController::class, "update"])->name("users-update");
    Route::delete("/deletar/{id}", [UsersController::class, "destroy"])->name('users-delete');
});

Route::middleware(['auth'])->prefix('/configuracoes')->group(function() {
    Route::get('/perfis', [ConfigController::class, "exibirPerfis"])->name('perfis.index');
    Route::get("/perfis/cadastrar", [ConfigController::class, "perfilCreateForm"])->name("perfil-createForm");
    Route::post("/perfis/cadastrar", [ConfigController::class, "perfilCreate"])->name("perfil-create-profile");
    Route::get("/perfis/editar/{id}", [ConfigController::class, "perfilUpdateForm"])->name("perfil-editForm");
    Route::post("/perfis/editar", [ConfigController::class, "perfilUpdate"])->name("perfil-edit");
    Route::delete("/perfis/deletar/{id}", [ConfigController::class, "perfilDestroy"])->name("perfil-delete");
});

Route::middleware(['auth'])->prefix('/marketing')->group(function() {
    Route::get("/slides", [SlidesController::class, "index"])->name("slides.index");
    Route::get("/slides/criar", [SlidesController::class, "create"])->name("slides.create");
    Route::post("/slides/criar", [SlidesController::class, "save"])->name("slides.store");
    Route::get("/slides/atualizar/{id}", [SlidesController::class, "editForm"])->name("slides.editForm");
    Route::post("/slides/atualizar/{id}", [SlidesController::class, "save"])->name("slides.update");
    Route::delete("/slides/deletar/{id}", [SlidesController::class, "destroy"])->name("slides.destroy");
    
    Route::get("/popups", [PopupsController::class, "index"])->name("popups.index");
    Route::get("/popups/criar", [PopupsController::class, "create"])->name("popups.create");
    Route::post("/popups/criar", [PopupsController::class, "save"])->name("popups.store");
    Route::get("/popups/atualizar/{id}", [PopupsController::class, "editForm"])->name("popups.editForm");
    Route::post("/popups/atualizar/{id}", [PopupsController::class, "save"])->name("popups.update");
    Route::delete("/popups/deletar/{id}", [PopupsController::class, "destroy"])->name("popups.destroy");
});

Route::middleware(['auth'])->prefix('/assinantes')->group(function() {
    Route::get("/", [AssinantesController::class, "index"])->name("assinantes.index");
    Route::get("/criar", [AssinantesController::class, "create"])->name("assinantes.create");
    Route::post("/criar", [AssinantesController::class, "save"])->name("assinantes.store");
    Route::get("/atualizar/{id}", [AssinantesController::class, "editForm"])->name("assinantes.editForm");
    Route::post("/atualizar/{id}", [AssinantesController::class, "save"])->name("assinantes.update");
    Route::delete("/deletar/{id}", [AssinantesController::class, "destroy"])->name("assinantes.destroy");
});

Route::middleware(['auth'])->prefix('/planos')->group(function() {
    Route::get("/", [PlanoController::class, "index"])->name("planos.index");
    Route::get("/criar", [PlanoController::class, "createForm"])->name("planos.create");
    Route::post("/criar", [PlanoController::class, "save"])->name("planos.store");
    Route::get("/atualizar/{id}", [PlanoController::class, "editForm"])->name("planos.editForm");
    Route::post("/atualizar/{id}", [PlanoController::class, "save"])->name("planos.update");
    Route::delete("/deletar/{id}", [PlanoController::class, "destroy"])->name("planos.destroy");
});

Route::middleware(['auth'])->prefix('/gerenciar')->group(function() {
    // Carros
    Route::get("/carros", [GerenciarCarrosController::class, "index"])->name("gerenciarCarros.index");
    Route::get("/carros/criar", [GerenciarCarrosController::class, "createForm"])->name("gerenciarCarros.create");
    Route::post("/carros/criar", [GerenciarCarrosController::class, "save"])->name("gerenciarCarros.store");
    Route::get("/carros/atualizar/{id}", [GerenciarCarrosController::class, "editForm"])->name("gerenciarCarros.editForm");
    Route::post("/carros/atualizar/{id}", [GerenciarCarrosController::class, "save"])->name("gerenciarCarros.update");
    Route::delete("/carros/deletar/{id}", [GerenciarCarrosController::class, "destroy"])->name("gerenciarCarros.destroy");
    
    // Motos
    Route::get("/motos", [GerenciarMotosController::class, "index"])->name("gerenciarMotos.index");
    Route::get("/motos/criar", [GerenciarMotosController::class, "createForm"])->name("gerenciarMotos.create");
    Route::post("/motos/criar", [GerenciarMotosController::class, "save"])->name("gerenciarMotos.store");
    Route::get("/motos/atualizar/{id}", [GerenciarMotosController::class, "editForm"])->name("gerenciarMotos.editForm");
    Route::post("/motos/atualizar/{id}", [GerenciarMotosController::class, "save"])->name("gerenciarMotos.update");
    Route::delete("/motos/deletar/{id}", [GerenciarMotosController::class, "destroy"])->name("gerenciarMotos.destroy");
    
    // Caminhões
    Route::get("/caminhoes", [GerenciarCaminhoesController::class, "index"])->name("gerenciarCaminhoes.index");
    Route::get("/caminhoes/criar", [GerenciarCaminhoesController::class, "createForm"])->name("gerenciarCaminhoes.create");
    Route::post("/caminhoes/criar", [GerenciarCaminhoesController::class, "save"])->name("gerenciarCaminhoes.store");
    Route::get("/caminhoes/atualizar/{id}", [GerenciarCaminhoesController::class, "editForm"])->name("gerenciarCaminhoes.editForm");
    Route::post("/caminhoes/atualizar/{id}", [GerenciarCaminhoesController::class, "save"])->name("gerenciarCaminhoes.update");
    Route::delete("/caminhoes/deletar/{id}", [GerenciarCaminhoesController::class, "destroy"])->name("gerenciarCaminhoes.destroy");
});


Route::get('/shopcar/processar-chunk', [ShopCarController::class, 'processarChunk'])->name('shopcar.processarChunk');
Route::get('/shopcar/status', [ShopCarController::class, 'status'])->name('shopcar.status');
Route::get('/shopcar', [ShopCarController::class, 'dashboard'])->name('shopcar.dashboard');