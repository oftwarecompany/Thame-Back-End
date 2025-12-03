<?php

use App\Http\Controllers\AdministradoresController;
use App\Http\Controllers\AdminPacienteController;
use App\Http\Controllers\AdminPsicologoController;
use App\Http\Controllers\DiarioController;
use App\Http\Controllers\Juegos_multiController;
use App\Http\Controllers\JuegosController;
use App\Http\Controllers\MultimediaController;
use App\Http\Controllers\PacienteJuegosController;
use App\Http\Controllers\PacientesController;
use App\Http\Controllers\PsicologosController;
use App\Http\Controllers\Tas20Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::resource('administrador', AdministradoresController::class);
Route::resource('adminpaciente', AdminPacienteController::class);
Route::resource('adminpsicologo', AdminPsicologoController::class);
Route::resource('diario', DiarioController::class); 
Route::resource('juegomulti', Juegos_multiController::class);
route::resource('juego', JuegosController::class);
route::resource('multimedia', MultimediaController::class);
Route::resource('pacientejuego', PacienteJuegosController::class);
Route::resource('paciente', PacientesController::class);
Route::resource('psicologo', PsicologosController::class);
route::resource('tas', Tas20Controller::class);












// En caso de requerir una ruta para un caso muy especifico, hacer esto
// Route::get('paciente/especial/peticion-exotica', [PacientesController::class, 'peticionExotica']);


/*
PASOS PARA DAR DE ALTA UN CONTROLADOR Y REGISTRAR LAS RUTAS DE UNA API

Manejar todo con controladores de tipo recurso (Resource)
En la consola escribir el siguiente comando
php artisan make:controller NOMBRE_DEL_CONTROLADOR --api

Una vez creado el controlador, registrar las rutas del recurso
Route::resource('URL_A_RESPONDER', NOMBRE_CONTROLADOR::class);

Con esto, las siguientes rutas responderan a los siguientes metodos segun el HTTP
Ejemplo: si la ruta es "paciente"

api.test/paciente --> index() (mostrar todos)
api.test/paciente (POST) --> store()  (registara)
api.test/paciente/{id_del_registro} --> show() (mostrar uno en especifico)
api.test/paciente/{id_del_registro} (POST) --> update()   (editar)
api.test/paciente/{id_del_registro} (DELETE) --> destroy()     

*/