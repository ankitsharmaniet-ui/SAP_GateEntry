<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\GrpoSeriesMasterController;
use App\Http\Middleware\CheckUserStatus;
use App\Http\Controllers\GateEntryController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    Route::get('/gate-entries/create', [
        GateEntryController::class, 'create'
        ])->name('gate-entries.create');
    Route::get('/sap/purchase-orders', [GateEntryController::class, 'purchaseOrders'])
    ->name('sap.purchase-orders');
    Route::get('/sap/purchase-orders/{docEntry}/items',[GateEntryController::class, 'purchaseOrderItems'])->name('sap.purchase-order-items');
    Route::get('/gate-entries/exit', [
        GateEntryController::class, 'exitIndex'
        ])->name('gate-entries.exit.index');
    Route::post('/gate-entries/{gateEntry}/generate-grpo',[GateEntryController::class, 'generateGrpo'])->name('gate-entries.generate-grpo');
    Route::get('/gate-entries/history', [
        GateEntryController::class, 'history'
        ])->name('gate-entries.history');


        Route::post(
            '/gate-entries/{gateEntry}/delivery/fetch',
            [GateEntryController::class, 'fetchDeliveryNote']
        )->name('gate-entries.delivery.fetch');

        Route::post(
            '/gate-entries/{gateEntry}/delivery/save',
            [GateEntryController::class, 'saveDeliveryNote']
        )->name('gate-entries.delivery.save');

    Route::post(
                '/gate-entries/{gateEntry}/invoice/fetch',
                    [GateEntryController::class, 'fetchInvoice']
                )->name('gate-entries.invoice.fetch');

    Route::post(
                '/gate-entries/{gateEntry}/invoice/save',
                [GateEntryController::class, 'saveInvoice']
            )->name('gate-entries.invoice.save');

    Route::get('/gate-entries', [GateEntryController::class, 'index'])
        ->name('gate-entries.index');
    Route::post('/gate-entries', [GateEntryController::class, 'store'])
        ->name('gate-entries.store');

    Route::get('/gate-entries/{gateEntry}', [GateEntryController::class, 'show'])
        ->name('gate-entries.show');

    Route::post('/gate-entries/{gateEntry}/exit', [GateEntryController::class, 'recordExit'])
        ->name('gate-entries.exit');});
    Route::get('/gate-entries/exit', [GateEntryController::class, 'exitIndex'])
        ->name('gate-entries.exit.index');

    Route::post('/gate-entries/{gateEntry}/exit', [GateEntryController::class, 'recordExit'])
        ->name('gate-entries.exit');
    Route::get('/gate-entries/history', [GateEntryController::class, 'history'])
    ->name('gate-entries.history');

Route::middleware(['auth', CheckUserStatus::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');
         // GRPO Series Master
        Route::resource(
            'grpo-series',
            GrpoSeriesMasterController::class
        )->parameters([
            'grpo-series' => 'grpoSeries'
        ]);

        Route::post('/grpo-series/sync', [GrpoSeriesMasterController::class, 'sync'])
    ->name('grpo-series.sync');

    });
