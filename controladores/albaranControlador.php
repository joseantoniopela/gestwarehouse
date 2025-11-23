<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'albaranModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'albaranModelo.php');
	}

	class albaranControlador extends albaranModelo {

		/*--------- Controlador control campos albaran ---------*/
		public function control_campos_albaran_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$ejercicio=mainModel::limpiar_cadena($_POST['albaran_ejercicio_reg']);
					$num_albaran=mainModel::limpiar_cadena($_POST['albaran_num_albaran_reg']);
					$fecha=mainModel::limpiar_cadena($_POST['albaran_fecha_reg']);
					$observaciones=mainModel::limpiar_cadena($_POST['albaran_observaciones_reg']);
				}; break;

				case 'update': {
					$id = mainModel::decryption($_POST['albaran_id_up']);
					$id = mainModel::limpiar_cadena($id);
					$ejercicio=mainModel::limpiar_cadena($_POST['albaran_ejercicio_up']);
					$num_albaran=mainModel::limpiar_cadena($_POST['albaran_num_albaran_up']);
					$fecha=mainModel::limpiar_cadena($_POST['albaran_fecha_up']);
					$observaciones=mainModel::limpiar_cadena($_POST['albaran_observaciones_up']);
				}; break;

				case 'delete': {
					$id = mainModel::decryption($_POST['albaran_id_del']);
					$id = mainModel::limpiar_cadena($id);
				}; break;
					
				default: {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"Operación no válida",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}; break;
			}

			/* comprobando el albaran en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_albaran = mainModel::ejecutar_consulta_simple("SELECT * FROM albaranes WHERE id='$id'");
				if($check_albaran->rowCount() <= 0) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha encontrado el albarán en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_albaran->fetch();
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
				if($num_albaran=="" || $fecha==""){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se han rellenado todos los campos que son obligatorios",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if(session_status() == PHP_SESSION_NONE) {
					session_start(['name' => APP_NAME]);
				}
				// Comprobando que se haya seleccionado un cliente
				if(empty($_SESSION['datos_cliente'])) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha seleccionado ningún cliente para realizar el albarán",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				// Comprobando que se hayan agregado productos
				if(empty($_SESSION['datos_productos'])) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha seleccionado ningún producto para realizar el albarán",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Verificando integridad de los datos ==*/
			if($operacion == 'store' || $operacion == 'update') {
				if($num_albaran != "") {
					if(mainModel::verificar_datos("[0-9]{1,4}\-[0-9]{4}",$num_albaran)){
						$alerta=[
							"Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo Nº DE ALBARÁN no coincide con el formato solicitado (Serie/Nº Albarán)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
					// Extraemos num_serie y num_albaran
					$num_serie = explode("-",$num_albaran)[0];
					$num_albaran = explode("-",$num_albaran)[1];
				}

				if(mainModel::verificar_fecha($fecha)){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo Fecha no coincide con el formato solicitado (DD/MM/AAAA)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
/*
				if($observaciones != "") {
					if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}",$observaciones)){
						$alerta=[
							"Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo OBSERVACIÓN no coincide con el formato solicitado",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}
*/
			}

			/*== Comprobando num_albaran ==*/
			if($operacion == 'store' || ($operacion == 'update' && $num_serie != $campos['num_serie'] && $num_albaran != $campos['num_albaran'])) {
				if($num_albaran != '0') {
					$check_num_albaran=mainModel::ejecutar_consulta_simple("SELECT num_serie, num_albaran FROM albaranes WHERE ejercicio='$ejercicio' AND num_serie='$num_serie' AND num_albaran='$num_albaran'");
					if($check_num_albaran->rowCount()>0){
						$alerta=[
							"Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El número de albarán introducido ya se encuentra registrado en el sistema",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}
			}

			/*== Comprobando dependencias de otras tablas ==*/
			if($operacion == 'delete') {
				/*== Comprobando producto ==*/
				$check_albaran=mainModel::ejecutar_consulta_simple("SELECT albaran_id FROM facturas_detalle WHERE albaran_id='$id' LIMIT 1");
				if($check_albaran->rowCount()>0){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El albarán está asignado a alguna factura y no puede eliminarse del sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
		}

		/*--------- Controlador buscar cliente albaran ---------*/
		public function buscar_cliente_albaran_controlador() {
			// Recuperar el texto
			$cliente = mainModel::limpiar_cadena($_POST['buscar_cliente']);
			
			// comprobar texto
			if($cliente == "") {
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
					    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
					    Debe introducir el CIF, Código, Contacto o Nombre
					</p>
				 </div>';
				exit();
			}
			
			// seleccionado clientes en la bd
			$datos_cliente = mainModel::ejecutar_consulta_simple("SELECT * FROM clientes WHERE cliente LIKE '%$cliente%' OR contacto LIKE '%$cliente%' OR codigo LIKE '%$cliente%' OR nif LIKE '%$cliente%' ORDER BY cliente ASC");
			
			if($datos_cliente->rowCount() >= 1) {
				$datos_cliente = $datos_cliente->fetchAll();
				
				$tabla = '<div class="table-responsive"><table class="table table-hover table-bordered table-sm"><tbody>';
				foreach ($datos_cliente as $rows) {
					$tabla .= '<tr class="text-center">
                                    <td class="text-left">'.$rows['codigo'].' - '.$rows['cliente'].' ('.$rows['nif'].')</td>
                                    <td>
                                        <button type="button" class="btn btn-primary" onclick="agregar_cliente('.$rows['id'].')"><i class="fas fa-user-plus"></i></button>
                                    </td>
                                </tr>';
				}
				$tabla .= '</tbody></table></div>';
				return $tabla;
			} else {
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
					    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
					    No hemos encontrado ningún cliente en el sistema que coincida con <strong>'.$cliente.'</strong>
					</p>
				 </div>';
				exit();
			}	
		} /* Fin controlador */
		
		/*--------- Controlador agregar cliente albaran ---------*/
		public function agregar_cliente_albaran_controlador($id = NULL) {
			// Recuperar el id
			if($id == NULL) {
				$id = mainModel::limpiar_cadena($_POST['id_agregar_cliente']);
			}
			
			// Comprobando el cliente en la bd
			$check_client = mainModel::ejecutar_consulta_simple("SELECT * FROM clientes WHERE id='$id'");
			
			if($check_client->rowCount() <= 0) {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha encontrado el cliente en el sistema",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			} else {
				$campos = $check_client->fetch();
			}

			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			
			// Recuperar los datos generales del albaran
			$num_albaran = mainModel::limpiar_cadena($_POST['num_albaran']);
			$fecha_albaran = mainModel::limpiar_cadena($_POST['fecha_albaran']);
			$observaciones_albaran = $_POST['observaciones_albaran'];

			$_SESSION['datos_albaran'] = [
				'num_albaran' => $num_albaran,
				'fecha_albaran' => $fecha_albaran,
				'observaciones_albaran' => $observaciones_albaran
			];
			
			if(empty($_SESSION['datos_cliente'])) {
				$_SESSION['datos_cliente'] = [
					"ID" => $campos['id'],
					"codigo" => $campos['codigo'],
					"cliente" => $campos['cliente'],
					"contacto" => $campos['contacto'],
					"NIF" => $campos['nif'],];

				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Cliente agregado",
					"Texto"=>"El cliente se agregó al albarán",
					"Tipo"=>"success"];
				echo json_encode($alerta);
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido agregar el cliente",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}
		} /* Fin controlador */

		/*--------- Controlador eliminar cliente albaran ---------*/
		public function eliminar_cliente_albaran_controlador() {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			unset($_SESSION['datos_cliente']);
			
			// Recuperar los datos generales del albaran
			$num_albaran = mainModel::limpiar_cadena($_POST['num_albaran']);
			$fecha_albaran = mainModel::limpiar_cadena($_POST['fecha_albaran']);
			$observaciones_albaran = $_POST['observaciones_albaran'];

			$_SESSION['datos_albaran'] = [
				'num_albaran' => $num_albaran,
				'fecha_albaran' => $fecha_albaran,
				'observaciones_albaran' => $observaciones_albaran
			];
			
			if(empty($_SESSION['datos_cliente'])) {
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Cliente quitado",
					"Texto"=>"Los datos del cliente se han quitado satisfactoriamente",
					"Tipo"=>"error"];
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido quitar los datos del cliente",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador eliminar cliente albaran en actualizacion ---------*/
		public function eliminar_cliente_update_albaran_controlador() {
			$albaran_id = mainModel::limpiar_cadena($_POST['id_albaran_eliminar_cliente_up']);
			
			// Se comprueba si el albarán ya está asociado a una factura.
			// Si está asociado a una factura, no se puede cambiar el cliente.
			$check_albaran = mainModel::ejecutar_consulta_simple("SELECT factura_id FROM albaranes WHERE id='$albaran_id'");
			if($check_albaran->rowCount() > 0) {
				$check_albaran = $check_albaran->fetch();
				if($check_albaran['factura_id'] != 0) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se puede quitar el cliente porque el albarán ya está asociado a una factura",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			unset($_SESSION['datos_cliente']);
			
			// Recuperar los datos generales del albaran
			$num_albaran = mainModel::limpiar_cadena($_POST['num_albaran']);
			$fecha_albaran = mainModel::limpiar_cadena($_POST['fecha_albaran']);
			$observaciones_albaran = $_POST['observaciones_albaran'];

			$_SESSION['datos_albaran'] = [
				'num_albaran' => $num_albaran,
				'fecha_albaran' => $fecha_albaran,
				'observaciones_albaran' => $observaciones_albaran
			];
			
			if(empty($_SESSION['datos_cliente'])) {
				$alerta=[
					"Alerta"=>"limpiar_form",
					"Titulo"=>"Cliente quitado",
					"Texto"=>"Los datos del cliente se han quitado satisfactoriamente",
					"Tipo"=>"error",
					"ClassForm"=>"Formcliente"];
				
				$_SESSION['cliente_eliminado'] = "1";
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido quitar los datos del cliente",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador buscar producto albaran ---------*/
		public function buscar_producto_albaran_controlador() {
			// Recuperar el texto
			$producto = mainModel::limpiar_cadena($_POST['buscar_producto']);
			
			// comprobar texto
			if($producto == "") {
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
					    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
					    Debe introducir el Código o Nombre del producto
					</p>
				 </div>';
				exit();
			}
			
			// seleccionado productos en la bd
			$datos_producto = mainModel::ejecutar_consulta_simple("SELECT * FROM productos WHERE (producto LIKE '%$producto%' OR codigo LIKE '%$producto%') AND (baja = 0) ORDER BY producto ASC");
			
			if($datos_producto->rowCount() >= 1) {
				$datos_producto = $datos_producto->fetchAll();
				
				$tabla = '<div class="table-responsive"><table class="table table-hover table-bordered table-sm"><tbody>';
				foreach ($datos_producto as $rows) {
					$precio_producto = $rows['precio'];// * (1+($rows['iva_compra']/100));
					$tabla .= '<tr class="text-center">
                                    <td class="text-left">'.$rows['codigo'].' - '.$rows['producto'].' ('.number_format($precio_producto,2,',','.').'€) + IVA'.'</td>
                                    <td>
                                        <button type="button" class="btn btn-primary" onclick="modal_agregar_producto('.$rows['id'].',\''.number_format($rows['precio'],2,',','.').'\',\''.number_format($rows['iva_compra'],2,',','.').'\')"><i class="fas fa-box-open"></i></button>
                                    </td>
                                </tr>';
				}
				$tabla .= '</tbody></table></div>';
				return $tabla;
			} else {
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
					    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
					    No hemos encontrado ningún producto en el sistema que coincida con <strong>'.$producto.'</strong>
					</p>
				 </div>';
				exit();
			}	
		 } /* Fin controlador */
		
		/*--------- Controlador agregar producto albaran ---------*/
		public function agregar_producto_albaran_controlador($id = NULL, $cantidad = "", $precio = "", $iva = "") {
			// Recuperar el id del producto
			if($id == NULL) {
				$id = mainModel::limpiar_cadena($_POST['id_agregar_producto']);
			}

			// Comprobando el producto en la bd
			$check_product = mainModel::ejecutar_consulta_simple("SELECT * FROM productos WHERE id='$id' AND baja=0");
			if($check_product->rowCount() <= 0) {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha encontrado el producto en el sistema. Asegúrese que no esté de baja",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			} else {
				$campos = $check_product->fetch();
			}
			
			// Recuperando detalle del producto
			if($cantidad == "") {
				$cantidad = mainModel::limpiar_cadena($_POST['detalle_cantidad']);
			}
			
			if($precio == "") {
				$precio = mainModel::limpiar_cadena($_POST['detalle_precio']);
			}
			
			if($iva == "") {
				$iva = mainModel::limpiar_cadena($_POST['detalle_iva']);
			}
			
			// Comprobar campos vacios
			if($cantidad=="" || $precio=="" || $iva=="") {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se han rellenado todos los campos que son obligatorios",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}

			$cantidad=mainModel::formatear_numero_a_sql($cantidad);
			$precio=mainModel::formatear_numero_a_sql($precio);
			$iva=mainModel::formatear_numero_a_sql($iva);

			// Verificando integridad de los datos
			if(mainModel::verificar_datos("[+-]?([0-9]+[.])?[0-9]+",$cantidad)){
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El campo CANTIDAD no coincide con el formato solicitado (numérico con 2 decimales)",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}

			if(mainModel::verificar_datos("[+-]?([0-9]+[.])?[0-9]+",$precio)){
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El campo PRECIO no coincide con el formato solicitado (numérico con 2 decimales)".$precio,
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}

			if(mainModel::verificar_datos("(\d{1,3})+(.\d{2})?",$iva)){
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El campo IVA no coincide con el formato solicitado (numérico con 2 decimales)".$iva,
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}
			
			$this->agregar_producto_sesion_albaran_controlador($id, $campos['id'], $campos['codigo'], $campos['producto'], $cantidad, $precio, $iva);
		} /* Fin controlador */

		/*--------- Controlador eliminar producto albaran ---------*/
		public function eliminar_producto_albaran_controlador() {
			// Recuperar el id del producto
			$id = mainModel::limpiar_cadena($_POST['id_eliminar_producto']);
			
			$this->eliminar_producto_sesion_albaran_controlador($id, 'store');
		} /* Fin controlador */

		/*--------- Controlador eliminar producto albaran en actualizacion ---------*/
		public function eliminar_producto_update_albaran_controlador() {
			$factura_id = mainModel::limpiar_cadena($_POST['id_factura_eliminar_producto_up']);
			
			// Se comprueba si el albarán ya está asociado a una factura cobrada.
			// Si está asociado a una factura cobrada, no se puede quitar el producto.
			if($factura_id != 0) {
				$check_albaran = mainModel::ejecutar_consulta_simple("SELECT estado FROM facturas WHERE id='$factura_id'")->fetch();
				if($check_albaran['estado'] != 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se puede quitar el producto porque el albarán ya está asociado a una factura cobrada",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			// Recuperar el id del producto
			$id = mainModel::limpiar_cadena($_POST['id_eliminar_producto_up']);

			$this->eliminar_producto_sesion_albaran_controlador($id, 'update');
		} /* Fin controlador */
		
		/*--------- Controlador datos albaran ---------*/
		public function datos_albaran_controlador($tipo, $id) {
			$tipo = mainModel::limpiar_cadena($tipo);
			
			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);
			
			return albaranModelo::datos_albaran_modelo($tipo, $id);
		} /* Fin controlador */

		/*--------- Controlador agregar albaran ---------*/
		public function agregar_albaran_controlador() {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);

			$this->control_campos_albaran_controlador("store");
			
			// Recibiendo datos del formulario
			$ejercicio=mainModel::limpiar_cadena($_POST['albaran_ejercicio_reg']);
			$num_albaran=mainModel::limpiar_cadena($_POST['albaran_num_albaran_reg']);
			$num_serie=explode("-",$num_albaran)[0];
			$num_albaran=explode("-",$num_albaran)[1];
			$fecha=mainModel::limpiar_cadena($_POST['albaran_fecha_reg']);
			$observaciones=mainModel::limpiar_cadena($_POST['albaran_observaciones_reg']);
			
			// Generando código de albaran
			//$correlativo = mainModel::ejecutar_consulta_simple("SELECT id FROM albaranes");
			//$correlativo = ($correlativo->rowCount())+1;
			//$codigo = mainModel::generar_codigo_aleatorio("ST",7,date('Y').$correlativo);
			
			$datos_albaran_reg = [
				"Ejercicio"=>$ejercicio,
				"Num_Serie"=>$num_serie,
				"Num_Albaran"=>$num_albaran,
				"Num_Albaran2"=>albaranModelo::calcular_texto_4digitos($num_albaran),
				"Cliente_ID"=>$_SESSION['datos_cliente']['ID'],
				"Factura_ID"=>0,
				"Fecha"=>$fecha,
				"Observaciones"=>$observaciones];

			// Agregar albaran
			$id_nuevo_albaran = NULL;
			$agregar_albaran = albaranModelo::agregar_albaran_modelo($datos_albaran_reg);
			
			if($agregar_albaran == false) {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el albarán",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			} else {
				$id_nuevo_albaran = $agregar_albaran;
			}

			// Agregar detalle de albaran
			$errores_detalle = 0;
			foreach($_SESSION['datos_productos'] as $regProducto) {
				$datos_detalle_reg = [
					"Albaran_ID" => $id_nuevo_albaran,
					"Orden" => $regProducto["orden"],
					"Producto_ID" => $regProducto["ID"],
					"Cantidad" => $regProducto["cantidad"],
					"Precio" => $regProducto["precio"],
					"IVA" => $regProducto["iva"]];

				$agregar_detalle = albaranModelo::agregar_albaran_detalle_modelo($datos_detalle_reg);

				if($agregar_detalle->rowCount() != 1) {
					$errores_detalle = 1;
					break;
				}
			}
			
			if($errores_detalle == 0) {
				unset($_SESSION['datos_albaran']);
				unset($_SESSION['datos_productos']);
				unset($_SESSION['albaran_productos']);
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Albarán creado",
					"Texto"=>"El albarán ha sido creado en el sistema",
					"Tipo"=>"success"];
			} else {
				// Se eliminan los datos que hayan podido crearse
				albaranModelo::eliminar_albaran_modelo($id_nuevo_albaran, "AlbaranDetalle");
				albaranModelo::eliminar_albaran_modelo($id_nuevo_albaran, "Albaran");
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el detalle del albarán",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador actualizar albaran ---------*/
		public function actualizar_albaran_controlador() {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);

			$this->control_campos_albaran_controlador("update");

			/* recibiendo id del albaran */
			$id = mainModel::decryption($_POST['albaran_id_up']);
			$id = mainModel::limpiar_cadena($id);

			// Recibiendo datos del formulario
			$ejercicio=mainModel::limpiar_cadena($_POST['albaran_ejercicio_up']);
			$num_albaran=mainModel::limpiar_cadena($_POST['albaran_num_albaran_up']);
			$num_serie=explode("-",$num_albaran)[0];
			$num_albaran=explode("-",$num_albaran)[1];
			$fecha=mainModel::limpiar_cadena($_POST['albaran_fecha_up']);
			$factura_id=mainModel::limpiar_cadena($_POST['albaran_factura_id_up']);
			$factura_id = ($factura_id != "") ? $factura_id : 0;
			$observaciones=mainModel::limpiar_cadena($_POST['albaran_observaciones_up']);

			// Actualizar detalle de albaran
			$errores_detalle = 0;
			
			// Primero, se elimina el detalle existente
			// Comprobando y eliminar detalle
			$check_detalle = mainModel::ejecutar_consulta_simple("SELECT albaran_id FROM albaranes_detalle WHERE albaran_id='$id'");
			$check_detalle = $check_detalle->rowCount();
			if($check_detalle > 0) {
				$eliminar_detalles = albaranModelo::eliminar_albaran_modelo($id, "AlbaranDetalle");
				if($eliminar_detalles->rowCount() != $check_detalle) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha podido actualizar el albarán, por favor inténtelo de nuevo",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			$cont = 1;
			foreach($_SESSION['datos_productos'] as $regProducto) {
				$datos_detalle_up = [
					"Albaran_ID" => $id,
					"Orden" => $cont,
					"Producto_ID" => $regProducto["ID"],
					"Cantidad" => $regProducto["cantidad"],
					"Precio" => $regProducto["precio"],
					"IVA" => $regProducto["iva"]];

				$agregar_detalle = albaranModelo::agregar_albaran_detalle_modelo($datos_detalle_up);

				if($agregar_detalle->rowCount() != 1) {
					$errores_detalle = 1;
					break;
				}
				$cont++;
			}
			
			if($errores_detalle != 0) {
				// Se eliminan los datos que hayan podido crearse
				//albaranModelo::eliminar_albaran_modelo($id_nuevo_albaran, "AlbaranDetalle");
				//albaranModelo::eliminar_albaran_modelo($id_nuevo_albaran, "Albaran");
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar el detalle del albarán",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}
			
			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_albaran_up = [
				"Ejercicio"=>$ejercicio,
				"Num_Serie"=>$num_serie,
				"Num_Albaran"=>$num_albaran,
				"Num_Albaran2"=>albaranModelo::calcular_texto_4digitos($num_albaran),
				"Cliente_ID"=>$_SESSION['datos_cliente']['ID'],
				"Factura_ID"=>$factura_id,
				"Fecha"=>$fecha,
				"Observaciones"=>$observaciones,
				"ID"=>$id];

			if(albaranModelo::actualizar_albaran_modelo($datos_albaran_up)){
				unset($_SESSION['datos_albaran']);
				unset($_SESSION['datos_cliente']);
				unset($_SESSION['datos_productos']);
				unset($_SESSION['albaran_productos']);
				unset($_SESSION['cliente_eliminado']);
				unset($_SESSION['producto_eliminado']);
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Albarán actualizado",
					"Texto"=>"El albarán ha sido actualizado en el sistema",
					"Tipo"=>"success"];
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar el albarán",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador eliminar albaran ---------*/
		public function eliminar_albaran_controlador() {
			$this->control_campos_albaran_controlador("delete");

			/* recibiendo id del albaran */
			$id = mainModel::decryption($_POST['albaran_id_del']);
			$id = mainModel::limpiar_cadena($id);

			// Comprobando y eliminar detalle
			$check_detalle = mainModel::ejecutar_consulta_simple("SELECT albaran_id FROM albaranes_detalle WHERE albaran_id='$id'");
			$check_detalle = $check_detalle->rowCount();
			if($check_detalle > 0) {
				$eliminar_detalles = albaranModelo::eliminar_albaran_modelo($id, "AlbaranDetalle");
				if($eliminar_detalles->rowCount() != $check_detalle) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha podido eliminar el albarán, por favor inténtelo de nuevo",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
			$eliminar_albaran = albaranModelo::eliminar_albaran_modelo($id, "Albaran");
			
			if($eliminar_albaran->rowCount() == 1) {
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Albarán eliminado",
					"Texto"=>"El albarán ha sido eliminado del sistema satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido eliminar el albarán, por favor inténtelo de nuevo",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar albaran ---------*/
		public function paginador_albaran_controlador($pagina, $registros, $privilegio, $url, $campo_orden, $orden, $busqueda, $fecha_inicio, $fecha_fin, $ejercicio_busqueda) {
			$pagina=mainModel::limpiar_cadena($pagina);
			$registros=mainModel::limpiar_cadena($registros);
			$privilegio=mainModel::limpiar_cadena($privilegio);
			$url=mainModel::limpiar_cadena($url);
			$url=SERVERURL.$url."/";
			$campo_orden=mainModel::limpiar_cadena($campo_orden);
			$orden=mainModel::limpiar_cadena($orden);
			$busqueda=mainModel::limpiar_cadena($busqueda);
			$fecha_inicio=mainModel::limpiar_cadena($fecha_inicio);
			$fecha_fin=mainModel::limpiar_cadena($fecha_fin);
			$ejercicio_busqueda=mainModel::limpiar_cadena($ejercicio_busqueda);
			
			$campo_orden = ($campo_orden != "") ? $campo_orden : "cod-albaran";
			$orden = ($orden != "") ? $orden : "desc";
			
			$pagina = (isset($pagina) && $pagina > 0) ? (int) $pagina : 1;
			$inicio = ($pagina > 0) ? (($pagina*$registros)-$registros) : 0;


//			require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
//			$ins_ejercicio = new ejercicioControlador();
		
//			$cadena_busqueda = "ejercicio = ".$ins_ejercicio->ejercicio_activo_controlador();
			$cadena_busqueda = "";
			if(isset($ejercicio_busqueda) && $ejercicio_busqueda != "") {
				$cadena_busqueda .= "ejercicio = ".$ejercicio_busqueda;
			}
			if(isset($busqueda) && $busqueda != "") {
				$cadena_busqueda .= ($cadena_busqueda != "") ? " AND " : "";
				$cadena_busqueda .= "((cod_albaran LIKE '%$busqueda%') OR ";
				$cadena_busqueda .= "(cliente LIKE '%$busqueda%') OR ";
				$cadena_busqueda .= "(codigo LIKE '%$busqueda%'))";
			}
			if(isset($fecha_inicio) && $fecha_inicio != "") {
				$cadena_busqueda .= ($cadena_busqueda != "") ? " AND " : "";
				$cadena_busqueda .= "(fecha >= '$fecha_inicio')";
			}
			if(isset($fecha_fin) && $fecha_fin != "") {
				$cadena_busqueda .= ($cadena_busqueda != "") ? " AND " : "";
				$cadena_busqueda .= "(fecha <= '$fecha_fin')";
			}
			if($cadena_busqueda != "") {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM listado_albaranes WHERE ".$cadena_busqueda." ORDER BY ".str_replace("-","_",$campo_orden)." ".$orden." LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM listado_albaranes ORDER BY ".str_replace("-","_",$campo_orden)." ".$orden." LIMIT $inicio, $registros";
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
					"cod-albaran" => $rows['cod_albaran'],
					"fecha" => date("d/m/Y", strtotime($rows['fecha'])), 
					"codigo" => $rows['codigo'],
					"cliente" => $rows['cliente'],
					"num-factura" => $rows['num_factura'],
					"importe" => number_format($rows['importe'],2,',','.').'€');
				$contador++;
			}
			
			/* estructura para la composición de la tabla */
			$configTabla = [
				"nom_tabla" => "albaran",
				"privilegio" => $privilegio,
				"url" => $url,
				"campo_orden" => $campo_orden,
				"orden" => $orden,
				"busqueda" => $busqueda,
				"fecha_inicio" => $fecha_inicio,
				"fecha_fin" => $fecha_fin,
				"ejercicio_busqueda" => $ejercicio_busqueda,
				"pagina" => $pagina,
				"registros" => $registros,
				"inicio" => $inicio,
				"total" => $total,
				"num_paginas" => $Npaginas,
				"campo_clave" => "id",

				"columnasDef" => [
					["#", "contador", "center", "10%", ""],
					["Nº ALBARÁN", "cod-albaran", "left", "10%",  (($campo_orden == "cod-albaran") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["FECHA", "fecha", "center", "10%", (($campo_orden == "fecha") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["CODIGO", "codigo", "center", "10%",  (($campo_orden == "codigo") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["CLIENTE", "cliente", "left", "",  (($campo_orden == "cliente") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["FACTURA", "num-factura", "left", "10%",  (($campo_orden == "num-factura") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["IMPORTE (SIN IVA)", "importe", "right", "10%",  (($campo_orden == "importe") ? (($orden == "asc") ? "desc" : "asc") : "asc")]],
				"datos" => $listado,
				"href_update" => "delivery-update",
				"ajax_delete" => "albaranAjax",
				"field_id_del" => "albaran_id_del"];
			return mainModel::composicion_tablas($configTabla);
		} /* Fin controlador */

		/*--------- Controlador control campos albaran ---------*/
		public static function obtener_nuevo_num_albaran_controlador() {
			require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
			$ins_ejercicio = new ejercicioControlador();
			$ejercicio = $ins_ejercicio->ejercicio_activo_controlador();
			
			$datos_albaran = albaranModelo::datos_albaran_modelo("ultimo", $ejercicio);
			$campos = $datos_albaran->fetch();
			$num_serie = ($campos) ? $campos['num_serie'] : 1;
			$num_albaran = ($campos) ? intval($campos['num_albaran']) : 0;
			$num_albaran = ($num_albaran == 0) ? 1 : ($num_albaran + 1);
			// 31/10/2025
			// Se cambia el reseteo del número de albarán para que lo haga en el 9999
///			if($num_albaran > MAX_ALBARANES_SERIE) {
///				$num_serie++;
///				$num_albaran = 1;
///			}
			if($ejercicio >= 2025 && $num_serie >= 2) {
				if($num_albaran > 9999) {
					$num_serie++;
					$num_albaran = 1;
				}
			} else {
				if($num_albaran > MAX_ALBARANES_SERIE) {
					$num_serie++;
					$num_albaran = 1;
				}
			}
			
			return $num_serie.'-'.albaranModelo::calcular_texto_4digitos($num_albaran);
		} /* Fin controlador */
		
		/*--------- Controlador agregar producto sesion albaran ---------*/
		public static function agregar_producto_sesion_albaran_controlador($id, $producto_id, $codigo, $producto, $cantidad, $precio, $iva) {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			
			if(empty($_SESSION['datos_productos'])) {
				$_SESSION['datos_productos'] = array();
			}
			$orden_producto = (isset($_SESSION['datos_productos'])) ? (count($_SESSION['datos_productos'])+1) : 1;
			$_SESSION['datos_productos'][count($_SESSION['datos_productos'])] = [
				"id_albaran_producto" => count($_SESSION['datos_productos']),
				"ID" => $producto_id,
				"codigo" => $codigo,
				"producto" => $producto,
				"orden" => $orden_producto,
				"cantidad" => number_format($cantidad,2,'.',''),
				"precio" => number_format($precio,2,'.',''),
				"iva" => number_format($iva,2,'.','')
			];
			
			// Recuperar los datos generales del albaran
			$num_albaran = mainModel::limpiar_cadena($_POST['num_albaran']);
			$fecha_albaran = mainModel::limpiar_cadena($_POST['fecha_albaran']);
			$observaciones_albaran = $_POST['observaciones_albaran'];

			$_SESSION['datos_albaran'] = [
				'num_albaran' => $num_albaran,
				'fecha_albaran' => $fecha_albaran,
				'observaciones_albaran' => $observaciones_albaran];

			$alerta=[
				"Alerta"=>"recargar",
				"Titulo"=>"Producto agregado",
				"Texto"=>"El producto se agregó al albarán",
				"Tipo"=>"success"];
			echo json_encode($alerta);
		}
		
		/*--------- Controlador eliminar producto sesion albaran ---------*/
		public static function eliminar_producto_sesion_albaran_controlador($id, $operacion) {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);

			$del_ok = 0;
			for($i=0; $i<count($_SESSION['datos_productos']); $i++) {
				if($_SESSION['datos_productos'][$i]['id_albaran_producto'] == $id) {
					unset($_SESSION['datos_productos'][$i]);

					$del_ok = 1;
				}
			}
			
			// Recuperar los datos generales del albaran
			$num_albaran = mainModel::limpiar_cadena($_POST['num_albaran']);
			$fecha_albaran = mainModel::limpiar_cadena($_POST['fecha_albaran']);
			$observaciones_albaran = $_POST['observaciones_albaran'];

			$_SESSION['datos_albaran'] = [
				'num_albaran' => $num_albaran,
				'fecha_albaran' => $fecha_albaran,
				'observaciones_albaran' => $observaciones_albaran];
			
			if($del_ok == 1) {
				$_SESSION['datos_productos'] = array_values($_SESSION['datos_productos']);
				// Se actualiza el orden de los productos restantes
				if(count($_SESSION['datos_productos']) > 0) {
					for($i=0; $i<count($_SESSION['datos_productos']); $i++) {
						$_SESSION['datos_productos'][$i]['id_albaran_producto'] = $i;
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
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido quitar los datos del producto",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		}

		/*--------- Controlador agregar observaciones albaran ---------*/
		public function agregar_observaciones_albaran_controlador($id = NULL) {
			// Recuperar el id
			if($id == NULL) {
				$id = mainModel::limpiar_cadena($_POST['id_agregar_observaciones']);
			}

			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			
			// Recuperar los datos generales del albaran
			$num_albaran = mainModel::limpiar_cadena($_POST['num_albaran']);
			$fecha_albaran = mainModel::limpiar_cadena($_POST['fecha_albaran']);
			$observaciones_albaran = $_POST['observaciones_albaran'];

			$_SESSION['datos_albaran'] = [
				'num_albaran' => $num_albaran,
				'fecha_albaran' => $fecha_albaran,
				'observaciones_albaran' => $observaciones_albaran
			];
			
			$alerta=[
				"Alerta"=>"recargar",
				"Titulo"=>"Observaciones actualizadas",
				"Texto"=>"Se actualizaron correctamente las observaciones del albarán",
				"Tipo"=>"success"];
			echo json_encode($alerta);
		} /* Fin controlador */
	}
