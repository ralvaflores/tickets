<?php

use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserRoleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Rutas para el panel de administración que requieren autenticación
| y permisos específicos de administrador.
|
*/

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    
    // Rutas de gestión de usuarios (CRUD completo)
    //Route::resource('users', UserRoleController::class);
    Route::resource('users', \App\Http\Controllers\Admin\UserRoleController::class);
    Route::post('/users/{user}/roles', [UserRoleController::class, 'assignRole'])->name('users.assign-role');
    Route::delete('/users/{user}/roles/{role}', [UserRoleController::class, 'removeRole'])->name('users.remove-role');
    Route::post('/users/create-admin', [UserRoleController::class, 'createAdminUser'])->name('users.create-admin');

    // Rutas de gestión de traducciones (solo roles específicos)
    Route::resource('translations', TranslationController::class);
    Route::post('/translations/{translation}/texts', [TranslationController::class, 'storeText'])->name('translations.store-text');
    Route::put('/translations/{translation}/texts/{translationText}', [TranslationController::class, 'updateText'])->name('translations.update-text');
    Route::delete('/translations/{translation}/texts/{translationText}', [TranslationController::class, 'destroyText'])->name('translations.destroy-text');
    Route::post('/translations/{translation}/texts/{translationText}/approve', [TranslationController::class, 'approveText'])->name('translations.approve-text');
    Route::post('/translations/{translation}/texts/{translationText}/reject', [TranslationController::class, 'rejectText'])->name('translations.reject-text');

    // Rutas de gestión de idiomas (CRUD completo)
    Route::resource('languages', \App\Http\Controllers\Admin\LanguageController::class);
    Route::post('/languages/{language}/toggle-status', [\App\Http\Controllers\Admin\LanguageController::class, 'toggleStatus'])->name('languages.toggle-status');
    Route::post('/languages/{language}/set-default', [\App\Http\Controllers\Admin\LanguageController::class, 'setDefault'])->name('languages.set-default');
    
});
