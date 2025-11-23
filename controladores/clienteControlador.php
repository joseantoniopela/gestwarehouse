<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'clienteModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'clienteModelo.php');
	}

	class clienteControlador extends clienteModelo {

		/*--------- Controlador control campos cliente ---------*/
		public function control_campos_cliente_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$cliente=mainModel::limpiar_cadena($_POST['cliente_cliente_reg']);
					$contacto=mainModel::limpiar_cadena($_POST['cliente_contacto_reg']);
					$codigo=mainModel::limpiar_cadena($_POST['cliente_codigo_reg']);
					$titulo=mainModel::limpiar_cadena($_POST['cliente_titulo_reg']);
					$cuenta=mainModel::limpiar_cadena($_POST['cliente_cuenta_reg']);
					$nif=mainModel::limpiar_cadena($_POST['cliente_nif_reg']);
					$domicilio=mainModel::limpiar_cadena($_POST['cliente_domicilio_reg']);
					$poblacion=mainModel::limpiar_cadena($_POST['cliente_poblacion_reg']);
					$provincia=mainModel::limpiar_cadena($_POST['cliente_provincia_reg']);
					$cod_postal=mainModel::limpiar_cadena($_POST['cliente_cod_postal_reg']);
					$telefono=mainModel::limpiar_cadena($_POST['cliente_telefono_reg']);
					$movil=mainModel::limpiar_cadena($_POST['cliente_movil_reg']);
					$fax=mainModel::limpiar_cadena($_POST['cliente_fax_reg']);
					$email=mainModel::limpiar_cadena($_POST['cliente_email_reg']);
					$web=mainModel::limpiar_cadena($_POST['cliente_web_reg']);
					$observaciones=mainModel::limpiar_cadena($_POST['cliente_observaciones_reg']);
				}; break;

				case 'update': {
					$id = mainModel::decryption($_POST['cliente_id_up']);
					$id = mainModel::limpiar_cadena($id);

					$cliente=mainModel::limpiar_cadena($_POST['cliente_cliente_up']);
					$contacto=mainModel::limpiar_cadena($_POST['cliente_contacto_up']);
					$codigo=mainModel::limpiar_cadena($_POST['cliente_codigo_up']);
					$titulo=mainModel::limpiar_cadena($_POST['cliente_titulo_up']);
					$cuenta=mainModel::limpiar_cadena($_POST['cliente_cuenta_up']);
					$nif=mainModel::limpiar_cadena($_POST['cliente_nif_up']);
					$domicilio=mainModel::limpiar_cadena($_POST['cliente_domicilio_up']);
					$poblacion=mainModel::limpiar_cadena($_POST['cliente_poblacion_up']);
					$provincia=mainModel::limpiar_cadena($_POST['cliente_provincia_up']);
					$cod_postal=mainModel::limpiar_cadena($_POST['cliente_cod_postal_up']);
					$telefono=mainModel::limpiar_cadena($_POST['cliente_telefono_up']);
					$movil=mainModel::limpiar_cadena($_POST['cliente_movil_up']);
					$fax=mainModel::limpiar_cadena($_POST['cliente_fax_up']);
					$email=mainModel::limpiar_cadena($_POST['cliente_email_up']);
					$web=mainModel::limpiar_cadena($_POST['cliente_web_up']);
					$observaciones=mainModel::limpiar_cadena($_POST['cliente_observaciones_up']);
				}; break;

				case 'delete': {
					$id = mainModel::decryption($_POST['cliente_id_del']);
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

			/* comprobando el cliente en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_cliente = mainModel::ejecutar_consulta_simple("SELECT * FROM clientes WHERE id='$id'");
				if($check_cliente->rowCount() <= 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha encontrado el cliente en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_cliente->fetch();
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
				if($cliente==""){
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
				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}",$cliente)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo CLIENTE no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando cliente ==*/
			if($operacion == 'store' || ($operacion == 'update' && $cliente != $campos['cliente'])) {
				$check_client=mainModel::ejecutar_consulta_simple("SELECT cliente FROM clientes WHERE cliente='$cliente'");
				if($check_client->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El nombre del cliente introducido ya se encuentra registrado en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
			
			/*== Comprobando dependencias de otras tablas ==*/
			if($operacion == 'delete') {
				$check_albaran=mainModel::ejecutar_consulta_simple("SELECT cliente_id FROM albaranes WHERE cliente_id='$id' LIMIT 1");
				if($check_albaran->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El cliente existe en algún albarán y no puede eliminarse del sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				$check_albaran=mainModel::ejecutar_consulta_simple("SELECT cliente_id FROM facturas WHERE cliente_id='$id' LIMIT 1");
				if($check_albaran->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El cliente existe en alguna factura y no puede eliminarse del sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
		}

		/*--------- Controlador agregar cliente ---------*/
		public function agregar_cliente_controlador(){
			$this->control_campos_cliente_controlador("store");

			$cliente=mainModel::limpiar_cadena($_POST['cliente_cliente_reg']);
			$contacto=mainModel::limpiar_cadena($_POST['cliente_contacto_reg']);
			$codigo=mainModel::limpiar_cadena($_POST['cliente_codigo_reg']);
			$titulo=mainModel::limpiar_cadena($_POST['cliente_titulo_reg']);
			$cuenta=mainModel::limpiar_cadena($_POST['cliente_cuenta_reg']);
			$nif=mainModel::limpiar_cadena($_POST['cliente_nif_reg']);
			$domicilio=mainModel::limpiar_cadena($_POST['cliente_domicilio_reg']);
			$poblacion=mainModel::limpiar_cadena($_POST['cliente_poblacion_reg']);
			$provincia=mainModel::limpiar_cadena($_POST['cliente_provincia_reg']);
			$cod_postal=mainModel::limpiar_cadena($_POST['cliente_cod_postal_reg']);
			$telefono=mainModel::limpiar_cadena($_POST['cliente_telefono_reg']);
			$movil=mainModel::limpiar_cadena($_POST['cliente_movil_reg']);
			$fax=mainModel::limpiar_cadena($_POST['cliente_fax_reg']);
			$email=mainModel::limpiar_cadena($_POST['cliente_email_reg']);
			$web=mainModel::limpiar_cadena($_POST['cliente_web_reg']);
			$observaciones=mainModel::limpiar_cadena($_POST['cliente_observaciones_reg']);

			$datos_cliente_reg=["Cliente"=>$cliente,
				"Contacto"=>$contacto,
				"Codigo"=>$codigo,
				"Titulo"=>$titulo,
				"Cuenta"=>$cuenta,
				"Nif"=>$nif,
				"Domicilio"=>$domicilio,
				"Poblacion"=>$poblacion,
				"Provincia"=>$provincia,
				"Cod_Postal"=>$cod_postal,
				"Telefono"=>$telefono,
				"Movil"=>$movil,
				"Fax"=>$fax,
				"Email"=>$email,
				"Web"=>$web,
				"Observaciones"=>$observaciones];

			$agregar_cliente=clienteModelo::agregar_cliente_modelo($datos_cliente_reg);


			if($agregar_cliente->rowCount()==1){
				$alerta=["Alerta"=>"limpiar",
					"Titulo"=>"Cliente creado",
					"Texto"=>"Los datos del cliente han sido creados con éxito",
					"Tipo"=>"success"];
			}else{
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el cliente",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar clientes ---------*/
		public function paginador_cliente_controlador($pagina, $registros, $privilegio, $url, $campo_orden, $orden, $busqueda) {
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
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM clientes WHERE (cliente LIKE '%$busqueda%' OR codigo LIKE '%$busqueda%' OR nif LIKE '%$busqueda%' OR contacto LIKE '%$busqueda%') ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM clientes ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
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
				$contacto = $rows['contacto'];
				if($rows['telefono'] != '' || $rows['movil'] != '') {
					$contacto .= ' (';
					if($rows['telefono'] != '') {
						$contacto .= $rows['telefono'];
						if($rows['movil'] != '') {
							$contacto .= ' - ';
						}
					}
					if($rows['movil'] != '') {
						$contacto .= $rows['movil'];
					}
					$contacto .= ')';
				}

				$direccion = $rows['domicilio'].'<br/>'.$rows['cod_postal'].' '.$rows['poblacion'].' ('.$rows['provincia'].')';
				if($rows['email'] != '') {
					$direccion .= '<br/>'.$rows['email'];
				}
				$direccion = '<button type="button" class="btn btn-info" data-toggle="popover" data-trigger="hover" title="'.$rows['cliente'].'" data-html="true" data-content="'.$direccion.'"><i class="fas fa-info-circle"></i>';
				
				$listado[] = array(
					"contador" => $contador, 
					"id" => $rows['id'], 
					"codigo" => $rows['codigo'], 
					"nif" => $rows['nif'], 
					"cliente" => $rows['cliente'], 
					"contacto" => $contacto, 
					"direccion" => $direccion);
				$contador++;
			}
			
			/* estructura para la composición de la tabla */
			$configTabla = ["nom_tabla" => "cliente",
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

				"columnasDef" => [["#", "contador", "center", "5%", ""],
					["CODIGO", "codigo", "center", "10%", (($campo_orden == "codigo") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["NIF", "nif", "center", "10%",  (($campo_orden == "nif") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["CLIENTE", "cliente", "left", "35%",  (($campo_orden == "cliente") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["CONTACTO", "contacto", "left", "25%",  (($campo_orden == "contacto") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["DIRECCION", "direccion", "center", "5%", ""]],
				"datos" => $listado,
				"href_update" => "client-update",
				"ajax_delete" => "clienteAjax",
				"field_id_del" => "cliente_id_del"];
			return mainModel::composicion_tablas($configTabla);
		} /* Fin controlador */

		/*--------- Controlador eliminar cliente ---------*/
		public function eliminar_cliente_controlador() {
			$this->control_campos_cliente_controlador("delete");

			/* recibiendo id del cliente */
			$id = mainModel::decryption($_POST['cliente_id_del']);
			$id = mainModel::limpiar_cadena($id);

			$eliminar_cliente = clienteModelo::eliminar_cliente_modelo($id);
			
			if($eliminar_cliente->rowCount() == 1) {
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Cliente eliminado",
					"Texto"=>"El cliente ha sido eliminado del sistema satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido eliminar el cliente, por favor inténtelo de nuevo",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador datos del cliente ---------*/
		public function datos_cliente_controlador($tipo, $id) {
			$tipo = mainModel::limpiar_cadena($tipo);
			
			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);
			
			return clienteModelo::datos_cliente_modelo($tipo, $id);
		} /* Fin controlador */

		/*--------- Controlador actualizar cliente ---------*/
		public function actualizar_cliente_controlador() {
			$this->control_campos_cliente_controlador("update");

			// Recibiendo el id
			$id = mainModel::decryption($_POST['cliente_id_up']);
			$id = mainModel::limpiar_cadena($id);
			
			$cliente=mainModel::limpiar_cadena($_POST['cliente_cliente_up']);
			$contacto=mainModel::limpiar_cadena($_POST['cliente_contacto_up']);
			$codigo=mainModel::limpiar_cadena($_POST['cliente_codigo_up']);
			$titulo=mainModel::limpiar_cadena($_POST['cliente_titulo_up']);
			$cuenta=mainModel::limpiar_cadena($_POST['cliente_cuenta_up']);
			$nif=mainModel::limpiar_cadena($_POST['cliente_nif_up']);
			$domicilio=mainModel::limpiar_cadena($_POST['cliente_domicilio_up']);
			$poblacion=mainModel::limpiar_cadena($_POST['cliente_poblacion_up']);
			$provincia=mainModel::limpiar_cadena($_POST['cliente_provincia_up']);
			$cod_postal=mainModel::limpiar_cadena($_POST['cliente_cod_postal_up']);
			$telefono=mainModel::limpiar_cadena($_POST['cliente_telefono_up']);
			$movil=mainModel::limpiar_cadena($_POST['cliente_movil_up']);
			$fax=mainModel::limpiar_cadena($_POST['cliente_fax_up']);
			$email=mainModel::limpiar_cadena($_POST['cliente_email_up']);
			$web=mainModel::limpiar_cadena($_POST['cliente_web_up']);
			$observaciones=mainModel::limpiar_cadena($_POST['cliente_observaciones_up']);

			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_cliente_up=["ID"=>$id,
				"Cliente"=>$cliente,
				"Contacto"=>$contacto,
				"Codigo"=>$codigo,
				"Titulo"=>$titulo,
				"Cuenta"=>$cuenta,
				"Nif"=>$nif,
				"Domicilio"=>$domicilio,
				"Poblacion"=>$poblacion,
				"Provincia"=>$provincia,
				"Cod_Postal"=>$cod_postal,
				"Telefono"=>$telefono,
				"Movil"=>$movil,
				"Fax"=>$fax,
				"Email"=>$email,
				"Web"=>$web,
				"Observaciones"=>$observaciones];

			if(clienteModelo::actualizar_cliente_modelo($datos_cliente_up)){
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Cliente actualizado",
					"Texto"=>"Los datos del cliente han sido actualizados con éxito",
					"Tipo"=>"success"];
			}else{
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar el cliente",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */
	
	}