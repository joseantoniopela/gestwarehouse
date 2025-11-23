<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'proveedorModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'proveedorModelo.php');
	}

	class proveedorControlador extends proveedorModelo {

		/*--------- Controlador control campos proveedor ---------*/
		public function control_campos_proveedor_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$proveedor=mainModel::limpiar_cadena($_POST['proveedor_proveedor_reg']);
					$contacto=mainModel::limpiar_cadena($_POST['proveedor_contacto_reg']);
					$cuenta=mainModel::limpiar_cadena($_POST['proveedor_cuenta_reg']);
					$nif=mainModel::limpiar_cadena($_POST['proveedor_nif_reg']);
					$domicilio=mainModel::limpiar_cadena($_POST['proveedor_domicilio_reg']);
					$poblacion=mainModel::limpiar_cadena($_POST['proveedor_poblacion_reg']);
					$provincia=mainModel::limpiar_cadena($_POST['proveedor_provincia_reg']);
					$cod_postal=mainModel::limpiar_cadena($_POST['proveedor_cod_postal_reg']);
					$telefono=mainModel::limpiar_cadena($_POST['proveedor_telefono_reg']);
					$movil=mainModel::limpiar_cadena($_POST['proveedor_movil_reg']);
					$fax=mainModel::limpiar_cadena($_POST['proveedor_fax_reg']);
					$email=mainModel::limpiar_cadena($_POST['proveedor_email_reg']);
					$web=mainModel::limpiar_cadena($_POST['proveedor_web_reg']);
					$observaciones=mainModel::limpiar_cadena($_POST['proveedor_observaciones_reg']);
				}; break;

				case 'update': {
					$id = mainModel::decryption($_POST['proveedor_id_up']);
					$id = mainModel::limpiar_cadena($id);
					$proveedor=mainModel::limpiar_cadena($_POST['proveedor_proveedor_up']);
					$contacto=mainModel::limpiar_cadena($_POST['proveedor_contacto_up']);
					$cuenta=mainModel::limpiar_cadena($_POST['proveedor_cuenta_up']);
					$nif=mainModel::limpiar_cadena($_POST['proveedor_nif_up']);
					$domicilio=mainModel::limpiar_cadena($_POST['proveedor_domicilio_up']);
					$poblacion=mainModel::limpiar_cadena($_POST['proveedor_poblacion_up']);
					$provincia=mainModel::limpiar_cadena($_POST['proveedor_provincia_up']);
					$cod_postal=mainModel::limpiar_cadena($_POST['proveedor_cod_postal_up']);
					$telefono=mainModel::limpiar_cadena($_POST['proveedor_telefono_up']);
					$movil=mainModel::limpiar_cadena($_POST['proveedor_movil_up']);
					$fax=mainModel::limpiar_cadena($_POST['proveedor_fax_up']);
					$email=mainModel::limpiar_cadena($_POST['proveedor_email_up']);
					$web=mainModel::limpiar_cadena($_POST['proveedor_web_up']);
					$observaciones=mainModel::limpiar_cadena($_POST['proveedor_observaciones_up']);
				}; break;

				case 'delete': {
					$id = mainModel::decryption($_POST['proveedor_id_del']);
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

			/* comprobando el proveedor en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_supplier = mainModel::ejecutar_consulta_simple("SELECT * FROM proveedores WHERE id='$id'");
				if($check_supplier->rowCount() <= 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha encontrado el proveedor en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_supplier->fetch();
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
				if($proveedor==""){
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
				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}",$proveedor)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo proveedor no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando proveedor ==*/
			if($operacion == 'store' || ($operacion == 'update' && $proveedor != $campos['proveedor'])) {
				$check_supplier=mainModel::ejecutar_consulta_simple("SELECT proveedor FROM proveedores WHERE proveedor='$proveedor'");
				if($check_supplier->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El proveedor introducido ya se encuentra registrado en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando dependencias de otras tablas ==*/
			if($operacion == 'delete') {
				$check_stock=mainModel::ejecutar_consulta_simple("SELECT proveedor_id FROM stocks WHERE proveedor_id='$id' LIMIT 1");
				if($check_stock->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El proveedor existe en algún stock y no puede eliminarse del sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
		}

		/*--------- Controlador agregar proveedor ---------*/
		public function agregar_proveedor_controlador(){
			$this->control_campos_proveedor_controlador("store");

			$proveedor=mainModel::limpiar_cadena($_POST['proveedor_proveedor_reg']);
			$contacto=mainModel::limpiar_cadena($_POST['proveedor_contacto_reg']);
			$cuenta=mainModel::limpiar_cadena($_POST['proveedor_cuenta_reg']);
			$nif=mainModel::limpiar_cadena($_POST['proveedor_nif_reg']);
			$domicilio=mainModel::limpiar_cadena($_POST['proveedor_domicilio_reg']);
			$poblacion=mainModel::limpiar_cadena($_POST['proveedor_poblacion_reg']);
			$provincia=mainModel::limpiar_cadena($_POST['proveedor_provincia_reg']);
			$cod_postal=mainModel::limpiar_cadena($_POST['proveedor_cod_postal_reg']);
			$telefono=mainModel::limpiar_cadena($_POST['proveedor_telefono_reg']);
			$movil=mainModel::limpiar_cadena($_POST['proveedor_movil_reg']);
			$fax=mainModel::limpiar_cadena($_POST['proveedor_fax_reg']);
			$email=mainModel::limpiar_cadena($_POST['proveedor_email_reg']);
			$web=mainModel::limpiar_cadena($_POST['proveedor_web_reg']);
			$observaciones=mainModel::limpiar_cadena($_POST['proveedor_observaciones_reg']);

			$datos_proveedor_reg=["Proveedor"=>$proveedor,
				"Contacto"=>$contacto,
				"Cuenta"=>$cuenta,
				"Nif"=>$nif,
				"Domicilio"=>$domicilio,
				"Poblacion"=>$poblacion,
				"Provincia"=>$provincia,
				"Cod_postal"=>$cod_postal,
				"Telefono"=>$telefono,
				"Movil"=>$movil,
				"Fax"=>$fax,
				"Email"=>$email,
				"Web"=>$web,
				"Observaciones"=>$observaciones];

			$agregar_proveedor = proveedorModelo::agregar_proveedor_modelo($datos_proveedor_reg);


			if($agregar_proveedor->rowCount() == 1) {
				$alerta=["Alerta"=>"limpiar",
					"Titulo"=>"Proveedor creado",
					"Texto"=>"Los datos del proveedor han sido creados con éxito",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el proveedor",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar proveedores ---------*/
		public function paginador_proveedor_controlador($pagina, $registros, $privilegio, $url, $campo_orden, $orden, $busqueda) {
			$pagina=mainModel::limpiar_cadena($pagina);
			$registros=mainModel::limpiar_cadena($registros);
			$privilegio=mainModel::limpiar_cadena($privilegio);
			$url=mainModel::limpiar_cadena($url);
			$url=SERVERURL.$url."/";
			$campo_orden=mainModel::limpiar_cadena($campo_orden);
			$orden=mainModel::limpiar_cadena($orden);
			$busqueda=mainModel::limpiar_cadena($busqueda);
			
			$campo_orden = ($campo_orden != "") ? $campo_orden : "proveedor";
			$orden = ($orden != "") ? $orden : "ASC";
			
			$pagina = (isset($pagina) && $pagina > 0) ? (int) $pagina : 1;
			$inicio = ($pagina > 0) ? (($pagina*$registros)-$registros) : 0;
			
			if(isset($busqueda) && $busqueda != "") {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM proveedores WHERE (proveedor LIKE '%$busqueda%' OR nif LIKE '%$busqueda%' OR contacto LIKE '%$busqueda%') ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM proveedores ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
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
				$direccion = '<button type="button" class="btn btn-info" data-toggle="popover" data-trigger="hover" title="'.$rows['proveedor'].'" data-html="true" data-content="'.$direccion.'"><i class="fas fa-info-circle"></i>';
				
				$listado[] = array(
					"contador" => $contador, 
					"id" => $rows['id'], 
					"nif" => $rows['nif'], 
					"proveedor" => $rows['proveedor'], 
					"contacto" => $contacto, 
					"direccion" => $direccion);
				$contador++;
			}
			
			/* estructura para la composición de la tabla */
			$configTabla = ["nom_tabla" => "proveedor",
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
					["NIF", "nif", "center", "10%",  (($campo_orden == "nif") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["PROVEEDOR", "proveedor", "left", "45%",  (($campo_orden == "proveedor") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["CONTACTO", "contacto", "left", "25%",  (($campo_orden == "contacto") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["DIRECCION", "direccion", "center", "5%", ""]],
				"datos" => $listado,
				"href_update" => "supplier-update",
				"ajax_delete" => "proveedorAjax",
				"field_id_del" => "proveedor_id_del"];
			return mainModel::composicion_tablas($configTabla);
		} /* Fin controlador */

		/*--------- Controlador eliminar proveedor ---------*/
		public function eliminar_proveedor_controlador() {
			$this->control_campos_proveedor_controlador("delete");

			/* recibiendo id del proveedor */
			$id = mainModel::decryption($_POST['proveedor_id_del']);
			$id = mainModel::limpiar_cadena($id);
			
			$eliminar_proveedor = proveedorModelo::eliminar_proveedor_modelo($id);
			
			if($eliminar_proveedor->rowCount() == 1) {
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Proveedor eliminado",
					"Texto"=>"El proveedor ha sido eliminado del sistema satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido eliminar el proveedor, por favor inténtelo de nuevo",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador datos del proveedor ---------*/
		public function datos_proveedor_controlador($tipo, $id) {
			$tipo = mainModel::limpiar_cadena($tipo);
			
			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);
			
			return proveedorModelo::datos_proveedor_modelo($tipo, $id);
		} /* Fin controlador */

		/*--------- Controlador actualizar proveedor ---------*/
		public function actualizar_proveedor_controlador() {
			$this->control_campos_proveedor_controlador("update");

			// Recibiendo el id
			$id = mainModel::decryption($_POST['proveedor_id_up']);
			$id = mainModel::limpiar_cadena($id);
			
			$proveedor=mainModel::limpiar_cadena($_POST['proveedor_proveedor_up']);
			$contacto=mainModel::limpiar_cadena($_POST['proveedor_contacto_up']);
			$cuenta=mainModel::limpiar_cadena($_POST['proveedor_cuenta_up']);
			$nif=mainModel::limpiar_cadena($_POST['proveedor_nif_up']);
			$domicilio=mainModel::limpiar_cadena($_POST['proveedor_domicilio_up']);
			$poblacion=mainModel::limpiar_cadena($_POST['proveedor_poblacion_up']);
			$provincia=mainModel::limpiar_cadena($_POST['proveedor_provincia_up']);
			$cod_postal=mainModel::limpiar_cadena($_POST['proveedor_cod_postal_up']);
			$telefono=mainModel::limpiar_cadena($_POST['proveedor_telefono_up']);
			$movil=mainModel::limpiar_cadena($_POST['proveedor_movil_up']);
			$fax=mainModel::limpiar_cadena($_POST['proveedor_fax_up']);
			$email=mainModel::limpiar_cadena($_POST['proveedor_email_up']);
			$web=mainModel::limpiar_cadena($_POST['proveedor_web_up']);
			$observaciones=mainModel::limpiar_cadena($_POST['proveedor_observaciones_up']);

			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_proveedor_up=["ID"=>$id,
				"Proveedor"=>$proveedor,
				"Contacto"=>$contacto,
				"Cuenta"=>$cuenta,
				"Nif"=>$nif,
				"Domicilio"=>$domicilio,
				"Poblacion"=>$poblacion,
				"Provincia"=>$provincia,
				"Cod_postal"=>$cod_postal,
				"Telefono"=>$telefono,
				"Movil"=>$movil,
				"Fax"=>$fax,
				"Email"=>$email,
				"Web"=>$web,
				"Observaciones"=>$observaciones];

			if(proveedorModelo::actualizar_proveedor_modelo($datos_proveedor_up)){
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Proveedor actualizado",
					"Texto"=>"Los datos del proveedor han sido actualizados con éxito",
					"Tipo"=>"success"];
			}else{
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar el proveedor",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */
	
	}