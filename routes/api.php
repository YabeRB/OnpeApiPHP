<?php 

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OnpeController;

Route::get('/{parametro}/departamentos', [OnpeController::class, 'getDepartamentos']);

Route::get('/{idDepartamento}/provincias', [OnpeController::class, 'getProvincias']);

Route::get('/{idProvincia}/distritos', [OnpeController::class, 'getDistritos']);

Route::get('/locales/{param1}', [OnpeController::class, 'getLocalVotacion']);
Route::get('/locales/{param1}/{param2}', [OnpeController::class, 'getLocalVotacion']);

Route::get('/grupos/{param1}', [OnpeController::class, 'getGruposVotacion']);
Route::get('/grupos/{param1}/{param2}/{param3}', [OnpeController::class, 'getGruposVotacion']);

Route::get('/grupo/{param1}/{param2}/{param3}/{param4}/{param5}', [OnpeController::class, 'getGrupoVotacion']);
Route::get('/grupo/{param1}', [OnpeController::class, 'getGrupoVotacion']);

Route::get('/votos/{parametro}', [OnpeController::class, 'getVotos']);
Route::get('/votos/departamento/{iddepartamento}', [OnpeController::class, 'getVotosByDepartamento']);
Route::get('/votos/provincia/{idprovincia}', [OnpeController::class, 'getVotosByProvincia']);
