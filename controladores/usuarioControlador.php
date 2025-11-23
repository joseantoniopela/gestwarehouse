<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'usuarioModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'usuarioModelo.php');
	}

	class usuarioControlador extends usuarioModelo {

		/*--------- Controlador control campos usuario ---------*/
		public function control_campos_usuario_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$nombre=mainModel::limpiar_cadena($_POST['usuario_nombre_reg']);
					$apellidos=mainModel::limpiar_cadena($_POST['usuario_apellidos_reg']);
					$usuario=mainModel::limpiar_cadena($_POST['usuario_usuario_reg']);
					$clave1=mainModel::limpiar_cadena($_POST['usuario_clave_1_reg']);
					$clave2=mainModel::limpiar_cadena($_POST['usuario_clave_2_reg']);
					$privilegio=mainModel::limpiar_cadena($_POST['usuario_privilegio_reg']);
				}; break;

				case 'update': {
					$id = mainModel::decryption($_POST['usuario_id_up']);
					$id = mainModel::limpiar_cadena($id);
					$nombre = mainModel::limpiar_cadena($_POST['usuario_nombre_up']);
					$apellidos = mainModel::limpiar_cadena($_POST['usuario_apellidos_up']);
					$usuario = mainModel::limpiar_cadena($_POST['usuario_usuario_up']);

					if(isset($_POST['usuario_privilegio_up'])) {
						$privilegio = mainModel::limpiar_cadena($_POST['usuario_privilegio_up']);
					} else {
						$privilegio = $campos['privilegio'];
					}

					$admin_usuario = mainModel::limpiar_cadena($_POST['usuario_admin']);
					$admin_clave = mainModel::limpiar_cadena($_POST['clave_admin']);

					$tipo_cuenta = mainModel::limpiar_cadena($_POST['tipo_cuenta']);
				}; break;

				case 'delete': {
					$id = mainModel::decryption($_POST['usuario_id_del']);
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

			/* comprobando el usuario principal */
			if($operacion == 'delete' && $id==1) {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se puede eliminar el usuario principal del sistema",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				exit();
			}
			
			/* comprobando el usuario en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_user = mainModel::ejecutar_consulta_simple("SELECT * FROM usuarios WHERE id='$id'");
				if($check_user->rowCount() <= 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha encontrado el usuario en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_user->fetch();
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
				if($nombre=="" || $apellidos=="" || $usuario=="" || $clave1=="" || $clave2=="" 
				   || ($operacion == 'update' && $admin_clave=="")){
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
				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}",$nombre)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo NOMBRE no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 50 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}",$apellidos)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo APELLIDOS no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 50 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
				if(mainModel::verificar_datos("[a-zA-Z0-9]{1,50}",$usuario)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo NOMBRE DE USUARIO no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 50 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if(mainModel::verificar_datos("[a-zA-Z0-9$@.-]{5,50}",$clave1) || mainModel::verificar_datos("[a-zA-Z0-9$@.-]{5,50}",$clave2)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El/Los campo/s CONTRASEÑA/S no coinciden con el formato solicitado (caracteres alfanuméricos de 5 a 50 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if($privilegio < 1 || $privilegio > 3) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El privilegio no corresponde con un valor válido",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
			
			if($operacion == 'update') {
				if(mainModel::verificar_datos("[a-zA-Z0-9]{1,50}",$admin_usuario)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"Su NOMBRE DE USUARIO no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 50 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if(mainModel::verificar_datos("[a-zA-Z0-9$@.-]{5,50}",$admin_clave)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"Su CONTRASEÑA no coincide con el formato solicitado (caracteres alfanuméricos de 5 a 50 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
				$admin_clave = mainModel::encryption($admin_clave);
			}

			/*== Comprobando usuario ==*/
			if($operacion == 'store' || ($operacion == 'update' && $usuario != $campos['usuario'])) {
				$check_user=mainModel::ejecutar_consulta_simple("SELECT usuario FROM usuarios WHERE usuario='$usuario'");
				if($check_user->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El NOMBRE DE USUARIO introducido ya se encuentra registrado en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando claves ==*/
			if($operacion == 'store') {
				if($clave1 != $clave2) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"Las claves que acaba de introducir no coinciden",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$clave = mainModel::encryption($clave1);
				}
			} elseif($operacion == 'update') {
				if($_POST['usuario_clave_nueva_1'] != "" || $_POST['usuario_clave_nueva_2'] != "") {
					if($_POST['usuario_clave_nueva_1'] != $_POST['usuario_clave_nueva_2']) {
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"Las nuevas claves introducidas no coinciden",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					} else {
						if(mainModel::verificar_datos("[a-zA-Z0-9$@.-]{5,50}",$_POST['usuario_clave_nueva_1']) 
						   || mainModel::verificar_datos("[a-zA-Z0-9$@.-]{5,50}",$_POST['usuario_clave_nueva_2'])) {
							$alerta=["Alerta"=>"simple",
								"Titulo"=>"Ocurrió un error inesperado",
								"Texto"=>"El/Los campo/s CONTRASEÑA/S no coinciden con el formato solicitado (caracteres alfanuméricos de 5 a 50 de longitud)",
								"Tipo"=>"error"];
							echo json_encode($alerta);
							exit();
						}
						$clave = mainModel::ecnryption($_POST['usuario_clave_nueva_1']);
					}
				} else {
					$clave = $campos['password'];
				}
			}

			/*== Comprobando privilegio ==*/
			if($operacion == 'store') {
				if($privilegio<1 || $privilegio>3){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El privilegio seleccionado no es válido",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando credenciales para actualizar datos ==*/
			if($operacion == 'update') {
				if($tipo_cuenta == "propia") {
					$check_cuenta=mainModel::ejecutar_consulta_simple("SELECT id FROM usuarios WHERE usuario='$admin_usuario' AND password='$admin_clave' AND id='$id'");
				} else {
					session_start(['name'=>APP_NAME]);
					if($_SESSION['privilegio_gw'] != 1) {
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"No tiene los permisos necesarios para realizar esta operación",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
					$check_cuenta=mainModel::ejecutar_consulta_simple("SELECT id FROM usuarios WHERE usuario='$admin_usuario' AND password='$admin_clave'");
				}
				if($check_cuenta->rowCount() <= 0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"Las credenciales introducidas (USUARIO Y/O CONTRASEÑA) son incorrectas",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
		}
		
		/*--------- Controlador agregar usuario ---------*/
		public function agregar_usuario_controlador() {
			$this->control_campos_usuario_controlador("store");

			$nombre=mainModel::limpiar_cadena($_POST['usuario_nombre_reg']);
			$apellidos=mainModel::limpiar_cadena($_POST['usuario_apellidos_reg']);
			$usuario=mainModel::limpiar_cadena($_POST['usuario_usuario_reg']);
			$clave1=mainModel::limpiar_cadena($_POST['usuario_clave_1_reg']);
			$clave2=mainModel::limpiar_cadena($_POST['usuario_clave_2_reg']);
			$privilegio=mainModel::limpiar_cadena($_POST['usuario_privilegio_reg']);

			$datos_usuario_reg=["Nombre"=>$nombre,
				"Apellidos"=>$apellidos,
				"Usuario"=>$usuario,
				"Clave"=>$clave,
				"Privilegio"=>$privilegio];

			$agregar_usuario = usuarioModelo::agregar_usuario_modelo($datos_usuario_reg);

			if($agregar_usuario->rowCount() == 1) {
				$alerta=["Alerta"=>"limpiar",
					"Titulo"=>"Usuario creado",
					"Texto"=>"Los datos del usuario han sido creados con éxito",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el usuario",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar usuarios ---------*/
		public function paginador_usuario_controlador($pagina, $registros, $id, $privilegio, $url, $campo_orden, $orden, $busqueda) {
			$pagina=mainModel::limpiar_cadena($pagina);
			$registros=mainModel::limpiar_cadena($registros);
			$id=mainModel::limpiar_cadena($id);
			$privilegio=mainModel::limpiar_cadena($privilegio);
			$url=mainModel::limpiar_cadena($url);
			$url=SERVERURL.$url."/";
			$campo_orden=mainModel::limpiar_cadena($campo_orden);
			$orden=mainModel::limpiar_cadena($orden);
			$busqueda=mainModel::limpiar_cadena($busqueda);
			
			$campo_orden = ($campo_orden != "") ? $campo_orden : "usuario";
			$orden = ($orden != "") ? $orden : "ASC";
			
			$pagina = (isset($pagina) && $pagina > 0) ? (int) $pagina : 1;
			$inicio = ($pagina > 0) ? (($pagina*$registros)-$registros) : 0;
			
			if(isset($busqueda) && $busqueda != "") {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM usuarios WHERE ((id != '$id' AND id != '1') AND (nombre LIKE '%$busqueda%' OR apellidos LIKE '%$busqueda%' OR usuario LIKE '%$busqueda%')) ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM usuarios WHERE id != '$id' AND id != '1' ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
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
				$listado[] = array(
					"contador" => $contador, 
					"id" => $rows['id'], 
					"nombre" => $rows['nombre'], 
					"apellidos" => $rows['apellidos'], 
					"usuario" => $rows['usuario']);
				$contador++;
			}

			/* estructura para la composición de la tabla */
			$configTabla = ["nom_tabla" => "usuario",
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
					["NOMBRE", "nombre", "left", "", (($campo_orden == "nombre") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["APELLIDOS", "apellidos", "left", "",  (($campo_orden == "apellidos") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["USUARIO", "usuario", "left", "15%",  (($campo_orden == "usuario") ? (($orden == "asc") ? "desc" : "asc") : "asc")]],
				"datos" => $listado,
				"href_update" => "user-update",
				"ajax_delete" => "usuarioAjax",
				"field_id_del" => "usuario_id_del"];
			return mainModel::composicion_tablas($configTabla);
		} /* Fin controlador */

		/*--------- Controlador eliminar usuario ---------*/
		public function eliminar_usuario_controlador() {
			$this->control_campos_usuario_controlador("delete");

			/* recibiendo id del usuario */
			$id = mainModel::decryption($_POST['usuario_id_del']);
			$id = mainModel::limpiar_cadena($id);
			
			$eliminar_usuario = usuarioModelo::eliminar_usuario_modelo($id);
			
			if($eliminar_usuario->rowCount() == 1) {
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Usuario eliminado",
					"Texto"=>"El usuario ha sido eliminado del sistema satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido eliminar el usuario, por favor inténtelo de nuevo",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador datos del usuario ---------*/
		public function datos_usuario_controlador($tipo, $id) {
			$tipo = mainModel::limpiar_cadena($tipo);
			
			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);
			
			return usuarioModelo::datos_usuario_modelo($tipo, $id);
		} /* Fin controlador */

		/*--------- Controlador actualizar usuario ---------*/
		public function actualizar_usuario_controlador() {
			$this->control_campos_usuario_controlador("update");

			// Recibiendo el id
			$id = mainModel::decryption($_POST['usuario_id_up']);
			$id = mainModel::limpiar_cadena($id);
			
			$nombre = mainModel::limpiar_cadena($_POST['usuario_nombre_up']);
			$apellidos = mainModel::limpiar_cadena($_POST['usuario_apellidos_up']);
			$usuario = mainModel::limpiar_cadena($_POST['usuario_usuario_up']);
			
			if(isset($_POST['usuario_privilegio_up'])) {
				$privilegio = mainModel::limpiar_cadena($_POST['usuario_privilegio_up']);
			} else {
				$privilegio = $campos['privilegio'];
			}
			
			$admin_usuario = mainModel::limpiar_cadena($_POST['usuario_admin']);
			$admin_clave = mainModel::limpiar_cadena($_POST['clave_admin']);
			
			$tipo_cuenta = mainModel::limpiar_cadena($_POST['tipo_cuenta']);

			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_usuario_up=["ID"=>$id,
				"Nombre"=>$nombre,
				"Apellidos"=>$apellidos,
				"Usuario"=>$usuario,
				"Clave"=>$clave,
				"Privilegio"=>$privilegio];

			if(usuarioModelo::actualizar_usuario_modelo($datos_usuario_up)){
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Usuario actualizado",
					"Texto"=>"Los datos del usuario han sido actualizados con éxito",
					"Tipo"=>"success"];
			}else{
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar el usuario",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */
	
	}