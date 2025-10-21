<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\EspacioController;
use App\Http\Controllers\MobiliarioController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\EventoInternoController;
use App\Http\Controllers\CargoController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\DepartamentoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Rutas públicas de autenticación
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Rutas protegidas por autenticación
Route::middleware('auth:sanctum')->group(function () {
    // Rutas de autenticación
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
    
    // Rutas de gestión de usuarios (solo administradores)
    Route::prefix('admin/users')->group(function () {
        Route::get('/', [UserManagementController::class, 'index']);
        Route::put('/{userId}/role', [UserManagementController::class, 'updateRole']);
        Route::put('/{userId}/status', [UserManagementController::class, 'toggleStatus']);
        Route::post('/{userId}/internal-info', [UserManagementController::class, 'createInternalInfo']);
    });
    
    // Rutas de gestión de espacios (solo administradores)
    Route::prefix('admin/espacios')->group(function () {
        Route::get('/', [EspacioController::class, 'index']);
        Route::post('/', [EspacioController::class, 'store']);
        Route::get('/{id}', [EspacioController::class, 'show']);
        Route::put('/{id}', [EspacioController::class, 'update']);
        Route::delete('/{id}', [EspacioController::class, 'destroy']);
    });
    
    // Rutas de gestión de mobiliarios (solo administradores)
    Route::prefix('admin/mobiliarios')->group(function () {
        Route::get('/', [MobiliarioController::class, 'index']);
        Route::post('/', [MobiliarioController::class, 'store']);
        Route::get('/{id}', [MobiliarioController::class, 'show']);
        Route::put('/{id}', [MobiliarioController::class, 'update']);
        Route::delete('/{id}', [MobiliarioController::class, 'destroy']);
    });
    
    // Rutas de gestión de horarios (cualquier usuario autenticado)
    Route::prefix('horarios')->group(function () {
        Route::get('/', [HorarioController::class, 'index']);
        Route::post('/', [HorarioController::class, 'store']);
        Route::get('/disponibles', [HorarioController::class, 'disponiblesPorFecha']);
        Route::get('/{id}', [HorarioController::class, 'show']);
        Route::put('/{id}', [HorarioController::class, 'update']);
        Route::delete('/{id}', [HorarioController::class, 'destroy']);
    });
    
    // Rutas de gestión de eventos internos (solo administradores para crear/editar/eliminar)
    Route::prefix('admin/eventos-internos')->group(function () {
        Route::get('/', [EventoInternoController::class, 'index']);
        Route::post('/', [EventoInternoController::class, 'store']);
        Route::get('/{id}', [EventoInternoController::class, 'show']);
        Route::put('/{id}', [EventoInternoController::class, 'update']);
        Route::delete('/{id}', [EventoInternoController::class, 'destroy']);
    });
    
    // Rutas de gestión de cargos (solo administradores)
    Route::prefix('admin/cargos')->group(function () {
        Route::get('/', [CargoController::class, 'index']);
        Route::post('/', [CargoController::class, 'store']);
        Route::get('/{id}', [CargoController::class, 'show']);
        Route::put('/{id}', [CargoController::class, 'update']);
        Route::delete('/{id}', [CargoController::class, 'destroy']);
    });
    
    // Rutas de gestión de roles (solo SuperAdmin)
    Route::prefix('admin/roles')->group(function () {
        Route::get('/', [RolController::class, 'index']);
        Route::post('/', [RolController::class, 'store']);
        Route::get('/{id}', [RolController::class, 'show']);
        Route::put('/{id}', [RolController::class, 'update']);
        Route::delete('/{id}', [RolController::class, 'destroy']);
        Route::post('/{id}/permisos', [RolController::class, 'asignarPermisos']);
    });
    
    // Rutas de gestión de permisos (solo SuperAdmin)
    Route::prefix('admin/permisos')->group(function () {
        Route::get('/', [PermisoController::class, 'index']);
        Route::post('/', [PermisoController::class, 'store']);
        Route::get('/{id}', [PermisoController::class, 'show']);
        Route::put('/{id}', [PermisoController::class, 'update']);
        Route::delete('/{id}', [PermisoController::class, 'destroy']);
    });
    
    // Rutas de gestión de departamentos (solo administradores para CUD, cualquier usuario para ver activos)
    Route::prefix('departamentos')->group(function () {
        Route::get('/', [DepartamentoController::class, 'index']);
        Route::get('/activos', [DepartamentoController::class, 'activos']);
        Route::get('/{id}', [DepartamentoController::class, 'show']);
    });
    
    Route::prefix('admin/departamentos')->group(function () {
        Route::get('/', [DepartamentoController::class, 'adminIndex']);
        Route::post('/', [DepartamentoController::class, 'store']);
        Route::put('/{id}', [DepartamentoController::class, 'update']);
        Route::delete('/{id}', [DepartamentoController::class, 'destroy']);
        Route::post('/{id}/toggle-activacion', [DepartamentoController::class, 'toggleActivacion']);
    });
    
    // Aquí irán las demás rutas protegidas del sistema
});

// Ruta de prueba
Route::get('/test', function () {
    return response()->json([
        'message' => 'API funcionando correctamente',
        'timestamp' => now()
    ]);
});
