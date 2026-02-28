<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

Route::
    namespace('App\Http\Controllers')->group(function () {
      Route::get('/home', 'HomeController@index')->name('home');
      //Route::get('/config', function(){ return view('config');});
    
      Route::get('/', function () {
        return view('web');
      });
      Route::get('corporativo', function () {
        return view('scorporativo');
      });
      Route::get('orientacion', function () {
        return view('sorientacion');
      });
      Route::get('herramientas', function () {
        return view('sherramienta');
      });
      Route::get('master', function () {
        return view('paginas.master');
      });
      Route::get('vendedor', function () {
        return view('paginas.ventas');
      });
      Route::get('/politicas', function () {
        return view('app.politica');
      });
      Route::get('manipulador', function () {
        return view('paginas.manipulador');
      });

      //BGR
      // Route::get('empateNucleoBGR1', 'UsuarioController@EmpateNucleoBGRN1');
      // Route::get('empateNucleoBGR2', 'UsuarioController@EmpateNucleoBGRN2');
      // Route::get('empateCaosBGR1', 'UsuarioController@EmpateCaosBGRN1');
      // Route::get('empateCaosBGR2', 'UsuarioController@EmpateCaosBGRN2');
      // Route::get('reproBGR', 'UsuarioController@reprocesoBGR');
      // Route::get('usuariosBGR', 'UsuarioController@usuariosBGR');
      // Route::get('nuevoBGR', 'UsuarioController@createBGR');
      // Route::post('guardarBGR', 'UsuarioController@storeBGR');
    
      //Route::get('descargarBGR', 'UsuarioController@excelDownBGR');
      //Route::get('crearUsuarios/{idEmpresa}', 'UsuarioController@cargarUsuariosExcel');
    
      // Route::get('formExcelBGR', 'UsuarioController@excelVista');
      // Route::post('cargarBGR', 'UsuarioController@excelUpBGR')->name('users.importexcel');
    
      Route::get('formInactivaUsuario/{idUsuario}', 'UsuarioController@formInactivaUsuario')->name('usuario.eliminar');
      Route::get('usuariosInactivos', 'UsuarioController@usuariosInactivos')->name('usuarios.inactivos');

      Route::get('administrarUsuarios', 'PersonaController@personasActivas')->name('personas.activas');
      Route::get('editarPersona/{slug}', 'PersonaController@editarPersona')->name('persona.editar');
      Route::put('actualizarPersona/{slug}', 'PersonaController@actualizarPersona')->name('persona.actualizar');
      Route::get('evaluacionesPersona/{slug}', 'PersonaController@evaluacionesPersona')->name('persona.evaluaciones');

      Route::get('descargarResultados/{campanaSlug}', 'EvaluacionController@resultadosXLS');
      Route::get('listarDepartamentos/{slug}', 'DepartamentoController@listarDepartamentos');
      Route::get('EliminarDepartamento/{id}', 'DepartamentoController@EliminarDepartamento')->name('dep.eliminar');
      Route::get('crearDepartamento/{slug}', 'DepartamentoController@crearDepartamento');
      Route::get('formExcelDepartamento', 'DepartamentoController@excelVista');
      Route::post('cargarDepartamento', 'DepartamentoController@excelUpBGR')->name('deparmaneto.importexcel');

      Route::get('formClaveUsuario', 'PersonaController@formPassword')->name('usuario.cambio');
      Route::post('claveUsuario', 'PersonaController@cambioPassword')->name('usuario.clave');

      Route::get('recuperarClave', 'PaginaController@recuperarClave')->name('usuario.recupera');
      Route::post('generaNuevaClave', 'PaginaController@generaNuevaClave')->name('clave.nueva');
      Route::post('masterMind', 'PaginaController@masterMind');
      Route::post('mailVentas', 'PaginaController@mailVentas');

      Route::get('resulGeneral/{id}', 'EvaluacionExController@evaluacionArea');
      Route::get('evalArea/{id}', 'EvaluacionExController@evaluacionArea');
      Route::get('resultado/{id}', 'EvaluacionExController@resultadoEva');
      Route::get('evaluacionJefe', 'EvaluacionExController@evaluacionJefe');
      Route::get('respuesta/{id}/{par2}', 'PreguntaExController@respuestaPregunta');
      Route::get('preguntasEvaluado/{id}', 'EvaluacionExController@preguntasEvaluado');
      Route::get('respuestasEvaluado/{id}/{par2}', 'PreguntaExController@respuestasEvaluado');

      Route::get('preguntasEvaluacionB4L/{slug}', 'EvaluacionB4LController@preguntasEvaluacionB4L');
      Route::get('guardarPreguntaLaboralB4L/{respuesta}/{pregunta_slug}', 'EvaluacionB4LController@guardarPreguntaLaboralB4L');
      Route::get('guardarDescriptoresB4L/{respuesta}/{pregunta_slug}', 'EvaluacionB4LController@guardarDescriptoresB4L');
      Route::get('reiniciarEvaluacionCargo/{slug}', 'EvaluacionB4LController@reiniciarEvaluacionCargo')->name('evaluacioncargo.reiniciar');

      Route::get('cambiarEvaluador/{slug}', 'CargoController@formCambiarEvaluador')->name('cambiaEvaluador.form');
      Route::put('cambiarEvaluador/{slug}', 'CargoController@actualizarEvaluador')->name('cambiaEvaluador.update');
      Route::get('verResponsables/{slug}', 'CargoController@verResponsables')->name('verResponsables');
      Route::get('definirCuadrantes/{slug}', 'CargoController@definirCuadrantes')->name('definirCuadrantes');
      Route::get('listarcargos/{slug}', 'CargoController@listarCargos')->name('listarcargos');
      Route::get('eliminarCargo/{slug}', 'CargoController@eliminarCargo')->name('eliminarcargo');

      Route::get('listarCampanas/{slug}', 'CampanaController@listarCampanas')->name('listarcampanas');
      Route::get('copiarCampana/{slugCampana}', 'CampanaController@copiarCampana');
      Route::get('eliminarCampana/{slugCampana}', 'CampanaController@eliminarCampana');
      Route::get('crearCampanas/{slug}', 'CampanaController@crearCampanas');

      Route::get('listarEvaluaciones/{slug}', 'EvaluacionController@listarEvaluaciones');
      Route::get('tipoReporteQUAD/{slugEvaluacion}/{tipoReporte}', 'EvaluacionController@tipoReporteQUAD');
      Route::get('eliminarEvaluacion/{slug}', 'EvaluacionController@eliminarEvaluacion')->name('evaluacion.eliminar');
      Route::get('crearEvaluaciones/{slug}', 'EvaluacionController@crearEvaluaciones');
      Route::get('crearPasswords/{slug}', 'EvaluacionController@crearPasswords');

      Route::get('liderEvaluacion/{slug}', 'EvaluacionController@liderEvaluacion')->name('lider.campana');

      Route::post('crearNoty/{slug}', 'EvaluacionController@crearNoty')->name('evaluacion.crearnoty');
      Route::get('confirmaNotificacion/{slug}', 'EvaluacionController@confirmaNotificacion')->name('evaluacion.confirmaNoty');

      Route::get('reiniciarEvaluacion/{slug}', 'EvaluacionController@reiniciarEvaluacion')->name('evaluacion.reiniciar');

      Route::get('listarDash/{slug}', 'DashboardController@listarDash')->name('dashboards');
      Route::get('crearDash/{slug}', 'DashboardController@crearDash')->name('creadash');
      Route::get('listarParticipantes/{slug}', 'DashboardController@listarParticipantes')->name('participantesdash');
      Route::get('asignarParticipante/{slug}', 'DashboardController@asignarParticipante')->name('asignarparticipante');
      Route::get('registrarParticipante/{slug}/{id}', 'DashboardController@registrarParticipante')->name('registrarparticipante');

      Route::get('visualizarDash/{sexo}/{edadInicio}/{edadFin}/{slug}', 'DashboardController@visualizarDash')->name('visualizardash');
      Route::get('crearCargo/{slug}', 'CargoController@crearCargo');

      Route::get('crearPersona/{slugCampana}', 'PersonaController@crearPersona')->name('crearPersona');
      Route::get('asignarPersona/{slugCampana}', 'PersonaController@asignarPersona')->name('asignarPersona');
      Route::get('batchPersonas/{idEmpresa}', 'PersonaController@batchPersonas');
      Route::get('listarTest/{slugPersona}', 'PersonaController@listarTest')->name('test.persona');

      Route::get('enviarPassword/{evaluacion_slug}', 'PersonaController@enviarPassword')->name('enviar.password');

      Route::get('evaluacionesBatch/{slugCampana}', 'EvaluacionController@evaluacionesBatch');
      Route::get('batchEvaluaciones/{slugEmpresa}', 'EvaluacionController@batchEvaluaciones');
      Route::get('eliminarCarrera/{campana_id}', 'CarreraController@eliminarCarrera');


      Route::get('eliminarProfesion/{slug}', 'ProfesionController@eliminarProfesion');
      Route::get('eliminarUniversidadProfesion/{slugProfesion}/{slugUniversidad}', 'ProfesionController@eliminarUniversidadProfesion');
      Route::get('eliminarUniversidad/{slug}', 'UniversidadController@eliminarUniversidad');



      Route::get('dashboardEmpresa', 'EmpresaController@dashboardEmpresa')->name('dashboards-empresa');
      Route::get('contabilidadEmpresa', 'EmpresaController@contabilidadEmpresa')->name('contabilidad');
      Route::get('listarContabilidad/{empresa_slug}', 'EmpresaController@listarContabilidad')->name('listarcontabilidad');
      Route::get('confirmacionPago/{evaluacion_slug}', 'EmpresaController@confirmacionPago')->name('confirmacionPago');
      Route::post('registrarPago/{evaluacion_slug}', 'EmpresaController@registrarPago');


      Route::post('incluirUniversidad/{profesion}', 'ProfesionController@incluirUniversidad')->name('universidad.incluir');

      Route::post('procesarBatchEvaluaciones/{empresa_slug}', 'EvaluacionController@procesarBatchEvaluaciones');
      Route::post('procesarBatch/{empresa_slug}', 'PersonaController@procesarBatch');
      Route::post('guardarPersona/{campana_slug}', 'PersonaController@guardarPersona');

      Route::get('guardarPersonaAsignada/{campana_slug}/{persona_slug}', 'PersonaController@guardarPersonaAsignada');
      Route::get('guardarPersonaAsignada2/{campana_slug}/{persona_slug}', 'PersonaController@guardarPersonaAsignada2');

      Route::get('asignarPersonaCargo/{campana_slug}/{persona_slug}', 'PersonaController@asignarPersonaCargo');





      Route::resource('pagina', 'PaginaController');
      Route::resource('persona', 'PersonaController');
      Route::resource('empresa', 'EmpresaController');
      Route::resource('departamento', 'DepartamentoController');
      Route::resource('evaluacion', 'EvaluacionController');
      Route::resource('evaluacionex', 'EvaluacionExController');
      Route::resource('evaluacionB4L', 'EvaluacionB4LController');
      Route::resource('preguntaex', 'PreguntaExController');
      Route::resource('usuario', 'UsuarioController');
      Route::resource('campana', 'CampanaController');
      Route::resource('carrera', 'CarreraController');
      Route::resource('profesion', 'ProfesionController');
      Route::resource('universidad', 'UniversidadController');
      Route::resource('cargo', 'CargoController');
      Route::resource('dash', 'DashboardController');
      Route::resource('variable', 'VariableController');
      Route::resource('log', 'LogController');
    });

//Auth::routes();
Auth::routes([

  'reset' => false, // Password Reset Routes...
  'verify' => false, // Email Verification Routes...
]);


