<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'presupuestoModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'presupuestoModelo.php');
	}

	class presupuestoControlador extends presupuestoModelo {

		/*--------- Controlador control campos presupuesto ---------*/
		public function control_campos_presupuesto_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$ejercicio=mainModel::limpiar_cadena($_POST['presupuesto_ejercicio_reg']);
					$num_presupuesto=mainModel::limpiar_cadena($_POST['presupuesto_num_presupuesto_reg']);
					$fecha=mainModel::limpiar_cadena($_POST['presupuesto_fecha_reg']);
					$observaciones=mainModel::limpiar_cadena($_POST['presupuesto_observaciones_reg']);
				}; break;

				case 'update': {
					$id = mainModel::decryption($_POST['presupuesto_id_up']);
					$id = mainModel::limpiar_cadena($id);
					$ejercicio=mainModel::limpiar_cadena($_POST['presupuesto_ejercicio_up']);
					$num_presupuesto=mainModel::limpiar_cadena($_POST['presupuesto_num_presupuesto_up']);
					$fecha=mainModel::limpiar_cadena($_POST['presupuesto_fecha_up']);
					$observaciones=mainModel::limpiar_cadena($_POST['presupuesto_observaciones_up']);
				}; break;

				case 'delete': {
					$id = mainModel::decryption($_POST['presupuesto_id_del']);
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

			/* comprobando el presupuesto en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_presupuesto = mainModel::ejecutar_consulta_simple("SELECT * FROM presupuestos WHERE id='$id'");
				if($check_presupuesto->rowCount() <= 0) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha encontrado el presupuesto en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_presupuesto->fetch();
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
				if($num_presupuesto=="" || $fecha==""){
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
						"Texto"=>"No se ha seleccionado ningún cliente para realizar el presupuesto",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				// Comprobando que se hayan agregado productos
				if(empty($_SESSION['presupuesto_productos'])) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha seleccionado ningún producto para realizar el presupuesto",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Verificando integridad de los datos ==*/
			if($operacion == 'store' || $operacion == 'update') {
				if($num_presupuesto != "") {
					if(mainModel::verificar_datos("[0-9]{1,10}",$num_presupuesto)){
						$alerta=[
							"Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo Nº DE PRESUPUESTO no coincide con el formato solicitado",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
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

			/*== Comprobando num_presupuesto ==*/
			if($operacion == 'store' || ($operacion == 'update' && $num_presupuesto != $campos['num_presupuesto'])) {
				$check_num_presupuesto=mainModel::ejecutar_consulta_simple("SELECT num_presupuesto FROM presupuestos WHERE ejercicio='$ejercicio' AND num_presupuesto='$num_presupuesto'");
				if($check_num_presupuesto->rowCount()>0){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El número de presupuesto introducido ya se encuentra registrado en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
		}

		/*--------- Controlador buscar cliente presupuesto ---------*/
		public function buscar_cliente_presupuesto_controlador() {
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

		/*--------- Controlador agregar cliente presupuesto ---------*/
		public function agregar_cliente_presupuesto_controlador($id = NULL) {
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
			
			// Recuperar los datos generales del presupuesto
			$num_presupuesto = mainModel::limpiar_cadena($_POST['num_presupuesto']);
			$fecha_presupuesto = mainModel::limpiar_cadena($_POST['fecha_presupuesto']);
			$observaciones_presupuesto = $_POST['observaciones_presupuesto'];

			$_SESSION['datos_presupuesto'] = [
				'num_presupuesto' => $num_presupuesto,
				'fecha_presupuesto' => $fecha_presupuesto,
				'observaciones_presupuesto' => $observaciones_presupuesto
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
					"Texto"=>"El cliente se agregó al presupuesto",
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

		/*--------- Controlador eliminar cliente presupuesto ---------*/
		public function eliminar_cliente_presupuesto_controlador() {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			unset($_SESSION['datos_cliente']);
			
			// Recuperar los datos generales del presupuesto
			$num_presupuesto = mainModel::limpiar_cadena($_POST['num_presupuesto']);
			$fecha_presupuesto = mainModel::limpiar_cadena($_POST['fecha_presupuesto']);
			$observaciones_presupuesto = $_POST['observaciones_presupuesto'];

			$_SESSION['datos_presupuesto'] = [
				'num_presupuesto' => $num_presupuesto,
				'fecha_presupuesto' => $fecha_presupuesto,
				'observaciones_presupuesto' => $observaciones_presupuesto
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

		/*--------- Controlador eliminar cliente presupuesto en actualizacion ---------*/
		public function eliminar_cliente_update_presupuesto_controlador() {
			$presupuesto_id = mainModel::limpiar_cadena($_POST['id_presupuesto_eliminar_cliente_up']);
			
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			unset($_SESSION['datos_cliente']);
			
			// Recuperar los datos generales del presupuesto
			$num_presupuesto = mainModel::limpiar_cadena($_POST['num_presupuesto']);
			$fecha_presupuesto = mainModel::limpiar_cadena($_POST['fecha_presupuesto']);
			$observaciones_presupuesto = $_POST['observaciones_presupuesto'];

			$_SESSION['datos_presupuesto'] = [
				'num_presupuesto' => $num_presupuesto,
				'fecha_presupuesto' => $fecha_presupuesto,
				'observaciones_presupuesto' => $observaciones_presupuesto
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

		/*--------- Controlador buscar producto presupuesto ---------*/
		public function buscar_producto_presupuesto_controlador() {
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
					$precio_producto = $rows['precio'];// * (1+($rows['iva_venta']/100));
					$tabla .= '<tr class="text-center">
                                    <td class="text-left">'.$rows['codigo'].' - '.$rows['producto'].' ('.number_format($precio_producto,2,',','.').'€) + IVA'.'</td>
                                    <td>
                                        <button type="button" class="btn btn-primary" onclick="modal_agregar_producto('.$rows['id'].',\''.number_format($rows['precio'],2,',','.').'\',\''.number_format($rows['iva_venta'],2,',','.').'\')"><i class="fas fa-box-open"></i></button>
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
		
		/*--------- Controlador agregar producto presupuesto ---------*/
		public function agregar_producto_presupuesto_controlador($id = NULL, $cantidad = "", $precio = "", $iva = "") {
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

			$this->agregar_producto_sesion_presupuesto_controlador($id, $campos['id'], $campos['codigo'], $campos['producto'], $cantidad, $precio, $iva);
		} /* Fin controlador */

		/*--------- Controlador eliminar producto presupuesto ---------*/
		public function eliminar_producto_presupuesto_controlador() {
			// Recuperar el id del producto
			$id = mainModel::limpiar_cadena($_POST['id_eliminar_producto']);

			$this->eliminar_producto_sesion_presupuesto_controlador($id, 'store');
		} /* Fin controlador */

		/*--------- Controlador eliminar producto presupuesto en actualizacion ---------*/
		public function eliminar_producto_update_presupuesto_controlador() {
			// Recuperar el id del producto
			$id = mainModel::limpiar_cadena($_POST['id_eliminar_producto_up']);


			$this->eliminar_producto_sesion_presupuesto_controlador($id, 'update');
		} /* Fin controlador */
		
		/*--------- Controlador datos presupuesto ---------*/
		public function datos_presupuesto_controlador($tipo, $id) {
			$tipo = mainModel::limpiar_cadena($tipo);
			
			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);
			
			return presupuestoModelo::datos_presupuesto_modelo($tipo, $id);
		} /* Fin controlador */

		/*--------- Controlador agregar presupuesto ---------*/
		public function agregar_presupuesto_controlador() {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);

			$this->control_campos_presupuesto_controlador("store");
			
			// Recibiendo datos del formulario
			$ejercicio=mainModel::limpiar_cadena($_POST['presupuesto_ejercicio_reg']);
			$num_presupuesto=mainModel::limpiar_cadena($_POST['presupuesto_num_presupuesto_reg']);
			$fecha=mainModel::limpiar_cadena($_POST['presupuesto_fecha_reg']);
			$observaciones=mainModel::limpiar_cadena($_POST['presupuesto_observaciones_reg']);
			
			// Generando código de presupuesto
			//$correlativo = mainModel::ejecutar_consulta_simple("SELECT id FROM presupuestos");
			//$correlativo = ($correlativo->rowCount())+1;
			//$codigo = mainModel::generar_codigo_aleatorio("ST",7,date('Y').$correlativo);
			
			$datos_presupuesto_reg = [
				"Ejercicio"=>$ejercicio,
				"Num_Presupuesto"=>$num_presupuesto,
				"Cliente_ID"=>$_SESSION['datos_cliente']['ID'],
				"Fecha"=>$fecha,
				"Observaciones"=>$observaciones];

			// Agregar presupuesto
			$id_nuevo_presupuesto = NULL;
			$agregar_presupuesto = presupuestoModelo::agregar_presupuesto_modelo($datos_presupuesto_reg);
			
			if($agregar_presupuesto == false) {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el presupuesto",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			} else {
				$id_nuevo_presupuesto = $agregar_presupuesto;
			}

			// Agregar detalle de presupuesto
			$errores_detalle = 0;
			foreach($_SESSION['datos_productos'] as $regProducto) {
				$datos_detalle_reg = [
					"Presupuesto_ID" => $id_nuevo_presupuesto,
					"Orden" => $regProducto["orden"],
					"Producto_ID" => $regProducto["ID"],
					"Cantidad" => $regProducto["cantidad"],
					"Precio" => $regProducto["precio"],
					"IVA" => $regProducto["iva"]];

				$agregar_detalle = presupuestoModelo::agregar_presupuesto_detalle_modelo($datos_detalle_reg);

				if($agregar_detalle->rowCount() != 1) {
					$errores_detalle = 1;
					break;
				}
			}
			
			if($errores_detalle == 0) {
				unset($_SESSION['datos_presupuesto']);
				//unset($_SESSION['datos_cliente']);
				unset($_SESSION['datos_productos']);
				unset($_SESSION['presupuesto_productos']);
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Presupuesto creado",
					"Texto"=>"El presupuesto ha sido creado en el sistema",
					"Tipo"=>"success"];
			} else {
				// Se eliminan los datos que hayan podido crearse
				presupuestoModelo::eliminar_presupuesto_modelo($id_nuevo_presupuesto, "presupuestoDetalle");
				presupuestoModelo::eliminar_presupuesto_modelo($id_nuevo_presupuesto, "presupuesto");
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el detalle del presupuesto",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador actualizar presupuesto ---------*/
		public function actualizar_presupuesto_controlador() {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);

			$this->control_campos_presupuesto_controlador("update");

			/* recibiendo id del presupuesto */
			$id = mainModel::decryption($_POST['presupuesto_id_up']);
			$id = mainModel::limpiar_cadena($id);

			// Recibiendo datos del formulario
			$ejercicio=mainModel::limpiar_cadena($_POST['presupuesto_ejercicio_up']);
			$num_presupuesto=mainModel::limpiar_cadena($_POST['presupuesto_num_presupuesto_up']);
			$fecha=mainModel::limpiar_cadena($_POST['presupuesto_fecha_up']);
			$observaciones=mainModel::limpiar_cadena($_POST['presupuesto_observaciones_up']);

			// Actualizar detalle de presupuesto
			$errores_detalle = 0;
			
			// Primero, se elimina el detalle existente
			// Comprobando y eliminar detalle
			$check_detalle = mainModel::ejecutar_consulta_simple("SELECT presupuesto_id FROM presupuestos_detalle WHERE presupuesto_id='$id'");
			$check_detalle = $check_detalle->rowCount();
			if($check_detalle > 0) {
				$eliminar_detalles = presupuestoModelo::eliminar_presupuesto_modelo($id, "presupuestoDetalle");
				if($eliminar_detalles->rowCount() != $check_detalle) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha podido actualizar el presupuesto, por favor inténtelo de nuevo",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			$cont = 1;
			foreach($_SESSION['datos_productos'] as $regProducto) {
				$datos_detalle_up = [
					"Presupuesto_ID" => $id,
					"Orden" => $cont,
					"Producto_ID" => $regProducto["ID"],
					"Cantidad" => $regProducto["cantidad"],
					"Precio" => $regProducto["precio"],
					"IVA" => $regProducto["iva"]];

				$agregar_detalle = presupuestoModelo::agregar_presupuesto_detalle_modelo($datos_detalle_up);

				if($agregar_detalle->rowCount() != 1) {
					$errores_detalle = 1;
					break;
				}
				$cont++;
			}
			
			if($errores_detalle != 0) {
				// Se eliminan los datos que hayan podido crearse
				//presupuestoModelo::eliminar_presupuesto_modelo($id_nuevo_presupuesto, "presupuestoDetalle");
				//presupuestoModelo::eliminar_presupuesto_modelo($id_nuevo_presupuesto, "presupuesto");
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar el detalle del presupuesto",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}
			
			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_presupuesto_up = [
				"Ejercicio"=>$ejercicio,
				"Num_Presupuesto"=>$num_presupuesto,
				"Cliente_ID"=>$_SESSION['datos_cliente']['ID'],
				"Fecha"=>$fecha,
				"Observaciones"=>$observaciones,
				"ID"=>$id];

			if(presupuestoModelo::actualizar_presupuesto_modelo($datos_presupuesto_up)){
				unset($_SESSION['datos_presupuesto']);
				unset($_SESSION['datos_cliente']);
				unset($_SESSION['datos_productos']);
				unset($_SESSION['presupuesto_productos']);
				unset($_SESSION['cliente_eliminado']);
				unset($_SESSION['producto_eliminado']);
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Presupuesto actualizado",
					"Texto"=>"El presupuesto ha sido actualizado en el sistema",
					"Tipo"=>"success"];
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar el presupuesto",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador eliminar presupuesto ---------*/
		public function eliminar_presupuesto_controlador() {
			$this->control_campos_presupuesto_controlador("delete");

			/* recibiendo id del presupuesto */
			$id = mainModel::decryption($_POST['presupuesto_id_del']);
			$id = mainModel::limpiar_cadena($id);

			// Comprobando y eliminar detalle
			$check_detalle = mainModel::ejecutar_consulta_simple("SELECT presupuesto_id FROM presupuestos_detalle WHERE presupuesto_id='$id'");
			$check_detalle = $check_detalle->rowCount();
			if($check_detalle > 0) {
				$eliminar_detalles = presupuestoModelo::eliminar_presupuesto_modelo($id, "presupuestoDetalle");
				if($eliminar_detalles->rowCount() != $check_detalle) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha podido eliminar el presupuesto, por favor inténtelo de nuevo",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
			$eliminar_presupuesto = presupuestoModelo::eliminar_presupuesto_modelo($id, "presupuesto");
			
			if($eliminar_presupuesto->rowCount() == 1) {
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Presupuesto eliminado",
					"Texto"=>"El presupuesto ha sido eliminado del sistema satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido eliminar el presupuesto, por favor inténtelo de nuevo",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar presupuesto ---------*/
		public function paginador_presupuesto_controlador($pagina, $registros, $privilegio, $url, $campo_orden, $orden, $busqueda, $fecha_inicio, $fecha_fin, $ejercicio_busqueda) {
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
			
			$campo_orden = ($campo_orden != "") ? $campo_orden : "num-presupuesto";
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
				$cadena_busqueda .= "((num_presupuesto LIKE '%$busqueda%') OR ";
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
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM listado_presupuestos WHERE ".$cadena_busqueda." ORDER BY ".str_replace("-","_",$campo_orden)." ".$orden." LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM listado_presupuestos ORDER BY ".str_replace("-","_",$campo_orden)." ".$orden." LIMIT $inicio, $registros";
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
					"num-presupuesto" => $rows['num_presupuesto'],
					"fecha" => date("d/m/Y", strtotime($rows['fecha'])), 
					"codigo" => $rows['codigo'],
					"cliente" => $rows['cliente'],
					"importe" => number_format($rows['importe'],2,',','.').'€');
				$contador++;
			}
			
			/* estructura para la composición de la tabla */
			$configTabla = [
				"nom_tabla" => "presupuesto",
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
					["Nº PRESUPUESTO", "num-presupuesto", "left", "10%",  (($campo_orden == "num-presupuesto") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["FECHA", "fecha", "center", "10%", (($campo_orden == "fecha") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["CODIGO", "codigo", "center", "10%",  (($campo_orden == "codigo") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["CLIENTE", "cliente", "left", "",  (($campo_orden == "cliente") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["IMPORTE (SIN IVA)", "importe", "right", "15%",  (($campo_orden == "importe") ? (($orden == "asc") ? "desc" : "asc") : "asc")]],
				"datos" => $listado,
				"href_update" => "budget-update",
				"ajax_delete" => "presupuestoAjax",
				"field_id_del" => "presupuesto_id_del",
				"file_print" => "budget.php"];
			return mainModel::composicion_tablas($configTabla);
		} /* Fin controlador */

		/*--------- Controlador control campos presupuesto ---------*/
		public static function obtener_nuevo_num_presupuesto_controlador() {
			require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
			$ins_ejercicio = new ejercicioControlador();
			$ejercicio = $ins_ejercicio->ejercicio_activo_controlador();
			
			$num_presupuesto = presupuestoModelo::datos_presupuesto_modelo("ultimo", $ejercicio);
			$num_presupuesto = $num_presupuesto->fetch();

			$num_presupuesto = ($num_presupuesto == 0) ? 1 : ($num_presupuesto['num_presupuesto'] + 1);
			return $num_presupuesto;
		} /* Fin controlador */
		
		/*--------- Controlador agregar producto sesion presupuesto ---------*/
		public static function agregar_producto_sesion_presupuesto_controlador($id, $producto_id, $codigo, $producto, $cantidad, $precio, $iva) {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			
			if(empty($_SESSION['datos_productos'])) {
				$_SESSION['datos_productos'] = array();
			}
			$orden_producto = (isset($_SESSION['datos_productos'])) ? (count($_SESSION['datos_productos'])+1) : 1;
			$_SESSION['datos_productos'][count($_SESSION['datos_productos'])] = [
				"id_presupuesto_producto" => count($_SESSION['datos_productos']),
				"ID" => $producto_id,
				"codigo" => $codigo,
				"producto" => $producto,
				"orden" => $orden_producto,
				"cantidad" => number_format($cantidad,2,'.',''),
				"precio" => number_format($precio,2,'.',''),
				"iva" => number_format($iva,2,'.','')
			];
			
			// Recuperar los datos generales del presupuesto
			$num_presupuesto = mainModel::limpiar_cadena($_POST['num_presupuesto']);
			$fecha_presupuesto = mainModel::limpiar_cadena($_POST['fecha_presupuesto']);
			$observaciones_presupuesto = $_POST['observaciones_presupuesto'];

			$_SESSION['datos_presupuesto'] = [
				'num_presupuesto' => $num_presupuesto,
				'fecha_presupuesto' => $fecha_presupuesto,
				'observaciones_presupuesto' => $observaciones_presupuesto];

			$alerta=[
				"Alerta"=>"recargar",
				"Titulo"=>"Producto agregado",
				"Texto"=>"El producto se agregó al presupuesto",
				"Tipo"=>"success"];
			echo json_encode($alerta);
		}
		
		/*--------- Controlador eliminar producto sesion presupuesto ---------*/
		public static function eliminar_producto_sesion_presupuesto_controlador($id, $operacion) {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);

			$del_ok = 0;
			for($i=0; $i<count($_SESSION['datos_productos']); $i++) {
				if($_SESSION['datos_productos'][$i]['id_presupuesto_producto'] == $id) {
					unset($_SESSION['datos_productos'][$i]);

					$del_ok = 1;
				}
			}
			
			// Recuperar los datos generales del presupuesto
			$num_presupuesto = mainModel::limpiar_cadena($_POST['num_presupuesto']);
			$fecha_presupuesto = mainModel::limpiar_cadena($_POST['fecha_presupuesto']);
			$observaciones_presupuesto = $_POST['observaciones_presupuesto'];

			$_SESSION['datos_presupuesto'] = [
				'num_presupuesto' => $num_presupuesto,
				'fecha_presupuesto' => $fecha_presupuesto,
				'observaciones_presupuesto' => $observaciones_presupuesto];
			
			if($del_ok == 1) {
				$_SESSION['datos_productos'] = array_values($_SESSION['datos_productos']);
				// Se actualiza el orden de los productos restantes
				if(count($_SESSION['datos_productos']) > 0) {
					for($i=0; $i<count($_SESSION['datos_productos']); $i++) {
						$_SESSION['datos_productos'][$i]['id_presupuesto_producto'] = $i;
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

		/*--------- Controlador agregar observaciones presupuesto ---------*/
		public function agregar_observaciones_presupuesto_controlador($id = NULL) {
			// Recuperar el id
			if($id == NULL) {
				$id = mainModel::limpiar_cadena($_POST['id_agregar_observaciones']);
			}

			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			
			// Recuperar los datos generales del presupuesto
			$num_presupuesto = mainModel::limpiar_cadena($_POST['num_presupuesto']);
			$fecha_presupuesto = mainModel::limpiar_cadena($_POST['fecha_presupuesto']);
			$observaciones_presupuesto = $_POST['observaciones_presupuesto'];

			$_SESSION['datos_presupuesto'] = [
				'num_presupuesto' => $num_presupuesto,
				'fecha_presupuesto' => $fecha_presupuesto,
				'observaciones_presupuesto' => $observaciones_presupuesto
			];
			
			$alerta=[
				"Alerta"=>"recargar",
				"Titulo"=>"Observaciones actualizadas",
				"Texto"=>"Se actualizaron correctamente las observaciones del presupuesto",
				"Tipo"=>"success"];
			echo json_encode($alerta);
		} /* Fin controlador */
	}
