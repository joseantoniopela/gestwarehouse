<?php
//error_reporting(E_ERROR | E_WARNING | E_PARSE);
//error_reporting(E_ERROR | E_WARNING | E_PARSE | E_NOTICE);

require_once "./config/DIRS.php";
require_once project_path(DIR_CONFIG . 'APP.php');
require_once project_path(DIR_CONTROLLERS . 'vistasControlador.php');

$plantilla = new vistasControlador();
$plantilla->obtener_plantilla_controlador();