<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'backupModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'backupModelo.php');
	}

	class backupControlador extends backupModelo {
		/*--------- Controlador realizar backup ---------*/
		public function realizar_backup_controlador() {

			if(backupModelo::realizar_backup_modelo()) {
				$alerta=["Alerta"=>"simple_html",
					"Titulo"=>"Copia de seguridad creada",
					"Html"=>"Se ha creado una copia de seguridad correctamente.<br/>Haga click <a class=\"btn-success\" role=\"button\" href=\"".SERVERURL.DIR_BACKUP.backupModelo::get_fichero_out_backup_modelo()."\">DESCARGAR</a> para elegir dónde guardarla.",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear la copia de seguridad. Por favor, inténtelo de nuevo.",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador restaurar backup ---------*/
		public function restaurar_backup_controlador() {

			$fichero = (isset($_FILES["fichero_backup"])) ? $_FILES["fichero_backup"]["name"] : "";
			if($fichero == "") {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"Error al leer el fichero seleccionado.",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}

			$nombre_archivo = $_FILES["fichero_backup"]["name"];
			$extension_archivo = explode(".", $_FILES["fichero_backup"]["name"]);
			$extension_archivo = $extension_archivo[1];
			$tamano_archivo = $_FILES["fichero_backup"]["size"];
			$tmp_archivo = $_FILES["fichero_backup"]["tmp_name"];

			if($extension_archivo != "sql") {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El tipo del fichero seleccionado no es correcto.",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}

			if(backupModelo::restaurar_backup_modelo($nombre_archivo, $tmp_archivo)) {
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Copia de seguridad actualizada",
					"Texto"=>"Se ha restaurado la copia de seguridad con éxito",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido restaurar la copia de seguridad. Por favor, inténtelo de nuevo.",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */
	
	}