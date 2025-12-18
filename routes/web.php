<?php

use App\Http\Controllers\AuthController;
// use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RolePermissionController;
use Spatie\Permission\Middlewares\RoleMiddleware;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\ProfileController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'register_view'])->name('register_view');

Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('welcome'); 
    })->name('welcome');
});


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware('auth');


//web

Route::get('/users', function () {
    return view('admin.users.index');
});

Route::get('/profile', function () {
    return view('admin.users.profile');
});
Route::get('/roles', function () {
    return view('admin.roles.index');
});
Route::get('/projects', function () {
    return view('admin.projects.index');
});
Route::get('/tasks', function () {
    return view('admin.tasks.index');
});


// Nhóm API


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [UserController::class, 'me']);
});


Route::prefix('api')->middleware(['auth:sanctum'])->group(function () {

    Route::get('/me', [UserController::class, 'me']);
    // profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile', [ProfileController::class, 'update']);

    // Users CRUD
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::post('/users', [UserController::class, 'store']);
    Route::put('/users/{user}', [UserController::class, 'update']);
    Route::delete('/users/{user}', [UserController::class, 'destroy']);


    // Roles + Permissions
    Route::get('/get-roles', [RolePermissionController::class, 'getRoles']);
    Route::get('/roles-permissions', [RolePermissionController::class, 'index']);
    Route::post('/roles', [RolePermissionController::class, 'storeRole']);
    Route::put('/roles/{role}', [RolePermissionController::class, 'updateRole']);
    Route::delete('/roles/{role}', [RolePermissionController::class, 'deleteRole']);

    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{project}', [ProjectController::class, 'show']);

    // Tasks under project
    Route::get('/projects/{project}/tasks', [TaskController::class, 'indexByProject']);
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::get('/tasks/{task}', [TaskController::class, 'show']);
    Route::post('/tasks', [TaskController::class, 'store']);

    Route::post('/projects', [ProjectController::class, 'store']);
    Route::put('/projects/{project}', [ProjectController::class, 'update']);
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);

    Route::post('/projects/{project}/tasks', [TaskController::class, 'store']);
    Route::put('/tasks/{task}', [TaskController::class, 'update']);
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
});











