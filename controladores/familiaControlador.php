<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'familiaModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'familiaModelo.php');
	}

	class familiaControlador extends familiaModelo {

		/*--------- Controlador control campos familia ---------*/
		public function control_campos_familia_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$familia=mainModel::limpiar_cadena($_POST['familia_familia_reg']);
					$descripcion=mainModel::limpiar_cadena($_POST['familia_descripcion_reg']);
				}; break;

				case 'update': {
					$id = mainModel::decryption($_POST['familia_id_up']);
					$id = mainModel::limpiar_cadena($id);
					$familia=mainModel::limpiar_cadena($_POST['familia_familia_up']);
					$descripcion=mainModel::limpiar_cadena($_POST['familia_descripcion_up']);
				}; break;

				case 'delete': {
					$id = mainModel::decryption($_POST['familia_id_del']);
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

			/* comprobando la familia en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_family = mainModel::ejecutar_consulta_simple("SELECT * FROM familias WHERE id='$id'");
				if($check_family->rowCount() <= 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha encontrado la familia en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_family->fetch();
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
				if($familia==""){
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
				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}",$familia)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo FAMILIA no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando familia ==*/
			if($operacion == 'store' || ($operacion == 'update' && strtoupper($familia) != strtoupper($campos['familia']))) {
				$check_family=mainModel::ejecutar_consulta_simple("SELECT familia FROM familias WHERE familia='$familia'");
				if($check_family->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"La FAMILIA introducida ya se encuentra registrada en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
			
			/*== Comprobando dependencias de otras tablas ==*/
			if($operacion == 'delete') {
				$check_family = mainModel::ejecutar_consulta_simple("SELECT id FROM productos WHERE familia_id='$id' LIMIT 1");
				if($check_family->rowCount() > 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"La familia está asociada a algún producto y no puede eliminarse del sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
		}

		/*--------- Controlador agregar familia ---------*/
		public function agregar_familia_controlador(){
			$this->control_campos_familia_controlador("store");

			$familia=mainModel::limpiar_cadena($_POST['familia_familia_reg']);
			$descripcion=mainModel::limpiar_cadena($_POST['familia_descripcion_reg']);

			$datos_familia_reg=["Familia"=>$familia,
				"Descripcion"=>$descripcion];

			$agregar_familia=familiaModelo::agregar_familia_modelo($datos_familia_reg);

			if($agregar_familia->rowCount()==1){
				$alerta=["Alerta"=>"limpiar",
					"Titulo"=>"Familia creada",
					"Texto"=>"Los datos de la familia han sido creados con éxito",
					"Tipo"=>"success"];
			}else{
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear la familia",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar familias ---------*/
		public function paginador_familia_controlador($pagina, $registros, $privilegio, $url, $campo_orden, $orden, $busqueda) {
			$pagina=mainModel::limpiar_cadena($pagina);
			$registros=mainModel::limpiar_cadena($registros);
			$privilegio=mainModel::limpiar_cadena($privilegio);
			$url=mainModel::limpiar_cadena($url);
			$url=SERVERURL.$url."/";
			$campo_orden=mainModel::limpiar_cadena($campo_orden);
			$orden=mainModel::limpiar_cadena($orden);
			$busqueda=mainModel::limpiar_cadena($busqueda);
			
			$campo_orden = ($campo_orden != "") ? $campo_orden : "familia";
			$orden = ($orden != "") ? $orden : "ASC";
			
			$pagina = (isset($pagina) && $pagina > 0) ? (int) $pagina : 1;
			$inicio = ($pagina > 0) ? (($pagina*$registros)-$registros) : 0;
			
			if(isset($busqueda) && $busqueda != "") {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM familias WHERE (familia LIKE '%$busqueda%' OR descripcion LIKE '%$busqueda%') ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM familias ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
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
					"familia" => $rows['familia']);
				$contador++;
			}
			
			/* estructura para la composición de la tabla */
			$configTabla = ["nom_tabla" => "familia",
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
					["FAMILIA", "familia", "left", "",  (($campo_orden == "familia") ? (($orden == "asc") ? "desc" : "asc") : "asc")]],
				"datos" => $listado,
				"href_update" => "family-update",
				"ajax_delete" => "familiaAjax",
				"field_id_del" => "familia_id_del"];
			return mainModel::composicion_tablas($configTabla);
		} /* Fin controlador */

		/*--------- Controlador eliminar familia ---------*/
		public function eliminar_familia_controlador() {
			$this->control_campos_familia_controlador("delete");

			/* recibiendo id dla familia */
			$id = mainModel::decryption($_POST['familia_id_del']);
			$id = mainModel::limpiar_cadena($id);
			
			$eliminar_familia = familiaModelo::eliminar_familia_modelo($id);
			
			if($eliminar_familia->rowCount() == 1) {
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Familia eliminada",
					"Texto"=>"La familia ha sido eliminada del sistema satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido eliminar la familia, por favor inténtelo de nuevo",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador datos dla familia ---------*/
		public function datos_familia_controlador($tipo, $id) {
			$tipo = mainModel::limpiar_cadena($tipo);
			
			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);
			
			return familiaModelo::datos_familia_modelo($tipo, $id);
		} /* Fin controlador */

		/*--------- Controlador actualizar familia ---------*/
		public function actualizar_familia_controlador() {
			$this->control_campos_familia_controlador("update");

			// Recibiendo el id
			$id = mainModel::decryption($_POST['familia_id_up']);
			$id = mainModel::limpiar_cadena($id);
			
			$familia=mainModel::limpiar_cadena($_POST['familia_familia_up']);
			$descripcion=mainModel::limpiar_cadena($_POST['familia_descripcion_up']);

			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_familia_up=["ID"=>$id,
				"Familia"=>$familia,
				"Descripcion"=>$descripcion];

			if(familiaModelo::actualizar_familia_modelo($datos_familia_up)){
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Familia actualizada",
					"Texto"=>"Los datos de la familia han sido actualizados con éxito",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar la familia",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */
		
		public function ver_productos_familia_controlador($familia_id = '') {
			// Recibiendo el id
			if($familia_id == '') {
			$familia_id = $_POST['producto_familia_id'];
			}
			$familia_id = mainModel::decryption($familia_id);
			$familia_id = mainModel::limpiar_cadena($familia_id);
			
			// Se obtienen los productos asociados a la familia
			if($familia_id != '') {
				$datos_producto = mainModel::ejecutar_consulta_simple( "SELECT * FROM productos WHERE familia_id = '$familia_id' ORDER BY producto ASC");

				if( $datos_producto->rowCount() >= 1) {
					$datos_producto = $datos_producto->fetchAll();

					$tabla = '';
					$tabla .= '<table class="table table-dark table-sm" width="100%">';
					$tabla .= '<thead>';
					$tabla .= '<tr class="text-center roboto-medium">';
					$tabla .= '<th width="10%">#</th>';
					$tabla .= '<th width="15%">CÓDIGO</th>';
					$tabla .= '<th width="75%">PRODUCTO</th>';
					$tabla .= '</tr>';
					$tabla .= '</thead>';
					$tabla .= '</table>';
					$tabla .= '<div class="table-responsive tabla-scroll-productos">';
					$tabla .= '<table class="table table-dark table-sm" width="100%">';
					$tabla .= '<tbody>';
					$cont = 1;
					foreach ($datos_producto as $rows) {
						$tabla .= '<tr class="text-center">';
						$tabla .= '<td width="10%">' . $cont . '</td>';
						$tabla .= '<td width="15%" class="text-left">' . $rows['codigo'] . '</td>';
						$tabla .= '<td width="75%" class="text-left">' . $rows['producto'] . '</td>';
						$tabla .= '</tr>';
						$cont++;
					}
					$tabla .= '</tbody>';
					$tabla .= '</table>';
					$tabla .= '</div>';
					return $tabla;
				}
			}

			return '<div class="alert alert-warning" role="alert">
				<p class="text-center mb-0">
				    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
				    No hemos encontrado ningún producto en el sistema para esta familia
				</p>
			 </div>';
		}

	}