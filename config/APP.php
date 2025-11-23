<?php

switch($_SERVER["SERVER_NAME"]) {
	case "localhost":
	case "portatil_jam":
	case "127.0.0.1":
	case "192.168.0.10": {
		defined("SERVERURL") ? NULL : define("SERVERURL","http://localhost/gestwarehouse_vf/");
	}; break;
	
	default: {
		defined("SERVERURL") ? NULL : define("SERVERURL","https://gestwarehouse.jaminformatica.es/");
	}; break;
}

const APP_NAME="GESTWAREHOUSE";
define('EURO',chr(128));
date_default_timezone_set("Europe/Madrid");

const REG_PAGINAS=10;

const DIAS = array("Lunes","Martes","Miercoles","Jueves","Viernes","S�bado","Domingo");
const MESES = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
const MAX_ALBARANES_SERIE = 5000;


require_once "DIRS.php";

?>
