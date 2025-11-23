<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'ejercicioModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'ejercicioModelo.php');
	}

	class ejercicioControlador extends ejercicioModelo {

		/*--------- Controlador control campos ejercicio ---------*/
		public function control_campos_ejercicio_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$ejercicio=mainModel::limpiar_cadena($_POST['ejercicio_ejercicio_reg']);
					$activo=mainModel::limpiar_cadena($_POST['ejercicio_activo_reg']);
				}; break;

				case 'update': {
					$ejercicio_id = mainModel::decryption($_POST['ejercicio_id_up']);
					$ejercicio_id = mainModel::limpiar_cadena($ejercicio_id);
					$ejercicio=mainModel::limpiar_cadena($_POST['ejercicio_ejercicio_up']);
					$activo=mainModel::limpiar_cadena($_POST['ejercicio_activo_up']);
				}; break;

				case 'delete': {
					$ejercicio_id = mainModel::decryption($_POST['ejercicio_id_del']);
					$ejercicio_id = mainModel::limpiar_cadena($ejercicio_id);
				}; break;
					
				default: {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"Operación no válida",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}; break;

			}

			/* comprobando el ejercicio en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_ejercicio = mainModel::ejecutar_consulta_simple("SELECT * FROM ejercicios WHERE ejercicio='$ejercicio_id'");
				if($check_ejercicio->rowCount() <= 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha encontrado ".$ejercicio_id." el ejercicio en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_ejercicio->fetch();
				}
			}

			/* Comprobar los privilegios */
			if($operacion == 'delete') {
				if(!mainModel::privilegio_eliminar_vistas_controlador()) {
					exit();
				}
			} elseif($operacion == 'update') {
				if(!mainModel::privilegio_actualizar_vistas_controlador()) {
					exit();
				}
			}

			/*== comprobar campos vacios ==*/
			if($operacion == 'store' || $operacion == 'update') {
				if($ejercicio=="" || $activo == ""){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se han rellenado todos los campos que son obligatorios",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Verificando integridad de los datos ==*/
			if($operacion == 'store' || $operacion == 'update') {
				if(mainModel::verificar_datos("[0-9]{4}",$ejercicio)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo ejercicio no coincide con el formato solicitado (4 dígitos)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando ejercicio ==*/
			if($operacion == 'store' || ($operacion == 'update' && $ejercicio != $campos['ejercicio'])) {
				$check_year=mainModel::ejecutar_consulta_simple("SELECT ejercicio FROM ejercicios WHERE ejercicio='$ejercicio'");
				if($check_year->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El ejercicio introducido ya se encuentra registrado en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando ejercicio activo ==*/
			if($operacion == 'store') {
				if((int)$activo == 1) {
					$off_ejercicio_activo=ejercicioModelo::desactivar_ejercicio_activo_modelo();
					if($off_ejercicio_activo->rowCount()==0){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"No se ha podido desactivar el ejercicio activo actual del sistema",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}
			}

			/*== Comprobando ejercicio activo ==*/
			if($operacion == 'update') {
				$off_ejercicio_activo=ejercicioModelo::desactivar_ejercicio_activo_modelo();
				if($off_ejercicio_activo->rowCount()==0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha podido desactivar el ejercicio activo actual del sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if($activo != '1') {
					$off_ejercicio_activo=ejercicioModelo::activar_ultimo_ejercicio_activo_modelo($ejercicio);
					if($off_ejercicio_activo->rowCount()<=0){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"No se ha podido activar un ejercicio activo en el sistema",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}
/*				if($activo != $campos['activo']) {
					$ejercicio_activo = ejercicioModelo::ejercicio_activo_modelo()->fetch();
					if($ejercicio != $ejercicio_activo['ejercicio']) {
						$off_ejercicio_activo=ejercicioModelo::desactivar_ejercicio_activo_modelo();
						if($off_ejercicio_activo->rowCount()==0){
							$alerta=["Alerta"=>"simple",
								"Titulo"=>"Ocurrió un error inesperado",
								"Texto"=>"No se ha podido desactivar el ejercicio activo actual del sistema",
								"Tipo"=>"error"];
							echo json_encode($alerta);
							exit();
						} else {
							$off_ejercicio_activo=ejercicioModelo::activar_ultimo_ejercicio_activo_modelo($ejercicio);
							if($off_ejercicio_activo->rowCount()<=0){
								$alerta=["Alerta"=>"simple",
									"Titulo"=>"Ocurrió un error inesperado",
									"Texto"=>"No se ha podido activar un ejercicio activo en el sistema",
									"Tipo"=>"error"];
								echo json_encode($alerta);
								exit();
							}
						}
					}
				}
*/
			}

			/*== Comprobando ejercicio activo ==*/
			if($operacion == 'delete') {
				$ejercicio_activo = ejercicioModelo::ejercicio_activo_modelo()->fetch();
				if($ejercicio_id == $ejercicio_activo['ejercicio']) {
					$off_ejercicio_activo=ejercicioModelo::activar_ultimo_ejercicio_activo_modelo($ejercicio_id);
					if($off_ejercicio_activo->rowCount()<=0){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"No se ha podido activar un ejercicio activo en el sistema",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}
			}			
			
			/*== Comprobando dependencias de otras tablas ==*/
			if($operacion == 'delete') {
				$check_albaran=mainModel::ejecutar_consulta_simple("SELECT ejercicio FROM albaranes WHERE ejercicio='$ejercicio_id' LIMIT 1");
				if($check_albaran->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"Existe algún albarán y/o factura en el ejercicio y no puede eliminarse del sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
		}

		/*--------- Controlador agregar ejercicio ---------*/
		public function agregar_ejercicio_controlador(){
			$this->control_campos_ejercicio_controlador("store");

			$ejercicio=mainModel::limpiar_cadena($_POST['ejercicio_ejercicio_reg']);
			$activo=mainModel::limpiar_cadena($_POST['ejercicio_activo_reg']);

			$datos_ejercicio_reg=["Ejercicio"=>$ejercicio,
				"Activo"=>$activo];

			$agregar_ejercicio = ejercicioModelo::agregar_ejercicio_modelo($datos_ejercicio_reg);


			if($agregar_ejercicio->rowCount() == 1) {
				$alerta=["Alerta"=>"limpiar",
					"Titulo"=>"Ejercicio creado",
					"Texto"=>"Los datos del ejercicio han sido creados con éxito",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el ejercicio",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar ejercicios ---------*/
		public function paginador_ejercicio_controlador($pagina, $registros, $privilegio, $url, $campo_orden, $orden, $busqueda) {
			$pagina=mainModel::limpiar_cadena($pagina);
			$registros=mainModel::limpiar_cadena($registros);
			$privilegio=mainModel::limpiar_cadena($privilegio);
			$url=mainModel::limpiar_cadena($url);
			$url=SERVERURL.$url."/";
			$campo_orden=mainModel::limpiar_cadena($campo_orden);
			$orden=mainModel::limpiar_cadena($orden);
			$busqueda=mainModel::limpiar_cadena($busqueda);
			
			$campo_orden = ($campo_orden != "") ? $campo_orden : "ejercicio";
			$orden = ($orden != "") ? $orden : "DESC";
			
			$pagina = (isset($pagina) && $pagina > 0) ? (int) $pagina : 1;
			$inicio = ($pagina > 0) ? (($pagina*$registros)-$registros) : 0;
			
			if(isset($busqueda) && $busqueda != "") {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM ejercicios WHERE (ejercicio LIKE '%$busqueda%') ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM ejercicios ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
			}
			
			$conexion = mainModel::conectar();
			$datos = $conexion->query($consulta);
			$datos = $datos->fetchAll();
			
			$total = $conexion->query("SELECT FOUND_ROWS()");
			$total = (int) $total->fetchColumn();

			$Npaginas = ceil($total/$registros);

			/* se procesan los datos para adaptar la salida */
			$listado = array();
			$contador = $inicio+1;
			foreach($datos as $rows) {
				/* se readaptan los campos */
				$listado[] = array(
					"contador" => $contador, 
					"ejercicio" => $rows['ejercicio'], 
					//"activo" => (($rows['activo'] == 1) ? 'Sí' : 'No')
					"activo" => '<label class="switch-light switch-material" id="btn_activo_'.$rows['ejercicio'].'">'.
									'<input type="checkbox"'.(($rows["activo"] == 1) ? " checked" : "").' id="check_'.$rows['ejercicio'].'" onclick="cambiar_ejercicio_activo(\''.$rows['ejercicio'].'\',\''.mainModel::encryption($rows['ejercicio']).'\')">'.
									'<span class="alert alert-light">'.
									'<span>No</span>'.
									'<span>S&iacute;</span>'.
									'<a class="btn btn-success"></a>'.
									'</span>'.
								'</label>');
				$contador++;
			}

			/* estructura para la composición de la tabla */
			$configTabla = ["nom_tabla" => "ejercicio",
				"privilegio" => $privilegio,
				"url" => $url,
				"campo_orden" => $campo_orden,
				"orden" => $orden,
				"busqueda" => $busqueda,
				"pagina" => $pagina,
				"registros" => $registros,
				"inicio" => $inicio,
				"total" => $total,
				"num_paginas" => $Npaginas,
				"campo_clave" => "ejercicio",

				"columnasDef" => [["#", "contador", "center", "5%", ""],
					["EJERCICIO", "ejercicio", "", "",  (($campo_orden == "ejercicio") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["ACTIVO", "activo", "", "25%",  (($campo_orden == "activo") ? (($orden == "asc") ? "desc" : "asc") : "asc")]],
				"datos" => $listado,
				"href_update" => "year-update",
				"ajax_delete" => "ejercicioAjax",
				"field_id_del" => "ejercicio_id_del"];
			return mainModel::composicion_tablas($configTabla);
		} /* Fin controlador */

		/*--------- Controlador eliminar ejercicio ---------*/
		public function eliminar_ejercicio_controlador() {
			$this->control_campos_ejercicio_controlador("delete");

			/* recibiendo id dEl ejercicio */
			$ejercicio = mainModel::decryption($_POST['ejercicio_id_del']);
			$ejercicio = mainModel::limpiar_cadena($ejercicio);
			
			$eliminar_ejercicio = ejercicioModelo::eliminar_ejercicio_modelo($ejercicio);
			
			if($eliminar_ejercicio->rowCount() == 1) {
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Ejercicio eliminado",
					"Texto"=>"El ejercicio ha sido eliminado del sistema satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido eliminar el ejercicio, por favor inténtelo de nuevo",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador datos dEl ejercicio ---------*/
		public function datos_ejercicio_controlador($tipo, $ejercicio) {
			$tipo = mainModel::limpiar_cadena($tipo);
			
			$ejercicio = mainModel::decryption($ejercicio);
			$ejercicio = mainModel::limpiar_cadena($ejercicio);
			
			return ejercicioModelo::datos_ejercicio_modelo($tipo, $ejercicio);
		} /* Fin controlador */

		/*--------- Controlador actualizar ejercicio ---------*/
		public function actualizar_ejercicio_controlador() {
			$this->control_campos_ejercicio_controlador("update");

			// Recibiendo el id
			$ejercicio_id = mainModel::decryption($_POST['ejercicio_id_up']);
			$ejercicio_id = mainModel::limpiar_cadena($ejercicio_id);
			
			$ejercicio=mainModel::limpiar_cadena($_POST['ejercicio_ejercicio_up']);
			$activo=mainModel::limpiar_cadena($_POST['ejercicio_activo_up']);

			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_ejercicio_up=["Ejercicio"=>$ejercicio,
				"Activo"=>$activo];

			if(ejercicioModelo::actualizar_ejercicio_modelo($datos_ejercicio_up)){
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Ejercicio actualizado",
					"Texto"=>"Los datos del ejercicio han sido actualizados con éxito",
					"Tipo"=>"success"];
			}else{
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar el ejercicio",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador ejercicio activo ---------*/
		public function ejercicio_activo_controlador() {
			$ejercicio_activo = ejercicioModelo::ejercicio_activo_modelo()->fetch();
			return $ejercicio_activo['ejercicio'];
		} /* Fin controlador */
	}