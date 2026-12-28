<?php

use Illuminate\Support\Facades\Route;
use Tchoblond59\CompteurCycle\CompteurCyclePlugin;
use Tchoblond59\CompteurCycle\DeviceSettingsController;

Route::middleware(['web', 'auth'])->controller(DeviceSettingsController::class)->group(function () {
    Route::get('/widget/infos/{id}', 'legacy');
    Route::post('/widget/infos/{id}', 'saveCounter');
    Route::post('/widget/commande/{id}', 'controlCounter');
    Route::get('/widgets/cycles/{id}', 'show')->name('settings.'.CompteurCyclePlugin::TYPE);
    Route::post('/widgets/cycles/{id}/config', 'initialize');
});
