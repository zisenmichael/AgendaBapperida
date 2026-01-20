<?php

use App\Http\Controllers\AgendaController;

Route::get('/', function () {
    return redirect()->route('agenda.index');
});

Route::resource('agenda', AgendaController::class);
