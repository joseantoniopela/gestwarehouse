<?php
require_once dirname(__DIR__) . '/config/DIRS.php';
require_once project_path(DIR_CONFIG . 'APP.php');
session_start(['name'=>APP_NAME]);

if(isset($_POST['busqueda_inicial']) || isset($_POST['eliminar_busqueda']) 
   || isset($_POST['fecha_inicio']) || isset($_POST['fecha_final'])) {
	$data_url=["albaran"=>"delivery-search",
		//"cliente"=>"client-search",
		"ejercicio"=>"year-search",
		"factura"=>"invoice-search",
		"familia"=>"family-search",
		"impuesto"=>"tax-search",
		"producto"=>"product-search",
		"proveedor"=>"supplier-search",
		"usuario"=>"user-search",
		"banco"=>"bank-search"];
	
	if(isset($_POST['modulo'])) {
		$modulo=$_POST['modulo'];
		if(!isset($data_url[$modulo])) {
			$alerta = ["Alerta"=>"simple",
				"Titulo"=>"Ocurrió un error inesperado",
				"Texto"=>"No se puede continuar con la búsqueda debido a un error",
				"Tipo"=>"error"];
			echo json_encode($alerta);
			exit();
		}
	} else {
		$alerta = ["Alerta"=>"simple",
			"Titulo"=>"Ocurrió un error inesperado",
			"Texto"=>"No se puede continuar con la búsqueda debido a un error de configuración",
			"Tipo"=>"error"];
		echo json_encode($alerta);
		exit();
	}
	
	if($modulo == "albaran" || $modulo == "factura") {
		$fecha_inicio="fecha_inicio_".$modulo;
		$fecha_final="fecha_final_".$modulo;
		
		// iniciar búsqueda
		if(isset($_POST['fecha_inicio']) || isset($_POST['fecha_final'])) {
			if($_POST['fecha_inicio'] == "" || $_POST['fecha_final'] == "") {
				$alerta = ["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"Por favor, introduzca una fecha de inicio y una fecha final",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}
			
			$_SESSION[$fecha_inicio] = $_POST['fecha_inicio'];
			$_SESSION[$fecha_fin] = $_POST['fecha_fin'];
		}
		
		// eliminar búsqueda
		if(isset($_POST['eliminar_busqueda'])) {
			unset($_SESSION[$fecha_inicio]);
			unset($_SESSION[$fecha_fin]);
		}
	} else {
		$name_var = "busqueda_".$modulo;

		// iniciar búsqueda
		if(isset($_POST['busqueda_inicial'])) {
			if($_POST['busqueda_inicial'] == "") {
				$alerta = ["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"Por favor, introduzca un término de búsqueda para empezar",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}
			
			$_SESSION[$name_var] = $_POST['busqueda_inicial'];
		}
		
		// eliminar búsqueda
		if(isset($_POST['eliminar_busqueda'])) {
			unset($_SESSION[$name_var]);
		}
	}
	
	// redireccionar
	$url = $data_url[$modulo];
	$alerta = ["Alerta"=>"redireccionar",
		"URL"=>SERVERURL.$url."/"];
	echo json_encode($alerta);
} else {
	session_unset();
	session_destroy();
	header("Location: ".SERVERURL."login/");
	exit();
}