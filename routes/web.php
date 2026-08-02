<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MonitorController;
use App\Http\Controllers\Admin\SubmittedPapersController;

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

Route::get('/', function () {
    return redirect()->route('client.test');
});

Route::get('error',[\App\Http\Controllers\TestController::class, 'error'])->name('error');


Route::group(['middleware' => 'auth'], function() {
    Route::get('test',[\App\Http\Controllers\TestController::class, 'index'])->name('client.test')->middleware(['check.category.time', 'check.question.submission']);
    Route::post('test',[\App\Http\Controllers\TestController::class, 'store'])->name('client.test.store')->middleware('check.question.submission');
    Route::get('results/{result_id}',[\App\Http\Controllers\ResultController::class, 'show'])->name('client.results.show');

    // admin only
    Route::group(['middleware' => 'isAdmin','prefix' => 'admin', 'as' => 'admin.'], function() {
        Route::get('dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard.index');
        // Route::resource('permissions', \App\Http\Controllers\Admin\PermissionController::class);
        Route::get('admin/permission',[PermissionController::Class,'index'])->name('permissions.index');
        Route::post('admin/permission',[PermissionController::Class,'store'])->name('permissions.store');
        Route::get('admin/permission/create',[PermissionController::Class,'create'])->name('permissions.create');
        // Route::get('admin/permission/{permission}',[PermissionController::Class,'show'])->name('permissions.show');
        Route::put('admin/permission/{permission}',[PermissionController::Class,'update'])->name('permissions.update');
        Route::DELETE('admin/permission/{permission}',[PermissionController::Class,'destroy'])->name('permissions.destroy');
        Route::get('admin/permission/{permission}/edit',[PermissionController::Class,'edit'])->name('permissions.edit');
        Route::delete('permissions_mass_destroy', [PermissionController::class, 'massDestroy'])->name('permissions.mass_destroy');
        Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
        Route::delete('roles_mass_destroy', [\App\Http\Controllers\Admin\RoleController::class, 'massDestroy'])->name('roles.mass_destroy');
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::delete('users_mass_destroy', [\App\Http\Controllers\Admin\UserController::class, 'massDestroy'])->name('users.mass_destroy');
        
        // categories
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
        Route::delete('categories_mass_destroy', [\App\Http\Controllers\Admin\CategoryController::class, 'massDestroy'])->name('categories.mass_destroy');

        // questions
        Route::resource('questions', \App\Http\Controllers\Admin\QuestionController::class);
        Route::delete('questions_mass_destroy', [\App\Http\Controllers\Admin\QuestionController::class, 'massDestroy'])->name('questions.mass_destroy');

        // options
        Route::resource('options', \App\Http\Controllers\Admin\OptionController::class);
        Route::delete('options_mass_destroy', [\App\Http\Controllers\Admin\OptionController::class, 'massDestroy'])->name('options.mass_destroy');

        // results
        Route::resource('results', \App\Http\Controllers\Admin\ResultController::class);
        Route::delete('results_mass_destroy', [\App\Http\Controllers\Admin\ResultController::class, 'massDestroy'])->name('results.mass_destroy');

        //monitor
        Route::get('/admin/monitor', [MonitorController::class, 'index'])->name('monitor.index');
        Route::get('/admin/monitor/show/{id}', [MonitorController::class, 'show'])->name('monitor.show');
        Route::delete('/admin/monitor/delete/{id}', [MonitorController::class, 'destroy'])->name('monitor.destroy');
        Route::delete('monitor_mass_destroy', [MonitorController::class, 'massDestroy'])->name('monitor.mass_destroy');

        //submitted paper
        Route::get('/admin/papers', [SubmittedPapersController::class, 'index'])->name('papers.index');
        Route::delete('/admin/papers/delete/{id}', [SubmittedPapersController::class, 'destroy'])->name('papers.destroy');
        Route::delete('papers_mass_destroy', [SubmittedPapersController::class, 'massDestroy'])->name('papers.mass_destroy');

    });

});

Auth::routes();

