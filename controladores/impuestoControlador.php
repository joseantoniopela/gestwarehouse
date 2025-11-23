<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'impuestoModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'impuestoModelo.php');
	}

	class impuestoControlador extends impuestoModelo {

		/*--------- Controlador control campos impuesto ---------*/
		public function control_campos_impuesto_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$impuesto=mainModel::limpiar_cadena($_POST['impuesto_impuesto_reg']);
					$impuesto=mainModel::formatear_numero_a_sql($impuesto);
					$descripcion=mainModel::limpiar_cadena($_POST['impuesto_descripcion_reg']);
				}; break;

				case 'update': {
					$id = mainModel::decryption($_POST['impuesto_id_up']);
					$id = mainModel::limpiar_cadena($id);
					$impuesto=mainModel::limpiar_cadena($_POST['impuesto_impuesto_up']);
					$impuesto=mainModel::formatear_numero_a_sql($impuesto);
					$descripcion=mainModel::limpiar_cadena($_POST['impuesto_descripcion_up']);
				}; break;

				case 'delete': {
					$id = mainModel::decryption($_POST['impuesto_id_del']);
					$id = mainModel::limpiar_cadena($id);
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

			/* comprobando el impuesto en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_impuesto = mainModel::ejecutar_consulta_simple("SELECT * FROM tipos_iva WHERE id='$id'");
				if($check_impuesto->rowCount() <= 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha encontrado el impuesto en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_impuesto->fetch();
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
				if($impuesto==""){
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
				if(mainModel::verificar_datos("[-?\d+(?:.\d+)]{1,5}",$impuesto)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo IMPUESTO no coincide con el formato solicitado (numérico con 2 decimales)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando impuesto ==*/
			if($operacion == 'store' || ($operacion == 'update' && $impuesto != $campos['tipo'])) {
				$check_tax=mainModel::ejecutar_consulta_simple("SELECT tipo FROM tipos_iva WHERE tipo='$impuesto'");
				if($check_tax->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El impuesto introducido ya se encuentra registrado en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
			
			/*== Comprobando dependencias de otras tablas ==*/
			if($operacion == 'delete') {
/*				$check_product = mainModel::ejecutar_consulta_simple("SELECT id FROM productos WHERE familia_id='$id' LIMIT 1");
				if($check_product->rowCount() <= 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"La familia está asociada a algún producto y no puede eliminarse del sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}*/
			}
		}

		/*--------- Controlador agregar impuesto ---------*/
		public function agregar_impuesto_controlador(){
			$this->control_campos_impuesto_controlador("store");

			$impuesto=mainModel::limpiar_cadena($_POST['impuesto_impuesto_reg']);
			$impuesto=mainModel::formatear_numero_a_sql($impuesto);
			$descripcion=mainModel::limpiar_cadena($_POST['impuesto_descripcion_reg']);

			$datos_impuesto_reg=["Tipo"=>$impuesto,
				"Descripcion"=>$descripcion];

			$agregar_impuesto=impuestoModelo::agregar_impuesto_modelo($datos_impuesto_reg);

			if($agregar_impuesto->rowCount() == 1) {
				$alerta=["Alerta"=>"limpiar",
					"Titulo"=>"Impuesto creado",
					"Texto"=>"Los datos del impuesto han sido creados con éxito",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el impuesto",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar impuestos ---------*/
		public function paginador_impuesto_controlador($pagina, $registros, $privilegio, $url, $campo_orden, $orden, $busqueda) {
			$pagina=mainModel::limpiar_cadena($pagina);
			$registros=mainModel::limpiar_cadena($registros);
			$privilegio=mainModel::limpiar_cadena($privilegio);
			$url=mainModel::limpiar_cadena($url);
			$url=SERVERURL.$url."/";
			$campo_orden=mainModel::limpiar_cadena($campo_orden);
			$orden=mainModel::limpiar_cadena($orden);
			$busqueda=mainModel::limpiar_cadena($busqueda);
			
			$campo_orden = ($campo_orden != "") ? $campo_orden : "cliente";
			$orden = ($orden != "") ? $orden : "ASC";
			
			$pagina = (isset($pagina) && $pagina > 0) ? (int) $pagina : 1;
			$inicio = ($pagina > 0) ? (($pagina*$registros)-$registros) : 0;
			
			if(isset($busqueda) && $busqueda != "") {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM tipos_iva WHERE (tipo LIKE '%$busqueda%' OR descripcion LIKE '%$busqueda%') ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM tipos_iva ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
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
					"id" => $rows['id'],
					"tipo" => $rows['tipo'].'%', 
					"descripcion" => $rows['descripcion']);
				$contador++;
			}
			
			/* estructura para la composición de la tabla */
			$configTabla = ["nom_tabla" => "impuesto",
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
				"campo_clave" => "id",

				"columnasDef" => [["#", "contador", "center", "10%", ""],
					["IMPUESTO", "tipo", "center", "15%", (($campo_orden == "tipo") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["DESCRIPCION", "descripcion", "left", "",  (($campo_orden == "descripcion") ? (($orden == "asc") ? "desc" : "asc") : "asc")]],
				"datos" => $listado,
				"href_update" => "tax-update",
				"ajax_delete" => "impuestoAjax",
				"field_id_del" => "impuesto_id_del"];
			return mainModel::composicion_tablas($configTabla);
		} /* Fin controlador */

		/*--------- Controlador eliminar impuesto ---------*/
		public function eliminar_impuesto_controlador() {
			$this->control_campos_impuesto_controlador("delete");

			/* recibiendo id del impuesto */
			$id = mainModel::decryption($_POST['impuesto_id_del']);
			$id = mainModel::limpiar_cadena($id);

			$eliminar_impuesto = impuestoModelo::eliminar_impuesto_modelo($id);
			
			if($eliminar_impuesto->rowCount() == 1) {
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Impuesto eliminado",
					"Texto"=>"El impuesto ha sido eliminado del sistema satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido eliminar el impuesto, por favor inténtelo de nuevo",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador datos del impuesto ---------*/
		public function datos_impuesto_controlador($tipo, $id) {
			$tipo = mainModel::limpiar_cadena($tipo);
			
			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);
			
			return impuestoModelo::datos_impuesto_modelo($tipo, $id);
		} /* Fin controlador */

		/*--------- Controlador actualizar impuesto ---------*/
		public function actualizar_impuesto_controlador() {
			$this->control_campos_impuesto_controlador("update");

			// Recibiendo el id
			$id = mainModel::decryption($_POST['impuesto_id_up']);
			$id = mainModel::limpiar_cadena($id);
			
			$impuesto=mainModel::limpiar_cadena($_POST['impuesto_impuesto_up']);
			$impuesto=mainModel::formatear_numero_a_sql($impuesto);
			$descripcion=mainModel::limpiar_cadena($_POST['impuesto_descripcion_up']);

			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_impuesto_up=["ID"=>$id,
				"Tipo"=>$impuesto,
				"Descripcion"=>$descripcion];

			if(impuestoModelo::actualizar_impuesto_modelo($datos_impuesto_up)){
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Impuesto actualizado",
					"Texto"=>"Los datos del impuesto han sido actualizados con éxito",
					"Tipo"=>"success"];
			}else{
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar el impuesto",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

	}