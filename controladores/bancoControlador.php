<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'bancoModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'bancoModelo.php');
	}

	class bancoControlador extends bancoModelo {

		/*--------- Controlador control campos banco ---------*/
		public function control_campos_banco_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$banco=mainModel::limpiar_cadena($_POST['banco_banco_reg']);
					$iban=mainModel::limpiar_cadena($_POST['banco_iban_reg']);
				}; break;

				case 'update': {
					$id = mainModel::decryption($_POST['banco_id_up']);
					$id = mainModel::limpiar_cadena($id);
					$banco=mainModel::limpiar_cadena($_POST['banco_banco_up']);
					$iban=mainModel::limpiar_cadena($_POST['banco_iban_up']);
				}; break;

				case 'delete': {
					$id = mainModel::decryption($_POST['banco_id_del']);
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

			/* comprobando el banco en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_banco = mainModel::ejecutar_consulta_simple("SELECT * FROM bancos WHERE id='$id'");
				if($check_banco->rowCount() <= 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha encontrado la forma de pago en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_banco->fetch();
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
				if($banco==""){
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
				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}",$banco)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo FORMA DE PAGO no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

/*
			if($operacion == 'store' || $operacion == 'update') {
				if(mainModel::verificar_datos("([a-zA-Z]{2})\s*\t*(\d{2})\s*\t*(\d{4})\s*\t*(\d{4})\s*\t*(\d{2})\s*\t*(\d{10}){1,24}",$iban)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo IBAN no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 24 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
*/
			/*== Comprobando iban ==*/
/*
			if($operacion == 'store' || ($operacion == 'update' && $iban != $campos['iban'])) {
				$check_iban=mainModel::ejecutar_consulta_simple("SELECT iban FROM bancos WHERE iban='$iban'");
				if($check_iban->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El IBAN introducido ya se encuentra registrado en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
*/
			
			/*== Comprobando dependencias de otras tablas ==*/
			if($operacion == 'delete') {
				$check_bank = mainModel::ejecutar_consulta_simple("SELECT id FROM facturas WHERE banco_id='$id' LIMIT 1");
				if($check_bank->rowCount() > 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"La forma de pago está asociada a alguna factura y no puede eliminarse del sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
		} /* Fin controlador */


		/*--------- Controlador agregar banco ---------*/
		public function agregar_banco_controlador() {
			$this->control_campos_banco_controlador("store");

			$banco=mainModel::limpiar_cadena($_POST['banco_banco_reg']);
			$iban=mainModel::limpiar_cadena($_POST['banco_iban_reg']);

			$datos_banco_reg=["Banco"=>$banco,
				"IBAN"=>$iban];

			$agregar_banco=bancoModelo::agregar_banco_modelo($datos_banco_reg);


			if($agregar_banco->rowCount()==1){
				$alerta=["Alerta"=>"limpiar",
					"Titulo"=>"Forma de pago creada",
					"Texto"=>"Los datos de la forma de pago han sido creados con éxito",
					"Tipo"=>"success"];
			}else{
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear la forma de pago",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar bancos ---------*/
		public function paginador_banco_controlador($pagina, $registros, $privilegio, $url, $campo_orden, $orden, $busqueda) {
			$pagina=mainModel::limpiar_cadena($pagina);
			$registros=mainModel::limpiar_cadena($registros);
			$privilegio=mainModel::limpiar_cadena($privilegio);
			$url=mainModel::limpiar_cadena($url);
			$url=SERVERURL.$url."/";
			$campo_orden=mainModel::limpiar_cadena($campo_orden);
			$orden=mainModel::limpiar_cadena($orden);
			$busqueda=mainModel::limpiar_cadena($busqueda);
			
			$campo_orden = ($campo_orden != "") ? $campo_orden : "banco";
			$orden = ($orden != "") ? $orden : "ASC";
			
			$pagina = (isset($pagina) && $pagina > 0) ? (int) $pagina : 1;
			$inicio = ($pagina > 0) ? (($pagina*$registros)-$registros) : 0;
			
			if(isset($busqueda) && $busqueda != "") {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM bancos WHERE (banco LIKE '%$busqueda%' OR iban LIKE '%$busqueda%') ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM bancos ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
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
					"banco" => $rows['banco'],
					"iban" => $rows['iban']);
				$contador++;
			}
			
			/* estructura para la composición de la tabla */
			$configTabla = ["nom_tabla" => "banco",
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
					["BANCO", "banco", "left", "",  (($campo_orden == "banco") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["IBAN", "iban", "left", "20%",  (($campo_orden == "iban") ? (($orden == "asc") ? "desc" : "asc") : "asc")]],
				"datos" => $listado,
				"href_update" => "bank-update",
				"ajax_delete" => "bancoAjax",
				"field_id_del" => "banco_id_del"];
			return mainModel::composicion_tablas($configTabla);
		} /* Fin controlador */

		/*--------- Controlador eliminar banco ---------*/
		public function eliminar_banco_controlador() {
			$this->control_campos_banco_controlador("delete");

			/* recibiendo id del banco */
			$id = mainModel::decryption($_POST['banco_id_del']);
			$id = mainModel::limpiar_cadena($id);
			
			$eliminar_banco = bancoModelo::eliminar_banco_modelo($id);
			
			if($eliminar_banco->rowCount() == 1) {
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Banco eliminado",
					"Texto"=>"La forma de pago ha sido eliminada del sistema satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido eliminar la forma de pago, por favor inténtelo de nuevo",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador datos del banco ---------*/
		public function datos_banco_controlador($tipo, $id) {
			$tipo = mainModel::limpiar_cadena($tipo);
			
			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);
			
			return bancoModelo::datos_banco_modelo($tipo, $id);
		} /* Fin controlador */

		/*--------- Controlador actualizar banco ---------*/
		public function actualizar_banco_controlador() {
			$this->control_campos_banco_controlador("update");

			// Recibiendo el id
			$id = mainModel::decryption($_POST['banco_id_up']);
			$id = mainModel::limpiar_cadena($id);
			
			$banco=mainModel::limpiar_cadena($_POST['banco_banco_up']);
			$iban=mainModel::limpiar_cadena($_POST['banco_iban_up']);

			if(!mainModel::privilegio_actualizar_vistas_controlador()) {
				exit();
			}

			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_banco_up=["ID"=>$id,
				"Banco"=>$banco,
				"IBAN"=>$iban];

			if(bancoModelo::actualizar_banco_modelo($datos_banco_up)){
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Banco actualizado",
					"Texto"=>"Los datos de la forma de pago han sido actualizados con éxito",
					"Tipo"=>"success"];
			}else{
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar la forma de pago",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

	}