<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'stockModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'stockModelo.php');
	}

	class stockControlador extends stockModelo {

		/*--------- Controlador control campos stock ---------*/
		public function control_campos_stock_controlador( $operacion) {
			switch($operacion) {
				case 'store': {
					$fecha = mainModel::limpiar_cadena( $_POST['stock_fecha_reg']);
					$observaciones = mainModel::limpiar_cadena( $_POST['stock_observaciones_reg']);
				}; break;

				case 'update': {
					$id = mainModel::decryption( $_POST['stock_id_up']);
					$id = mainModel::limpiar_cadena( $id);
					$fecha = mainModel::limpiar_cadena( $_POST['stock_fecha_up']);
					$observaciones = mainModel::limpiar_cadena( $_POST['stock_observaciones_up']);
				}; break;

				case 'delete': {
					$id = mainModel::decryption( $_POST['stock_id_del']);
					$id = mainModel::limpiar_cadena( $id);
				}; break;

				default: {
					$alerta = [
						"Alerta" => "simple",
						"Titulo" => "Ocurrió un error inesperado",
						"Texto" => "Operación no válida",
						"Tipo" => "error"];
					echo json_encode( $alerta);
					exit();
				}; break;
			}

			/* comprobando el stock en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_stock = mainModel::ejecutar_consulta_simple("SELECT * FROM stocks WHERE id='$id'");
				if($check_stock->rowCount() <= 0) {
					$alerta = [
						"Alerta" => "simple",
						"Titulo" => "Ocurrió un error inesperado",
						"Texto" => "No se ha encontrado el stock en el sistema",
						"Tipo" => "error"];
					echo json_encode( $alerta);
					exit();
				} else {
					$campos = $check_stock->fetch();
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
				if(session_status() == PHP_SESSION_NONE) {
					session_start(['name'=>APP_NAME]);
				}
				// Comprobando que se haya seleccionado un proveedor
				if(empty($_SESSION['datos_proveedor'])) {
					$alerta = [
						"Alerta" => "simple",
						"Titulo" => "Ocurrió un error inesperado",
						"Texto" => "No se ha seleccionado ningún proveedor para realizar la entrada de stock",
						"Tipo" => "error"];
					echo json_encode( $alerta);
					exit();
				}

				// Comprobando que se hayan agregado productos
				if($_SESSION['stock_productos'] == 0) {
					$alerta = [
						"Alerta" => "simple",
						"Titulo" => "Ocurrió un error inesperado",
						"Texto" => "No se ha seleccionado ningún producto para realizar la entrada de stock",
						"Tipo" => "error"];
					echo json_encode( $alerta);
					exit();
				}
			}

			/*== Verificando integridad de los datos ==*/
			if($operacion == 'store' || $operacion == 'update') {
				if(mainModel::verificar_fecha( $fecha)) {
					$alerta = [
						"Alerta" => "simple",
						"Titulo" => "Ocurrió un error inesperado",
						"Texto" => "El campo Fecha no coincide con el formato solicitado (DD/MM/AAAA)",
						"Tipo" => "error"];
					echo json_encode( $alerta);
					exit();
				}
/*
				if( $observaciones != "") {
					if(mainModel::verificar_datos( "[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}", $observaciones)) {
						$alerta = [
							"Alerta" => "simple",
							"Titulo" => "Ocurrió un error inesperado",
							"Texto" => "El campo OBSERVACIÓN no coincide con el formato solicitado",
							"Tipo" => "error"];
						echo json_encode( $alerta);
						exit();
					}
				}
*/
			}

		}

		/*--------- Controlador buscar proveedor stock ---------*/
		public function buscar_proveedor_stock_controlador() {
			// Recuperar el texto
			$proveedor = mainModel::limpiar_cadena( $_POST['buscar_proveedor']);

			// comprobar texto
			if($proveedor == "") {
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
					    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
					    Debe introducir el CIF, Contacto o Nombre
					</p>
				 </div>';
				exit();
			}

			// seleccionado proveedores en la bd
			$datos_proveedor = mainModel::ejecutar_consulta_simple( "SELECT * FROM proveedores WHERE proveedor LIKE '%$proveedor%' OR contacto LIKE '%$proveedor%' OR nif LIKE '%$proveedor%' ORDER BY proveedor ASC");

			if( $datos_proveedor->rowCount() >= 1) {
				$datos_proveedor = $datos_proveedor->fetchAll();

				$tabla = '<div class="table-responsive"><table class="table table-hover table-bordered table-sm"><tbody>';
				foreach($datos_proveedor as $rows) {
					$tabla .= '<tr class="text-center">
								 <td class="text-left">' . $rows['nif'] . ' - ' . $rows['proveedor'] . '</td>
								 <td>
									<button type="button" class="btn btn-primary" onclick="agregar_proveedor(' . $rows['id'] . ')"><i class="fas fa-user-plus"></i></button>
								 </td>
							  </tr>';
				}
				$tabla .= '</tbody></table></div>';
				return $tabla;
			} else {
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
					    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
					    No hemos encontrado ningún proveedor en el sistema que coincida con <strong>' . $proveedor . '</strong>
					</p>
				 </div>';
				exit();
			}
		} /* Fin controlador */

		/*--------- Controlador agregar proveedor stock ---------*/
		public function agregar_proveedor_stock_controlador( $id = NULL) {
			// Recuperar el id
			if($id == NULL) {
				$id = mainModel::limpiar_cadena( $_POST['id_agregar_proveedor']);
			}

			// Comprobando el proveedor en la bd
			$check_supplier = mainModel::ejecutar_consulta_simple( "SELECT * FROM proveedores WHERE id='$id'");

			if($check_supplier->rowCount() <= 0) {
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No se ha encontrado el proveedor en el sistema",
					"Tipo" => "error"];
				echo json_encode( $alerta);
				exit();
			} else {
				$campos = $check_supplier->fetch();
			}

			// Iniciando la sesión
			session_start(['name'=>APP_NAME]);
			
			// Recuperar los datos generales del stock
			$fecha_stock = mainModel::limpiar_cadena($_POST['fecha_stock']);
			$observaciones_stock = $_POST['observaciones_stock'];

			$_SESSION['datos_stock'] = [
				'fecha_stock' => $fecha_stock,
				'observaciones_stock' => $observaciones_stock];

			if(empty($_SESSION['datos_proveedor'])) {
				$_SESSION['datos_proveedor'] = [
					"ID" => $campos['id'],
					"proveedor" => $campos['proveedor'],
					"contacto" => $campos['contacto'],
					"NIF" => $campos['nif'],];

				$alerta = [
					"Alerta" => "recargar",
					"Titulo" => "Proveedor agregado",
					"Texto" => "El proveedor se agregó para la entrada de stock",
					"Tipo" => "success"];
				echo json_encode( $alerta);
			} else {
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No se ha podido agregar el proveedor",
					"Tipo" => "error"];
				echo json_encode( $alerta);
				exit();
			}
		} /* Fin controlador */

		/*--------- Controlador eliminar proveedor stock ---------*/
		public function eliminar_proveedor_stock_controlador() {
			// Iniciando la sesión
			session_start(['name'=>APP_NAME]);
			unset( $_SESSION['datos_proveedor']);
			
			// Recuperar los datos generales del stock
			$fecha_stock = mainModel::limpiar_cadena($_POST['fecha_stock']);
			$observaciones_stock = $_POST['observaciones_stock'];

			$_SESSION['datos_stock'] = [
				'fecha_stock' => $fecha_stock,
				'observaciones_stock' => $observaciones_stock];

			if(empty($_SESSION['datos_proveedor'])) {
				$alerta = [
					"Alerta" => "recargar",
					"Titulo" => "Proveedor quitado",
					"Texto" => "Los datos del proveedor se han quitado satisfactoriamente",
					"Tipo" => "error"];
			} else {
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No se ha podido quitar los datos del proveedor",
					"Tipo" => "error"];
			}
			echo json_encode( $alerta);
		} /* Fin controlador */

		/*--------- Controlador eliminar proveedor stock en actualizacion ---------*/
		public function eliminar_proveedor_update_stock_controlador() {
			// Iniciando la sesión
			session_start(['name'=>APP_NAME]);
			unset( $_SESSION['datos_proveedor']);
			
			// Recuperar los datos generales del stock
			$fecha_stock = mainModel::limpiar_cadena($_POST['fecha_stock']);
			$observaciones_stock = $_POST['observaciones_stock'];

			$_SESSION['datos_stock'] = [
				'fecha_stock' => $fecha_stock,
				'observaciones_stock' => $observaciones_stock];

			if(empty($_SESSION['datos_proveedor'])) {
				$alerta = [
					"Alerta" => "limpiar_form",
					"Titulo" => "Proveedor quitado",
					"Texto" => "Los datos del proveedor se han quitado satisfactoriamente",
					"Tipo" => "error",
					"ClassForm" => "FormProveedor"];

				$_SESSION['proveedor_eliminado'] = "1";
			} else {
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No se ha podido quitar los datos del proveedor",
					"Tipo" => "error"];
			}
			echo json_encode( $alerta);
		} /* Fin controlador */

		/*--------- Controlador buscar producto stock ---------*/
		public function buscar_producto_stock_controlador() {
			// Recuperar el texto
			$producto = mainModel::limpiar_cadena( $_POST['buscar_producto']);

			// comprobar texto
			if( $producto == "") {
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
					    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
					    Debe introducir el Código o Nombre del producto
					</p>
				 </div>';
				exit();
			}

			// seleccionado productos en la bd
			$datos_producto = mainModel::ejecutar_consulta_simple( "SELECT * FROM productos WHERE (producto LIKE '%$producto%' OR codigo LIKE '%$producto%') AND (baja = 0) ORDER BY producto ASC");

			if($datos_producto->rowCount() >= 1) {
				$datos_producto = $datos_producto->fetchAll();

				$tabla = '<div class="table-responsive"><table class="table table-hover table-bordered table-sm"><tbody>';
				foreach($datos_producto as $rows) {
					$tabla .= '<tr class="text-center">
								 <td class="text-left">' . $rows['codigo'] . ' - ' . $rows['producto'] . '</td>
								 <td>
									<button type="button" class="btn btn-primary" onclick="modal_agregar_producto(' . $rows['id'] . ')"><i class="fas fa-box-open"></i></button>
								 </td>
							  </tr>';
				}
				$tabla .= '</tbody></table></div>';
				return $tabla;
			} else {
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
					    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
					    No hemos encontrado ningún producto en el sistema que coincida con <strong>' . $producto . '</strong>
					</p>
				 </div>';
				exit();
			}
		} /* Fin controlador */

		/*--------- Controlador agregar producto stock ---------*/
		public function agregar_producto_stock_controlador($id = NULL, $cantidad = "") {
			// Recuperar el id del producto
			if($id == NULL) {
				$id = mainModel::limpiar_cadena($_POST['id_agregar_producto']);
			}

			// Comprobando el producto en la bd
			$check_product = mainModel::ejecutar_consulta_simple( "SELECT * FROM productos WHERE id='$id' AND baja=0");
			if( $check_product->rowCount() <= 0) {
				$alerta = ["Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No se ha encontrado el producto en el sistema. Asegúrese que no esté de baja",
					"Tipo" => "error"];
				echo json_encode( $alerta);
				exit();
			} else {
				$campos = $check_product->fetch();
			}

			// Recuperando detalle del producto
			if( $cantidad == "") {
				$cantidad = mainModel::limpiar_cadena( $_POST['detalle_cantidad']);
			}

			// Comprobar campos vacios
			if( $cantidad == "") {
				$alerta = ["Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No se han rellenado todos los campos que son obligatorios",
					"Tipo" => "error"];
				echo json_encode( $alerta);
				exit();
			}

			// Verificando integridad de los datos
			$cantidad = mainModel::formatear_numero_a_sql( $cantidad);
			if(mainModel::verificar_datos( "[+-]?([0-9]+[.])?[0-9]+", $cantidad)) {
				$alerta = ["Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "El campo CANTIDAD no coincide con el formato solicitado (numérico con 2 decimales)",
					"Tipo" => "error"];
				echo json_encode( $alerta);
				exit();
			}
			
			$this->agregar_producto_sesion_stock_controlador($id, $campos['id'], $campos['codigo'], $campos['producto'], $cantidad);
		} /* Fin controlador */

		/*--------- Controlador eliminar producto stock ---------*/
		public function eliminar_producto_stock_controlador() {
			// Recuperar el id del producto
			$id = mainModel::limpiar_cadena( $_POST['id_eliminar_producto']);
			
			$this->eliminar_producto_sesion_stock_controlador($id, 'store');
		} /* Fin controlador */

		/*--------- Controlador eliminar producto stock en actualizacion ---------*/
		public function eliminar_producto_update_stock_controlador() {
			// Recuperar el id del producto
			$id = mainModel::limpiar_cadena( $_POST['id_eliminar_producto_up']);

			$this->eliminar_producto_sesion_stock_controlador($id, 'update');
		} /* Fin controlador */

		/*--------- Controlador datos stock ---------*/
		public function datos_stock_controlador($tipo, $id) {
			$tipo = mainModel::limpiar_cadena( $tipo);

			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);

			return stockModelo::datos_stock_modelo($tipo, $id);
		} /* Fin controlador */

		/*--------- Controlador agregar stock ---------*/
		public function agregar_stock_controlador() {
			// Iniciando la sesión
			session_start(['name'=>APP_NAME]);

			$this->control_campos_stock_controlador( "store");

			// Recibiendo datos del formulario
			$fecha = mainModel::limpiar_cadena( $_POST['stock_fecha_reg']);
			$observaciones = mainModel::limpiar_cadena( $_POST['stock_observaciones_reg']);

			// Generando código de stock
			//$correlativo = mainModel::ejecutar_consulta_simple("SELECT id FROM stocks");
			//$correlativo = ($correlativo->rowCount())+1;
			//$codigo = mainModel::generar_codigo_aleatorio("ST",7,date('Y').$correlativo);

			$datos_stock_reg = [
				"Proveedor_ID" => $_SESSION['datos_proveedor']['ID'],
				"Fecha" => $fecha,
				"Observaciones" => $observaciones];

			// Agregar stock
			$id_nuevo_stock = NULL;
			$agregar_stock = stockModelo::agregar_stock_modelo( $datos_stock_reg);

			if($agregar_stock == false) {
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No se ha podido crear la entrada de stock",
					"Tipo" => "error"];
				echo json_encode( $alerta);
				exit();
			} else {
				$id_nuevo_stock = $agregar_stock;
			}

			// Agregar detalle de stock
			$errores_detalle = 0;
			foreach($_SESSION['datos_productos'] as $regProducto) {
				$datos_detalle_reg = ["Stock_ID" => $id_nuevo_stock,
					"Producto_ID" => $regProducto["ID"],
					"Orden" => $regProducto["orden"],
					"Cantidad" => $regProducto["cantidad"]];

				$agregar_detalle = stockModelo::agregar_stock_detalle_modelo( $datos_detalle_reg);

				if( $agregar_detalle->rowCount() != 1) {
					$errores_detalle = 1;
					break;
				}
			}

			if( $errores_detalle == 0) {
				unset($_SESSION['datos_stock']);
				unset($_SESSION['datos_proveedor']);
				unset($_SESSION['datos_productos']);
				unset($_SESSION['stock_productos']);
				$alerta = [
					"Alerta" => "recargar",
					"Titulo" => "Stock creado",
					"Texto" => "La entrada de stock ha sido creada en el sistema",
					"Tipo" => "success"];
			} else {
				// Se eliminan los datos que hayan podido crearse
				stockModelo::eliminar_stock_modelo($id_nuevo_stock, "StockDetalle");
				stockModelo::eliminar_stock_modelo($id_nuevo_stock, "Stock");
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No se ha podido crear el detalle de la entrada de stock",
					"Tipo" => "error"];
			}
			echo json_encode( $alerta);
		} /* Fin controlador */

		/*--------- Controlador actualizar stock ---------*/
		public function actualizar_stock_controlador() {
			// Iniciando la sesión
			session_start(['name'=>APP_NAME]);

			$this->control_campos_stock_controlador( "update");

			/* recibiendo id del stock */
			$id = mainModel::decryption( $_POST['stock_id_up']);
			$id = mainModel::limpiar_cadena( $id);

			// Recibiendo datos del formulario
			$fecha = mainModel::limpiar_cadena( $_POST['stock_fecha_up']);
			$observaciones = mainModel::limpiar_cadena( $_POST['stock_observaciones_up']);

			// Actualizar detalle de stock
			$errores_detalle = 0;

			// Primero, se elimina el detalle existente
			// Comprobando y eliminar detalle
			$check_detalle = mainModel::ejecutar_consulta_simple( "SELECT stock_id FROM stocks_detalle WHERE stock_id='$id'");
			$check_detalle = $check_detalle->rowCount();
			if( $check_detalle > 0) {
				$eliminar_detalles = stockModelo::eliminar_stock_modelo( $id, "StockDetalle");
				if($eliminar_detalles->rowCount() != $check_detalle) {
					$alerta = [
						"Alerta" => "simple",
						"Titulo" => "Ocurrió un error inesperado",
						"Texto" => "No se ha podido actualizar la entrada de stock, por favor inténtelo de nuevo",
						"Tipo" => "error"];
					echo json_encode( $alerta);
					exit();
				}
			}

			$cont = 1;
			foreach($_SESSION['datos_productos'] as $regProducto) {
				$datos_detalle_up = [
					"Stock_ID" => $id,
					"Producto_ID" => $regProducto["ID"],
					"Orden" => $regProducto["orden"],
					"Cantidad" => $regProducto["cantidad"]];

				$agregar_detalle = stockModelo::agregar_stock_detalle_modelo($datos_detalle_up);

				if($agregar_detalle->rowCount() != 1) {
					$errores_detalle = 1;
					break;
				}
				$cont++;
			}

			if($errores_detalle != 0) {
				// Se eliminan los datos que hayan podido crearse
				//stockModelo::eliminar_stock_modelo($id_nuevo_stock, "StockDetalle");
				//stockModelo::eliminar_stock_modelo($id_nuevo_stock, "Stock");
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No se ha podido crear el detalle de la entrada de stock",
					"Tipo" => "error"];
				echo json_encode( $alerta);
				exit();
			}

			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_stock_up = [
				"Proveedor_ID" => $_SESSION['datos_proveedor']['ID'],
				"Fecha" => $fecha,
				"Observaciones" => $observaciones];

			if(stockModelo::actualizar_stock_modelo($datos_stock_up)) {
				unset($_SESSION['datos_stock']);
				//unset($_SESSION['datos_proveedor']);
				unset( $_SESSION['datos_productos']);
				unset( $_SESSION['stock_productos']);
				unset($_SESSION['producto_eliminado']);
				$alerta = [
					"Alerta" => "recargar",
					"Titulo" => "Stock actualizado",
					"Texto" => "La entrada de stock ha sido actualizada en el sistema",
					"Tipo" => "success"];
			} else {
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No se ha podido actualizar la entrada de stock",
					"Tipo" => "error"];
			}
			echo json_encode( $alerta);
		} /* Fin controlador */

		/*--------- Controlador eliminar stock ---------*/
		public function eliminar_stock_controlador() {
			$this->control_campos_stock_controlador( "delete");

			/* recibiendo id del stock */
			$id = mainModel::decryption( $_POST['stock_id_del']);
			$id = mainModel::limpiar_cadena( $id);

			// Comprobando y eliminar detalle
			$check_detalle = mainModel::ejecutar_consulta_simple("SELECT stock_id FROM stocks_detalle WHERE stock_id='$id'");
			$check_detalle = $check_detalle->rowCount();
			if($check_detalle > 0) {
				$eliminar_detalles = stockModelo::eliminar_stock_modelo($id, "StockDetalle");
				if( $eliminar_detalles->rowCount() != $check_detalle) {
					$alerta = [
						"Alerta" => "simple",
						"Titulo" => "Ocurrió un error inesperado",
						"Texto" => "No se ha podido eliminar la entrada de stock, por favor inténtelo de nuevo",
						"Tipo" => "error"];
					echo json_encode( $alerta);
					exit();
				}
			}
			$eliminar_stock = stockModelo::eliminar_stock_modelo($id, "Stock");

			if($eliminar_stock->rowCount() == 1) {
				$alerta = [
					"Alerta" => "recargar",
					"Titulo" => "Stock eliminado",
					"Texto" => "La entrada de stock ha sido eliminada del sistema satisfactoriamente",
					"Tipo" => "success"];
			} else {
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No se ha podido eliminar la entrada de stock, por favor inténtelo de nuevo",
					"Tipo" => "error"];
			}
			echo json_encode( $alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar stock ---------*/
		public function paginador_stock_controlador($pagina, $registros, $privilegio, $url, $campo_orden, $orden, $busqueda, $fecha_inicio, $fecha_fin) {
			$pagina = mainModel::limpiar_cadena( $pagina);
			$registros = mainModel::limpiar_cadena( $registros);
			$privilegio = mainModel::limpiar_cadena( $privilegio);
			$url = mainModel::limpiar_cadena( $url);
			$url = SERVERURL . $url . "/";
			$campo_orden = mainModel::limpiar_cadena( $campo_orden);
			$orden = mainModel::limpiar_cadena( $orden);
			$busqueda = mainModel::limpiar_cadena( $busqueda);
			$fecha_inicio = mainModel::limpiar_cadena( $fecha_inicio);
			$fecha_fin = mainModel::limpiar_cadena( $fecha_fin);

			$campo_orden = ( $campo_orden != "") ? $campo_orden : "fecha";
			$orden = ( $orden != "") ? $orden : "DESC";

			$pagina = (isset( $pagina) && $pagina > 0) ? ( int)$pagina : 1;
			$inicio = ( $pagina > 0) ? ( ( $pagina * $registros) - $registros) : 0;

			$cadena_busqueda = "";
			if(isset( $busqueda) && $busqueda != "") {
				$cadena_busqueda = "(proveedor LIKE '%$busqueda%')";
			}
			if(isset( $fecha_inicio) && $fecha_inicio != "") {
				$cadena_busqueda .= ( $cadena_busqueda != "") ? " AND " : "";
				$cadena_busqueda .= "(fecha >= '$fecha_inicio')";
			}
			if(isset( $fecha_fin) && $fecha_fin != "") {
				$cadena_busqueda .= ( $cadena_busqueda != "") ? " AND " : "";
				$cadena_busqueda .= "(fecha <= '$fecha_fin')";
			}
			if( $cadena_busqueda != "") {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM listado_stocks WHERE " . $cadena_busqueda . " ORDER BY " . $campo_orden . " " . $orden . " LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM listado_stocks ORDER BY " . $campo_orden . " " . $orden . " LIMIT $inicio, $registros";
			}

			$conexion = mainModel::conectar();
			$datos = $conexion->query( $consulta);
			$datos = $datos->fetchAll();

			$total = $conexion->query( "SELECT FOUND_ROWS()");
			$total = ( int)$total->fetchColumn();

			$Npaginas = ceil( $total / $registros);

			/* se procesan los datos para adaptar la salida */
			$listado = array();
			$contador = $inicio + 1;
			foreach($datos as $rows) {
				/* se readaptan los campos */
				$listado[] = array(
					"contador" => $contador,
					"id" => $rows['id'],
					"fecha" => date( "d/m/Y", strtotime( $rows['fecha'])),
					"proveedor" => $rows['proveedor']);
				$contador++;
			}

			/* estructura para la composición de la tabla */
			$configTabla = [
				"nom_tabla" => "stock",
				"privilegio" => $privilegio,
				"url" => $url,
				"campo_orden" => $campo_orden,
				"orden" => $orden,
				"busqueda" => $busqueda,
				"fecha_inicio" => $fecha_inicio,
				"fecha_fin" => $fecha_fin,
				"pagina" => $pagina,
				"registros" => $registros,
				"inicio" => $inicio,
				"total" => $total,
				"num_paginas" => $Npaginas,
				"campo_clave" => "id",

				"columnasDef" => [
					["#", "contador", "center", "10%", ""],
					["FECHA", "fecha", "center", "15%", ( ( $campo_orden == "fecha") ? ( ( $orden == "asc") ? "desc" : "asc") : "asc")],
					["PROVEEDOR", "proveedor", "left", "", ( ( $campo_orden == "proveedor") ? ( ( $orden == "asc") ? "desc" : "asc") : "asc")]],
				"datos" => $listado,
				"href_update" => "stock-update",
				"ajax_delete" => "stockAjax",
				"field_id_del" => "stock_id_del"];
			return mainModel::composicion_tablas( $configTabla);
		} /* Fin controlador */
		
		/*--------- Controlador agregar producto sesion stock ---------*/
		public static function agregar_producto_sesion_stock_controlador($id, $producto_id, $codigo, $producto, $cantidad) {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			
			if(empty($_SESSION['datos_productos'])) {
				$_SESSION['datos_productos'] = array();
			}
			$orden_producto = (isset($_SESSION['datos_productos'])) ? (count($_SESSION['datos_productos'])+1) : 1;
			$_SESSION['datos_productos'][count($_SESSION['datos_productos'])] = [
				"id_stock_producto" => count($_SESSION['datos_productos']),
				"ID" => $producto_id,
				"codigo" => $codigo,
				"producto" => $producto,
				"orden" => $orden_producto,
				"cantidad" => number_format($cantidad,2,'.','')
				];
			
			// Recuperar los datos generales del stock
			$fecha_stock = mainModel::limpiar_cadena($_POST['fecha_stock']);
			$observaciones_stock = $_POST['observaciones_stock'];

			$_SESSION['datos_stock'] = [
				'fecha_stock' => $fecha_stock,
				'observaciones_stock' => $observaciones_stock];

			$alerta=[
				"Alerta"=>"recargar",
				"Titulo"=>"Producto agregado",
				"Texto"=>"El producto se agregó al albarán",
				"Tipo"=>"success"];
			echo json_encode($alerta);
		}
		
		/*--------- Controlador eliminar producto sesion stock ---------*/
		public static function eliminar_producto_sesion_stock_controlador($id, $operacion) {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);

			$del_ok = 0;
			for($i=0; $i<count($_SESSION['datos_productos']); $i++) {
				if($_SESSION['datos_productos'][$i]['id_stock_producto'] == $id) {
					unset($_SESSION['datos_productos'][$i]);

					$del_ok = 1;
				}
			}
			
			// Recuperar los datos generales del stock
			$fecha_stock = mainModel::limpiar_cadena($_POST['fecha_stock']);
			$observaciones_stock = $_POST['observaciones_stock'];

			$_SESSION['datos_stock'] = [
				'fecha_stock' => $fecha_stock,
				'observaciones_stock' => $observaciones_stock];
			
			if($del_ok == 1) {
				$_SESSION['datos_productos'] = array_values($_SESSION['datos_productos']);
				// Se actualiza el orden de los productos restantes
				if(count($_SESSION['datos_productos']) > 0) {
					for($i=0; $i<count($_SESSION['datos_productos']); $i++) {
						$_SESSION['datos_productos'][$i]['id_stock_producto'] = $i;
						$_SESSION['datos_productos'][$i]['orden'] = $i+1;
					}
				} else {
					unset($_SESSION['datos_productos']);
				}
				
				if($operacion == 'update') {
					$_SESSION['producto_eliminado'] = "1";
				}

				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Producto quitado",
					"Texto"=>"Los datos del producto se han quitado satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido quitar los datos del producto",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		}

		/*--------- Controlador agregar observaciones stock ---------*/
		public function agregar_observaciones_stock_controlador($id = NULL) {
			// Recuperar el id
			if($id == NULL) {
				$id = mainModel::limpiar_cadena($_POST['id_agregar_observaciones']);
			}

			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			
			// Recuperar los datos generales del stock
			$fecha_stock = mainModel::limpiar_cadena($_POST['fecha_stock']);
			$observaciones_stock = $_POST['observaciones_stock'];

			$_SESSION['datos_stock'] = [
				'fecha_stock' => $fecha_stock,
				'observaciones_stock' => $observaciones_stock];

			$alerta=[
				"Alerta"=>"recargar",
				"Titulo"=>"Observaciones actualizadas",
				"Texto"=>"Se actualizaron correctamente las observaciones del stock",
				"Tipo"=>"success"];
			echo json_encode($alerta);
		} /* Fin controlador */

	}