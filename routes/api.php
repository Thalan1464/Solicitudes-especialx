<?php

use App\Http\Controllers\Api\SolicitudExEspecialApiController;
use Illuminate\Support\Facades\Route;

Route::apiResources([
    'solicitudes_ex_especiales' => SolicitudExEspecialApiController::class,
]);
