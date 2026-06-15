<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$$route['default_controller'] = 'Bienvenida';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Bienvenida';
$route['default_controller'] = 'Auth';
$route['auth']               = 'Auth/index';
$route['auth/ingresar']      = 'Auth/ingresar';
$route['auth/salir']         = 'Auth/salir';
$route['panel']              = 'Panel/index';
$route['sede/la_plata']      = 'Sede/la_plata';
$route['sede/quilmes']       = 'Sede/quilmes';
$route['sede/berazategui']   = 'Sede/berazategui';
$route['planilla']              = 'Planilla/index';
$route['planilla/guardar']      = 'Planilla/guardar';
$route['planilla/exportar']       = 'Planilla/exportar';
$route['planilla/exportar_excel'] = 'Planilla/exportar_excel';
$route['selector_sede']          = 'SelectorSede/index';
$route['selector_sede/elegir/(:num)'] = 'SelectorSede/elegir/$1';
$route['pacientes']                    = 'Paciente/index';
$route['pacientes/nuevo']              = 'Paciente/nuevo';
$route['pacientes/guardar']            = 'Paciente/guardar';
$route['pacientes/ver/(:num)']         = 'Paciente/ver/$1';
$route['pacientes/editar/(:num)']      = 'Paciente/editar/$1';
$route['pacientes/actualizar/(:num)']  = 'Paciente/actualizar/$1';
$route['turnos']                           = 'Turno/index';
$route['turnos/buscar']                    = 'Turno/buscar';
$route['turnos/calendario/(:num)']         = 'Turno/calendario/$1';
$route['turnos/nuevo/(:num)']              = 'Turno/nuevo/$1';
$route['turnos/guardar']                   = 'Turno/guardar';
$route['turnos/estado/(:num)/(:any)']      = 'Turno/cambiarEstado/$1/$2';
$route['guardia']                        = 'Guardia/index';
$route['guardia/nuevo']                  = 'Guardia/nuevo';
$route['guardia/ingresar']               = 'Guardia/ingresar';
$route['guardia/estado/(:num)/(:any)']   = 'Guardia/estado/$1/$2';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;