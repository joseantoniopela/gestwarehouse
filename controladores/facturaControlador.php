<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'facturaModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'facturaModelo.php');
	}

	class facturaControlador extends facturaModelo {

		/*--------- Controlador control campos factura ---------*/
		public function control_campos_factura_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$ejercicio=mainModel::limpiar_cadena($_POST['factura_ejercicio_reg']);
					$num_factura=mainModel::limpiar_cadena($_POST['factura_num_factura_reg']);
					$fecha=mainModel::limpiar_cadena($_POST['factura_fecha_reg']);
					$estado=mainModel::limpiar_cadena($_POST['factura_estado_reg']);
					$banco_id=mainModel::limpiar_cadena($_POST['factura_banco_id_reg']);
					$observaciones=mainModel::limpiar_cadena($_POST['factura_observaciones_reg']);
				}; break;

				case 'update': {
					$id = mainModel::decryption($_POST['factura_id_up']);
					$id = mainModel::limpiar_cadena($id);
					$ejercicio=mainModel::limpiar_cadena($_POST['factura_ejercicio_up']);
					$num_factura=mainModel::limpiar_cadena($_POST['factura_num_factura_up']);
					$fecha=mainModel::limpiar_cadena($_POST['factura_fecha_up']);
					$estado=mainModel::limpiar_cadena($_POST['factura_estado_up']);
					$banco_id=mainModel::limpiar_cadena($_POST['factura_banco_id_up']);
					$observaciones=mainModel::limpiar_cadena($_POST['factura_observaciones_up']);
				}; break;

				case 'delete': {
					$id = mainModel::decryption($_POST['factura_id_del']);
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

			/* comprobando la factura en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_factura = mainModel::ejecutar_consulta_simple("SELECT * FROM facturas WHERE id='$id'");
				if($check_factura->rowCount() <= 0) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha encontrado la factura en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_factura->fetch();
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
				if($num_factura=="" || $fecha=="" || $estado=="" || $banco_id==""){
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
						"Texto"=>"No se ha seleccionado ningún cliente para realizar la factura",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			// Comprobando que se hayan agregado albaranes
			if($operacion == 'store' || ($operacion == 'update' && $estado == 1)) {
				if(empty($_SESSION['factura_albaranes'])) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha seleccionado ningún albarán para realizar la factura",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Verificando integridad de los datos ==*/
			if($operacion == 'store' || $operacion == 'update') {
				if($num_factura != "") {
					if(mainModel::verificar_datos("[0-9]{1,10}",$num_factura)){
						$alerta=[
							"Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo Nº DE FACTURA no coincide con el formato solicitado",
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

			/*== Comprobando num_factura ==*/
			if($operacion == 'store' || ($operacion == 'update' && $num_factura != $campos['num_factura'])) {
				$check_num_factura=mainModel::ejecutar_consulta_simple("SELECT num_factura FROM facturas WHERE ejercicio='$ejercicio' AND num_factura='$num_factura'");
				if($check_num_factura->rowCount()>0){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El número de factura introducido ya se encuentra registrado en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando tipo de pago ==*/
			if(($operacion == 'store' || ($operacion == 'update' && $banco_id != $campos['banco_id']))
			    && $banco_id != '0') {
				$check_banco_id=mainModel::ejecutar_consulta_simple("SELECT id FROM bancos WHERE id='$banco_id'");
				if($check_banco_id->rowCount()<=0){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El banco seleccionado en la forma de pago no existe en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando dependencias de otras tablas ==*/
			if($operacion == 'delete') {
				/*== Comprobando producto ==*/
				$check_factura=mainModel::ejecutar_consulta_simple("SELECT id FROM facturas WHERE estado=1 AND id='$id'");
				if($check_factura->rowCount()>0){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"La factura tiene el estado PAGADA y no puede eliminarse del sistema".$check_factura->rowCount(),
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
		}

		/*--------- Controlador buscar cliente factura ---------*/
		public function buscar_cliente_factura_controlador() {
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
		
		/*--------- Controlador agregar cliente factura ---------*/
		public function agregar_cliente_factura_controlador($id = NULL) {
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
						
			// Recuperar los datos generales de la factura
			$num_factura = mainModel::limpiar_cadena($_POST['num_factura']);
			$fecha_factura = mainModel::limpiar_cadena($_POST['fecha_factura']);
			$estado_factura = mainModel::limpiar_cadena($_POST['estado_factura']);
			$banco_id_factura = mainModel::limpiar_cadena($_POST['banco_id_factura']);
			$observaciones_factura = $_POST['observaciones_factura'];

			$_SESSION['datos_factura'] = [
				'num_factura' => $num_factura,
				'fecha_factura' => $fecha_factura,
				'estado_factura' => $estado_factura,
				'banco_id_factura' => $banco_id_factura,
				'observaciones_factura' => $observaciones_factura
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
					"Texto"=>"El cliente se agregó a la factura",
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

		/*--------- Controlador eliminar cliente factura ---------*/
		public function eliminar_cliente_factura_controlador() {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			unset($_SESSION['datos_cliente']);
						
			// Recuperar los datos generales de la factura
			$num_factura = mainModel::limpiar_cadena($_POST['num_factura']);
			$fecha_factura = mainModel::limpiar_cadena($_POST['fecha_factura']);
			$estado_factura = mainModel::limpiar_cadena($_POST['estado_factura']);
			$banco_id_factura = mainModel::limpiar_cadena($_POST['banco_id_factura']);
			$observaciones_factura = $_POST['observaciones_factura'];

			$_SESSION['datos_factura'] = [
				'num_factura' => $num_factura,
				'fecha_factura' => $fecha_factura,
				'estado_factura' => $estado_factura,
				'banco_id_factura' => $banco_id_factura,
				'observaciones_factura' => $observaciones_factura
			];
			
			if(empty($_SESSION['datos_cliente'])) {
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"cliente quitado",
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

		/*--------- Controlador eliminar cliente factura en actualizacion ---------*/
		public function eliminar_cliente_update_factura_controlador() {
			$factura_id = mainModel::limpiar_cadena($_POST['id_factura_eliminar_cliente_up']);
			$factura_id = mainModel::decryption($factura_id);
			
			// Se comprueba si la factura está cobrada. Si está cobrada, no se puede quitar el albarán.
			if($factura_id != '0') {
				$check_factura = mainModel::ejecutar_consulta_simple("SELECT estado FROM facturas WHERE id='$factura_id'")->fetch();
				if($check_factura['estado'] != 0) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se puede quitar el cliente porque la factura está en estado PAGADA. Si lo desea, actualice primero el estado de la factura y vuelva a intentarlo.",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			unset($_SESSION['datos_cliente']);
						
			// Recuperar los datos generales de la factura
			$num_factura = mainModel::limpiar_cadena($_POST['num_factura']);
			$fecha_factura = mainModel::limpiar_cadena($_POST['fecha_factura']);
			$estado_factura = mainModel::limpiar_cadena($_POST['estado_factura']);
			$banco_id_factura = mainModel::limpiar_cadena($_POST['banco_id_factura']);
			$observaciones_factura = $_POST['observaciones_factura'];

			$_SESSION['datos_factura'] = [
				'num_factura' => $num_factura,
				'fecha_factura' => $fecha_factura,
				'estado_factura' => $estado_factura,
				'banco_id_factura' => $banco_id_factura,
				'observaciones_factura' => $observaciones_factura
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

		/*--------- Controlador buscar albarán factura ---------*/
		public function buscar_albaranes_factura_controlador() {
			// Comprobamos si recibimos factura (vendría encriptada)
			$factura_id = '0';
			if(isset($_POST['factura_id'])) {
				$factura_id = mainModel::decryption($_POST['factura_id']);
			}
			
			// Recuperar el cliente
			session_start(['name' => APP_NAME]);
			
			if(empty($_SESSION['datos_cliente'])) {
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
					    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
					    Debe seleccionar un cliente
					</p>
				 </div>';
				exit();
			}
			
			// seleccionado albaranes en la bd
			$datos_albaranes = mainModel::ejecutar_consulta_simple("SELECT * FROM listado_albaranes WHERE (cliente_id = ".$_SESSION['datos_cliente']['ID'].") AND (factura_id = 0 OR factura_id = '$factura_id') ORDER BY num_albaran ASC");
			
			if($datos_albaranes->rowCount() >= 1) {
				$datos_albaranes = $datos_albaranes->fetchAll();

				$total_albaranes = 0;
				$importe_albaranes = '';
				
				$tabla = '<div class="table-responsive"><table class="table table-dark table-sm">';
				$tabla .= '<thead><tr class="text-center roboto-medium"><th><input type="checkbox" class="check_todos" id="sel_todos" name="sel_todos" title="Seleccionar todos" onclick="click_sel_todos()"></th><th>Nº ALBARÁN</th><th>FECHA</th><th>IMPORTE (SIN IVA)</th></tr></thead>';
				$tabla .= '<tbody>';
				foreach ($datos_albaranes as $rows) {
					$tabla .= '<tr class="text-center">
                                    <td>
                                        <input type="checkbox" class="ck" id="'.mainModel::encryption($rows['id']).'" name="sel_albaranes"'.(($rows['factura_id'] == $factura_id) ? ' checked=""' : '').' onclick="chequear_sel_todos_albaranes()">
                                    </td>
                                    <td class="text-left">'.$rows['num_albaran'].'</td>
                                    <td>'.date("d/m/Y", strtotime($rows['fecha'])).'</td>
                                    <td class="text-right">'.number_format($rows['importe'],2,',','.').'€</td>
                                </tr>';
					
					$importe_albaranes .= '<input type="hidden" id="imp_'.mainModel::encryption($rows['id']).'" name="imp_'.mainModel::encryption($rows['id']).'" value="'.$rows['importe'].'">';
					if($rows['factura_id'] == $factura_id) {
						$total_albaranes += $rows['importe'];
					}
				}
				$tabla .= '</tbody></table></div>';
				$tabla .= '<div class="container-fluid">';
				$tabla .= '<div class="row">';
				$tabla .= '<div class="col-12 text-right font-weight-bold bg-secondary text-white">';
				$tabla .= '<label for="">Total Albaranes: <span id="total_albaranes">'.number_format($total_albaranes,2,',','.').' €</span></label>';
				$tabla .= '</div>';
				$tabla .= '</div>';
				$tabla .= '</div>';
				$tabla .= $importe_albaranes;
				return $tabla;
			} else {
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
					    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
					    No hemos encontrado ningún albarán sin asignar a facturas en el sistema para el cliente <strong>'.$_SESSION['datos_cliente']['codigo'].' - '.$_SESSION['datos_cliente']['cliente'].' ('.$_SESSION['datos_cliente']['NIF'].')'.'</strong>
					</p>
				 </div>';
				exit();
			}	
		} /* Fin controlador */
		
		/*--------- Controlador agregar albarán factura ---------*/
		public function agregar_albaranes_factura_controlador() {
			// Recuperar los id de albaran
			$lista_albaranes = NULL;
			if(isset($_POST['id_lista_albaranes'])) {
				$lista_albaranes = mainModel::limpiar_cadena($_POST['id_lista_albaranes']);
			}
			$id_albaranes = explode("#", $lista_albaranes);

			// Comprobamos si recibimos factura (vendría encriptada)
			$factura_id = '0';
			if(isset($_POST['factura_id'])) {
				$factura_id = mainModel::decryption($_POST['factura_id']);
			}

			// Comprobando los albaranes en la bd
			$error_albaranes = 0;
			$campos = NULL;
			foreach($id_albaranes as $cod_albaran) {
				if($cod_albaran != "") {
					$albaran_id = mainModel::decryption($cod_albaran);
					$check_albaran = mainModel::ejecutar_consulta_simple("SELECT * FROM listado_albaranes WHERE id='$albaran_id' AND (factura_id=0 OR factura_id='$factura_id')");
					if($check_albaran->rowCount() <= 0) {
						$error_albaranes = 1;
						break;
					} else {
						$detalle_albaran = mainModel::ejecutar_consulta_simple("SELECT * FROM listado_albaranes_detalle WHERE albaran_id='$albaran_id' ORDER BY orden ASC");
						$campos[] = $check_albaran->fetch();
						$campos[count($campos)-1]["datos_productos"] = $detalle_albaran->fetchAll();
					}
				}
			}
			if($error_albaranes > 0) {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha encontrado algún albarán en el sistema. Inténtelo de nuevo",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			} else {
				/*// Iniciando la sesión
				session_start(['name' => APP_NAME]);
				
				$albaranes_ok = "";
				$albaranes_error = "";
				foreach($campos as $regAlbaran) {
					if(empty($_SESSION['factura_albaranes'][$regAlbaran['id']])) {
						$_SESSION['factura_albaranes'][$regAlbaran['id']] = [
							"ID" => $regAlbaran['id'],
							"ejercicio" => $regAlbaran['ejercicio'],
							"num_albaran" => $regAlbaran['num_albaran'],
							"cliente_id" => $regAlbaran['cliente_id'],
							"fecha" => $regAlbaran['fecha'],
							"importe" => number_format($regAlbaran['importe'],2,'.',''),
							"datos_productos" => $regAlbaran['datos_productos']];
						$albaranes_ok .= ($albaranes_ok != "") ? " - " : "";
						$albaranes_ok .= $regAlbaran['num_albaran'];
					} else {
						$albaranes_error .= ($albaranes_error != "") ? " - " : "";
						$albaranes_error .= $regAlbaran['num_albaran'];
					}
				}
						
				// Recuperar los datos generales de la factura
				$num_factura = mainModel::limpiar_cadena($_POST['num_factura']);
				$fecha_factura = mainModel::limpiar_cadena($_POST['fecha_factura']);
				$estado_factura = mainModel::limpiar_cadena($_POST['estado_factura']);
				$banco_id_factura = mainModel::limpiar_cadena($_POST['banco_id_factura']);
				$observaciones_factura = $_POST['observaciones_factura'];

				$_SESSION['datos_factura'] = [
					'num_factura' => $num_factura,
					'fecha_factura' => $fecha_factura,
					'estado_factura' => $estado_factura,
					'banco_id_factura' => $banco_id_factura,
					'observaciones_factura' => $observaciones_factura
				];

				$texto_mensaje = "Se ha completado el proceso de asignación de albaranes".
					(($albaranes_ok != "") ? "<br/><strong>Albaranes añadidos</strong>: ".$albaranes_ok : "").
					(($albaranes_error != "") ? "<br/><strong>Albaranes no añadidos</strong>: ".$albaranes_error : "");
				$alerta=[
					"Alerta"=>"recargar_html",
					"Titulo"=>"Asignación de albaranes",
					"Html"=>$texto_mensaje,
					"Tipo"=>"success"];
				echo json_encode($alerta);*/
				$this->agregar_albaran_sesion_factura_controlador($factura_id, $campos, true);
			}
		} /* Fin controlador */
		
		/*--------- Controlador agregar albarán factura ---------*/
		public function agregar_albaranes_factura_actualizar_controlador($factura_id) {
			$factura_id = mainModel::decryption($factura_id);
			$factura_id = mainModel::limpiar_cadena($factura_id);

			$datos_detalle = facturaModelo::datos_factura_modelo("detalle", $factura_id);
			if($datos_detalle->rowCount() > 0) {
				$campos_detalle = $datos_detalle->fetchAll();

				// Iniciando la sesión
				if(session_status() == PHP_SESSION_NONE) {
					session_start(['name' => APP_NAME]);
				}
				
				$campos = NULL;
				$error_albaranes = 0;
				foreach($campos_detalle as $regAlbaran) {
					$albaran_id = $regAlbaran['albaran_id'];

					$check_albaran = mainModel::ejecutar_consulta_simple("SELECT * FROM listado_albaranes WHERE id='$albaran_id'");
					if($check_albaran->rowCount() <= 0) {
						$error_albaranes = 1;
						break;
					} else {
						$detalle_albaran = mainModel::ejecutar_consulta_simple("SELECT * FROM listado_albaranes_detalle WHERE albaran_id='$albaran_id' ORDER BY orden ASC");
						$campos[] = $check_albaran->fetch();
						$campos[count($campos)-1]["datos_productos"] = $detalle_albaran->fetchAll();
					}
				}

				if($error_albaranes == 0) {
/*					$albaranes_ok = "";
					$albaranes_error = "";
					foreach($campos as $regAlbaran) {
						if(empty($_SESSION['factura_albaranes'][$regAlbaran['id']])) {
							$_SESSION['factura_albaranes'][$regAlbaran['id']] = [
								"ID" => $regAlbaran['id'],
								"ejercicio" => $regAlbaran['ejercicio'],
								"num_albaran" => $regAlbaran['num_albaran'],
								"cliente_id" => $regAlbaran['cliente_id'],
								"fecha" => $regAlbaran['fecha'],
								"importe" => number_format($regAlbaran['importe'],2,'.',''),
								"datos_productos" => $regAlbaran['datos_productos']];
						}
					}*/
					$this->agregar_albaran_sesion_factura_controlador($factura_id, $campos, false);
				}
			}
		} /* Fin controlador */

		/*--------- Controlador eliminar albarán factura ---------*/
		public function eliminar_albaran_factura_controlador() {
			// Recuperar el id del albaran
			$id = mainModel::limpiar_cadena($_POST['id_eliminar_albaran']);

			$this->eliminar_albaran_sesion_factura_controlador($id, 'store');
		} /* Fin controlador */

		/*--------- Controlador eliminar albarán factura en actualizacion ---------*/
		public function eliminar_albaran_update_factura_controlador() {
			$factura_id = mainModel::limpiar_cadena($_POST['id_factura_eliminar_albaran_up']);
			$factura_id = mainModel::decryption($factura_id);
			
			// Se comprueba si la factura está cobrada. Si está cobrada, no se puede quitar el albarán.
			if($factura_id != '0') {
				$check_factura = mainModel::ejecutar_consulta_simple("SELECT estado FROM facturas WHERE id='$factura_id'")->fetch();
				if($check_factura['estado'] != 0) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se puede quitar el albarán porque la factura está en estado PAGADA. Si lo desea, actualice primero el estado de la factura y vuelva a intentarlo.",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			// Recuperar el id del albaran
			$id = mainModel::limpiar_cadena($_POST['id_eliminar_albaran_up']);

			$this->eliminar_albaran_sesion_factura_controlador($id, 'update');
		} /* Fin controlador */
		
		/*--------- Controlador datos factura ---------*/
		public function datos_factura_controlador($tipo, $id) {
			$tipo = mainModel::limpiar_cadena($tipo);
			
			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);
			
			return facturaModelo::datos_factura_modelo($tipo, $id);
		} /* Fin controlador */

		/*--------- Controlador agregar factura ---------*/
		public function agregar_factura_controlador() {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);

			$this->control_campos_factura_controlador("store");
			
			// Recibiendo datos del formulario
			$ejercicio=mainModel::limpiar_cadena($_POST['factura_ejercicio_reg']);
			$num_factura=mainModel::limpiar_cadena($_POST['factura_num_factura_reg']);
			$fecha=mainModel::limpiar_cadena($_POST['factura_fecha_reg']);
			$estado=mainModel::limpiar_cadena($_POST['factura_estado_reg']);
			$banco_id=mainModel::limpiar_cadena($_POST['factura_banco_id_reg']);
			$observaciones=mainModel::limpiar_cadena($_POST['factura_observaciones_reg']);
			
			// Generando código de factura
			//$correlativo = mainModel::ejecutar_consulta_simple("SELECT id FROM facturas");
			//$correlativo = ($correlativo->rowCount())+1;
			//$codigo = mainModel::generar_codigo_aleatorio("ST",7,date('Y').$correlativo);
			
			$datos_factura_reg = [
				"Ejercicio"=>$ejercicio,
				"Num_Factura"=>$num_factura,
				"Cliente_ID"=>$_SESSION['datos_cliente']['ID'],
				"Estado"=>$estado,
				"Fecha"=>$fecha,
				"Banco_ID"=>$banco_id,
				"Observaciones"=>$observaciones];

			// Agregar factura
			$id_nueva_factura = NULL;
			$agregar_factura = facturaModelo::agregar_factura_modelo($datos_factura_reg);
			
			if($agregar_factura == false) {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear la factura",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			} else {
				$id_nueva_factura = $agregar_factura;
			}

			// Agregar detalle de factura
			$errores_detalle = 0;
			foreach($_SESSION['factura_albaranes'] as $regAlbaran) {
				$datos_detalle_reg = [
					"Factura_ID" => $id_nueva_factura,
					"Albaran_ID" => $regAlbaran["ID"]];

				$agregar_detalle = facturaModelo::agregar_factura_detalle_modelo($datos_detalle_reg);

				if($agregar_detalle->rowCount() != 1) {
					$errores_detalle = 1;
					break;
				}
			}
			
			if($errores_detalle != 0) {
				// Se eliminan los datos que hayan podido crearse
				facturaModelo::eliminar_factura_modelo($id_nueva_factura, "FacturaDetalle");
				facturaModelo::eliminar_factura_modelo($id_nueva_factura, "Factura");
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el detalle de la factura",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}
			
			// Asociar albaranes a la nueva factura
			$errores_albaran = 0;
			foreach($_SESSION['factura_albaranes'] as $regAlbaran) {
				$datos_albaran_reg = [
					"Factura_ID" => $id_nueva_factura,
					"Albaran_ID" => $regAlbaran["ID"]];

				$agregar_detalle = facturaModelo::asociar_factura_albaranes_modelo($datos_albaran_reg);

				if($agregar_detalle->rowCount() != 1) {
					$errores_albaran = 1;
					break;
				}
			}

			if($errores_albaran == 0) {
				unset($_SESSION['datos_factura']);
				//unset($_SESSION['datos_cliente']);
				unset($_SESSION['factura_albaranes']);
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Factura creada",
					"Texto"=>"La factura ha sido creada en el sistema",
					"Tipo"=>"success"];
			} else {
				// Se eliminan los datos que hayan podido crearse
				facturaModelo::eliminar_factura_modelo($id_nueva_factura, "FacturaDetalle");
				facturaModelo::eliminar_factura_modelo($id_nueva_factura, "Factura");
				facturaModelo::eliminar_factura_modelo($id_nueva_factura, "Albaran");
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el detalle de la factura",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador actualizar factura ---------*/
		public function actualizar_factura_controlador() {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);

			$this->control_campos_factura_controlador("update");

			/* recibiendo id del factura */
			$id = mainModel::decryption($_POST['factura_id_up']);
			$id = mainModel::limpiar_cadena($id);

			// Recibiendo datos del formulario
			$ejercicio=mainModel::limpiar_cadena($_POST['factura_ejercicio_up']);
			$num_factura=mainModel::limpiar_cadena($_POST['factura_num_factura_up']);
			$fecha=mainModel::limpiar_cadena($_POST['factura_fecha_up']);
			$estado=mainModel::limpiar_cadena($_POST['factura_estado_up']);
			$banco_id=mainModel::limpiar_cadena($_POST['factura_banco_id_up']);
			$observaciones=mainModel::limpiar_cadena($_POST['factura_observaciones_up']);

			// Actualizar detalle de factura
			$errores_detalle = 0;
			
			// Se elimina el detalle existente
			$check_detalle = mainModel::ejecutar_consulta_simple("SELECT factura_id FROM facturas_detalle WHERE factura_id='$id'");
			$check_detalle = $check_detalle->rowCount();
			if($check_detalle > 0) {
				$eliminar_detalles = facturaModelo::eliminar_factura_modelo($id, "FacturaDetalle");
				if($eliminar_detalles->rowCount() != $check_detalle) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha podido actualizar la factura, por favor inténtelo de nuevo",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			// Se agrega el detalle
			$cont = 1;
			if(!empty($_SESSION['factura_albaranes'])) {
				foreach($_SESSION['factura_albaranes'] as $regAlbaran) {
					$datos_detalle_up = [
						"Factura_ID" => $id,
						"Albaran_ID" => $regAlbaran["ID"]];

					$agregar_detalle = facturaModelo::agregar_factura_detalle_modelo($datos_detalle_up);

					if($agregar_detalle->rowCount() != 1) {
						$errores_detalle = 1;
						break;
					}
					$cont++;
				}
			}
			
			if($errores_detalle != 0) {
				// Se eliminan los datos que hayan podido crearse
				//facturaModelo::eliminar_factura_modelo($id_nuevo_factura, "facturaDetalle");
				//facturaModelo::eliminar_factura_modelo($id_nuevo_factura, "factura");
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el detalle de la factura",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}
			
			// Actualizar albaranes asociados a la factura
			$errores_albaran = 0;
			
			// Se desasocian los albaranes existentes
			$check_albaran = mainModel::ejecutar_consulta_simple("SELECT factura_id FROM albaranes WHERE factura_id='$id'");
			$check_albaran = $check_albaran->rowCount();
			if($check_albaran > 0) {
				$eliminar_detalles = facturaModelo::eliminar_factura_modelo($id, "Albaran");
				if($eliminar_detalles->rowCount() != $check_albaran) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha podido actualizar la factura, por favor inténtelo de nuevo",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			// Se asocian los albaranes
			$cont = 1;
			if(!empty($_SESSION['factura_albaranes'])) {
				foreach($_SESSION['factura_albaranes'] as $regAlbaran) {
					$datos_detalle_up = [
						"Factura_ID" => $id,
						"Albaran_ID" => $regAlbaran["ID"]];

					$agregar_albaran = facturaModelo::asociar_factura_albaranes_modelo($datos_detalle_up);

					if($agregar_albaran->rowCount() != 1) {
						$errores_albaran = 1;
						break;
					}
					$cont++;
				}
			}
			
			if($errores_albaran != 0) {
				// Se eliminan los datos que hayan podido crearse
				//facturaModelo::eliminar_factura_modelo($id_nuevo_factura, "facturaDetalle");
				//facturaModelo::eliminar_factura_modelo($id_nuevo_factura, "factura");
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el detalle de la factura",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}

			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_factura_up = [
				"Ejercicio"=>$ejercicio,
				"Num_Factura"=>$num_factura,
				"Cliente_ID"=>$_SESSION['datos_cliente']['ID'],
				"Estado"=>$estado,
				"Fecha"=>$fecha,
				"Banco_ID"=>$banco_id,
				"Observaciones"=>$observaciones,
				"ID"=>$id];

			if(facturaModelo::actualizar_factura_modelo($datos_factura_up)){
				unset($_SESSION['datos_factura']);
				unset($_SESSION['datos_cliente']);
				unset($_SESSION['factura_albaranes']);
				unset($_SESSION['cliente_eliminado']);
				unset($_SESSION['albaran_eliminado']);
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Factura actualizada",
					"Texto"=>"La factura ha sido actualizada en el sistema",
					"Tipo"=>"success"];
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar la factura",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador eliminar factura ---------*/
		public function eliminar_factura_controlador() {
			$this->control_campos_factura_controlador("delete");

			/* recibiendo id del factura */
			$id = mainModel::decryption($_POST['factura_id_del']);
			$id = mainModel::limpiar_cadena($id);

			// Comprobando y eliminar detalle
			$check_detalle = mainModel::ejecutar_consulta_simple("SELECT factura_id FROM facturas_detalle WHERE factura_id='$id'");
			$check_detalle = $check_detalle->rowCount();
			if($check_detalle > 0) {
				$eliminar_detalles = facturaModelo::eliminar_factura_modelo($id, "FacturaDetalle");
				if($eliminar_detalles->rowCount() != $check_detalle) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha podido eliminar la factura, por favor inténtelo de nuevo",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			// Comprobando y desasociando albaranes
			$check_albaranes = mainModel::ejecutar_consulta_simple("SELECT factura_id FROM albaranes WHERE factura_id='$id'");
			$check_albaranes = $check_albaranes->rowCount();
			if($check_albaranes > 0) {
				$eliminar_detalles = facturaModelo::eliminar_factura_modelo($id, "Albaran");
				if($eliminar_detalles->rowCount() != $check_albaranes) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha podido eliminar la factura, por favor inténtelo de nuevo",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
			$eliminar_factura = facturaModelo::eliminar_factura_modelo($id, "Factura");
			
			if($eliminar_factura->rowCount() == 1) {
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Factura eliminado",
					"Texto"=>"La factura ha sido eliminada del sistema satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido eliminar la factura, por favor inténtelo de nuevo",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar factura ---------*/
		public function paginador_factura_controlador($pagina, $registros, $privilegio, $url, $campo_orden, $orden, $busqueda, $fecha_inicio, $fecha_fin, $estado, $ejercicio_busqueda) {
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
			$estado=mainModel::limpiar_cadena($estado);
			$ejercicio_busqueda=mainModel::limpiar_cadena($ejercicio_busqueda);
			
			$campo_orden = ($campo_orden != "") ? $campo_orden : "num-factura";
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
				$cadena_busqueda .= "((num_factura LIKE '%$busqueda%') OR ";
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
			if(isset($estado) && $estado != "") {
				$cadena_busqueda .= ($cadena_busqueda != "") ? " AND " : "";
				$cadena_busqueda .= "(estado = '$estado')";
			}
			if($cadena_busqueda != "") {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM listado_facturas WHERE ".$cadena_busqueda." ORDER BY ".str_replace("-","_",$campo_orden)." ".$orden." LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM listado_facturas ORDER BY ".str_replace("-","_",$campo_orden)." ".$orden." LIMIT $inicio, $registros";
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
					"num-factura" => $rows['num_factura'].'/'.$rows['ejercicio'],
					"fecha" => date("d/m/Y", strtotime($rows['fecha'])), 
					"codigo" => $rows['codigo'],
					"cliente" => $rows['cliente'],
					"estado" => '<span class="'.(($rows['estado'] == 0) ? 'badge badge-danger' : 'badge badge-success').'">'.(($rows['estado'] == 0) ? 'Pendiente' : 'Pagada').'</span>',
					"importe" => number_format($rows['importe'],2,',','.').'€');
				$contador++;
			}
			
			/* estructura para la composición de la tabla */
			$configTabla = [
				"nom_tabla" => "factura",
				"privilegio" => $privilegio,
				"url" => $url,
				"campo_orden" => $campo_orden,
				"orden" => $orden,
				"busqueda" => $busqueda,
				"fecha_inicio" => $fecha_inicio,
				"fecha_fin" => $fecha_fin,
				"estado_factura" => $estado,
				"ejercicio_busqueda" => $ejercicio_busqueda,
				"pagina" => $pagina,
				"registros" => $registros,
				"inicio" => $inicio,
				"total" => $total,
				"num_paginas" => $Npaginas,
				"campo_clave" => "id",

				"columnasDef" => [
					["#", "contador", "center", "10%", ""],
					["Nº FACTURA", "num-factura", "left", "10%",  (($campo_orden == "num-factura") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["FECHA", "fecha", "center", "10%", (($campo_orden == "fecha") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["CODIGO", "codigo", "center", "10%",  (($campo_orden == "codigo") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["CLIENTE", "cliente", "left", "",  (($campo_orden == "cliente") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["ESTADO", "estado", "center", "10%",  (($campo_orden == "estado") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["IMPORTE", "importe", "right", "10%",  (($campo_orden == "importe") ? (($orden == "asc") ? "desc" : "asc") : "asc")]],
				"datos" => $listado,
				"href_update" => "invoice-update",
				"ajax_delete" => "facturaAjax",
				"field_id_del" => "factura_id_del",
				"file_print" => "invoice.php"];
			return mainModel::composicion_tablas($configTabla);
		} /* Fin controlador */

		/*--------- Controlador control campos factura ---------*/
		public static function obtener_nuevo_num_factura_controlador() {
			require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
			$ins_ejercicio = new ejercicioControlador();
			$ejercicio = $ins_ejercicio->ejercicio_activo_controlador();
			
			$num_factura = facturaModelo::datos_factura_modelo("ultimo", $ejercicio);
			$num_factura = $num_factura->fetch();

			$num_factura = ($num_factura == 0) ? 1 : ($num_factura['num_factura'] + 1);
			return $num_factura;
		} /* Fin controlador */
		
		/*--------- Controlador agregar albaran sesion factura ---------*/
		public static function agregar_albaran_sesion_factura_controlador($id, $campos, $mensaje) {
			// Iniciando la sesión
			if(session_status() == PHP_SESSION_NONE) {
				session_start(['name' => APP_NAME]);
			}
			
			if(empty($_SESSION['factura_albaranes'])) {
				$_SESSION['factura_albaranes'] = array();
			}

			$albaranes_ok = "";
			$albaranes_error = "";
			foreach($campos as $regAlbaran) {
				// Se comprueba si ya existe el albaran
				$existe = false;
				for($i=0; $i<count($_SESSION['factura_albaranes']) && $existe == false; $i++) {
					if($_SESSION['factura_albaranes'][$i]['ID'] == $regAlbaran['id']) {
						$existe = true;
					}
				}
				
				if($existe == false) {
					$_SESSION['factura_albaranes'][count($_SESSION['factura_albaranes'])] = [
							"id_factura_albaran" => count($_SESSION['factura_albaranes']),
							"ID" => $regAlbaran['id'],
							"ejercicio" => $regAlbaran['ejercicio'],
							"num_albaran" => $regAlbaran['num_albaran'],
							"cliente_id" => $regAlbaran['cliente_id'],
							"fecha" => $regAlbaran['fecha'],
							"importe" => number_format($regAlbaran['importe'],2,'.',''),
							"datos_productos" => $regAlbaran['datos_productos']
						];

					$albaranes_ok .= ($albaranes_ok != "") ? " - " : "";
					$albaranes_ok .= $regAlbaran['num_albaran'];
				} else {
					$albaranes_error .= ($albaranes_error != "") ? " - " : "";
					$albaranes_error .= $regAlbaran['num_albaran'];
				}
			}
						
			if(isset($_SESSION['datos_factura'])) {
				// Recuperar los datos generales de la factura
				$num_factura = mainModel::limpiar_cadena($_POST['num_factura']);
				$fecha_factura = mainModel::limpiar_cadena($_POST['fecha_factura']);
				$estado_factura = mainModel::limpiar_cadena($_POST['estado_factura']);
				$banco_id_factura = mainModel::limpiar_cadena($_POST['banco_id_factura']);
				$observaciones_factura = $_POST['observaciones_factura'];

				$_SESSION['datos_factura'] = [
					'num_factura' => $num_factura,
					'fecha_factura' => $fecha_factura,
					'estado_factura' => $estado_factura,
					'banco_id_factura' => $banco_id_factura,
					'observaciones_factura' => $observaciones_factura
				];
			}

			if($mensaje == true) {
				$_SESSION['albaran_eliminado'] = 0;
				$texto_mensaje = "Se ha completado el proceso de asignación de albaranes".
					(($albaranes_ok != "") ? "<br/><strong>Albaranes añadidos</strong>: ".$albaranes_ok : "").
					(($albaranes_error != "") ? "<br/><strong>Albaranes no añadidos</strong>: ".$albaranes_error : "");
				$alerta=[
					"Alerta"=>"recargar_html",
					"Titulo"=>"Asignación de albaranes",
					"Html"=>$texto_mensaje,
					"Tipo"=>"success"];
				echo json_encode($alerta);
			}
		}
		
		/*--------- Controlador eliminar albaran sesion factura ---------*/
		public static function eliminar_albaran_sesion_factura_controlador($id, $operacion) {
			// Iniciando la sesión
			session_start(['name' => APP_NAME]);

			$del_ok = 0;
			for($i=0; $i<count($_SESSION['factura_albaranes']); $i++) {
				if($_SESSION['factura_albaranes'][$i]['id_factura_albaran'] == $id) {
					unset($_SESSION['factura_albaranes'][$i]);

					$del_ok = 1;
				}
			}
									
			// Recuperar los datos generales de la factura
			$num_factura = mainModel::limpiar_cadena($_POST['num_factura']);
			$fecha_factura = mainModel::limpiar_cadena($_POST['fecha_factura']);
			$estado_factura = mainModel::limpiar_cadena($_POST['estado_factura']);
			$banco_id_factura = mainModel::limpiar_cadena($_POST['banco_id_factura']);
			$observaciones_factura = $_POST['observaciones_factura'];

			$_SESSION['datos_factura'] = [
				'num_factura' => $num_factura,
				'fecha_factura' => $fecha_factura,
				'estado_factura' => $estado_factura,
				'banco_id_factura' => $banco_id_factura,
				'observaciones_factura' => $observaciones_factura
			];
			
			if($del_ok == 1) {
				$_SESSION['factura_albaranes'] = array_values($_SESSION['factura_albaranes']);
				// Se actualiza el orden de los productos restantes
				if(count($_SESSION['factura_albaranes']) > 0) {
					for($i=0; $i<count($_SESSION['factura_albaranes']); $i++) {
						$_SESSION['factura_albaranes'][$i]['id_factura_albaran'] = $i;
					}
				} else {
					unset($_SESSION['factura_albaranes']);
				}
				
				if($operacion == 'update') {
					$_SESSION['albaran_eliminado'] = "1";
				}

				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Albarán quitado",
					"Texto"=>"El albarán se ha quitado satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido quitar el albarán",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		}

		/*--------- Controlador agregar observaciones factura ---------*/
		public function agregar_observaciones_factura_controlador($id = NULL) {
			// Recuperar el id
			if($id == NULL) {
				$id = mainModel::limpiar_cadena($_POST['id_agregar_observaciones']);
			}

			// Iniciando la sesión
			session_start(['name' => APP_NAME]);
			
			// Recuperar los datos generales de la factura
			$num_factura = mainModel::limpiar_cadena($_POST['num_factura']);
			$fecha_factura = mainModel::limpiar_cadena($_POST['fecha_factura']);
			$estado_factura = mainModel::limpiar_cadena($_POST['estado_factura']);
			$banco_id_factura = mainModel::limpiar_cadena($_POST['banco_id_factura']);
			$observaciones_factura = $_POST['observaciones_factura'];

			$_SESSION['datos_factura'] = [
				'num_factura' => $num_factura,
				'fecha_factura' => $fecha_factura,
				'estado_factura' => $estado_factura,
				'banco_id_factura' => $banco_id_factura,
				'observaciones_factura' => $observaciones_factura
			];

			$alerta=[
				"Alerta"=>"recargar",
				"Titulo"=>"Observaciones actualizadas",
				"Texto"=>"Se actualizaron correctamente las observaciones de la factura",
				"Tipo"=>"success"];
			echo json_encode($alerta);
		} /* Fin controlador */
	}
