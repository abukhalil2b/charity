<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProcedureController;
use App\Http\Controllers\AdminAskController;
use App\Http\Controllers\AskController;
use Illuminate\Support\Facades\Route;

/*--------   /   -----------*/

Route::get('/', function () {
    return view('welcome');
});

/*--------   ProfileController   -----------*/
Route::get('/dashboard', [ProfileController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*--------   ProcedureController   -----------*/
Route::middleware('auth')->group(function () {

    Route::get('admin/procedure/index/{cateprocedure}', [ProcedureController::class, 'index'])
        ->name('admin.procedure.index');

    Route::get('admin/procedure/show/{procedure}', [ProcedureController::class, 'show'])
        ->name('admin.procedure.show');

    Route::get('admin/procedure/toggle/{procedure}', [ProcedureController::class, 'toggle'])
        ->name('admin.procedure.toggle');
});

/*--------   AskController   -----------*/
Route::middleware('auth')->group(function () {

    Route::get('ask/index', [AskController::class, 'index'])
        ->name('ask.index');

    Route::get('ask/show/{ask}', [AskController::class, 'show'])
        ->name('ask.show');

    Route::get('ask/create', [AskController::class, 'create'])
        ->name('ask.create');

    Route::post('ask/store', [AskController::class, 'store'])
        ->name('ask.store');

    // 2end step: select moderator
    Route::post('ask/select_moderator', [AskController::class, 'selectModerator'])
        ->name('ask.select_moderator');

    // 3rd step: moderator visit
    Route::post('ask/moderator_visit', [AskController::class, 'moderatorVisit'])
        ->name('ask.moderator_visit');

    Route::post('ask/decision', [AskController::class, 'decision'])
        ->name('ask.decision');
});

/*--------   AdminAskController   -----------*/
Route::middleware('auth')->group(function () {
    Route::get('admin/ask/rejected_index', [AdminAskController::class, 'rejectedIndex'])
        ->name('admin.ask.rejected_index');
});

Route::middleware('auth')->group(function () {
    Route::get('admin/ask/rejected_activate/{ask}', [AdminAskController::class, 'rejectedActivate'])
        ->name('admin.ask.rejected_activate');
});


require __DIR__ . '/auth.php';
