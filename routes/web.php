<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminPerfilController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PedidoAdminController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MercadoPagoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\TiendaController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('auth/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.create');
Route::get('auth/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::get('auth/loginAdmin', [AuthController::class, 'showLoginAdmin'])->name('login.admin');
Route::post('auth/loginAdmin', [AuthController::class, 'loginAdmin'])->name('login.admin.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// 1. Rutas públicas generales
Route::get('/', [HomeController::class, 'index'])->name('frontend.home');
Route::get('/tienda', [TiendaController::class, 'index'])->name('frontend.tienda');
Route::get('/detalle/{producto}', [TiendaController::class, 'detalle'])->name('frontend.detalle');
Route::get('/contacto', [ContactoController::class, 'index'])->name('frontend.contacto');
Route::post('/contacto', [ContactoController::class, 'enviar'])->name('frontend.contacto.enviar');
Route::view('/sobre-nosotros', 'frontend.sobre-nosotros')->name('frontend.sobre-nosotros');

// 2. Carrito
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::put('/carrito/{producto}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::delete('/carrito/{producto}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::delete('/carrito', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');

// 3. Rutas protegidas del Cliente
Route::middleware(['verificar.auth', 'role:cliente'])->group(function () {
    Route::get('front/perfil', [PerfilController::class, 'index'])->name('perfil.index');
    Route::get('front/editPerfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('front/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::post('front/perfil/desactivar', [PerfilController::class, 'desactivar'])->name('perfil.desactivar');

    Route::post('front/pago/procesar', [MercadoPagoController::class, 'procesarPago'])->name('pago.procesar');
    Route::get('front/pago/exito', [PedidoController::class, 'confirmarPago'])->name('pago.exito');
    Route::get('front/pago/error', [MercadoPagoController::class, 'resultado'])->defaults('estado', 'failure')->name('pago.error');
    Route::get('front/pago/pendiente', [MercadoPagoController::class, 'resultado'])->defaults('estado', 'pending')->name('pago.pendiente');
    Route::post('front/pago/procesar', [MercadoPagoController::class, 'procesarPago'])->name('pago.procesar');
    Route::get('front/pago/exito', [PedidoController::class, 'confirmarPago'])->name('pago.exito');
    Route::get('front/pago/error', [MercadoPagoController::class, 'resultado'])->defaults('estado', 'failure')->name('pago.error');
    Route::get('front/pago/pendiente', [MercadoPagoController::class, 'resultado'])->defaults('estado', 'pending')->name('pago.pendiente');
    Route::get('front/pedidos/{pedido}/gracias', [PedidoController::class, 'exito'])->name('pedidos.exito');
});

// 4. Rutas exclusivas del Administrador
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('admin/perfil', [AdminPerfilController::class, 'index'])->name('admin.perfil');
    Route::get('admin/editPerfil', [AdminPerfilController::class, 'edit'])->name('admin.editPerfil');
    Route::put('admin/perfil/update', [AdminPerfilController::class, 'update'])->name('admin.perfil.update');

    Route::get('admin/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('admin/controlDePedidos/index', [PedidoAdminController::class, 'index'])->name('admin.controlDePedidos.index');
    Route::get('admin/controlDePedidos/show/{id}', [PedidoAdminController::class, 'show'])->name('admin.controlDePedidos.show');
    Route::put('/admin/pedidos/{id}', [PedidoAdminController::class, 'update'])->name('admin.controlDePedidos.update');

    Route::resource('categorias', CategoriaController::class);
    Route::resource('productos', ProductoController::class);
    Route::post('/admin/productos/{id}/cambiar-estado', [ProductoController::class, 'cambiarEstado'])->name('productos.cambiarEstado');
    Route::post('/admin/productos/{id}/cambiar-destacado', [ProductoController::class, 'cambiarDestacado'])->name('productos.cambiarDestacado');

    Route::resource('admins', AdminController::class);
    Route::resource('clientes', ClienteController::class);
});
