<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'loginModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'loginModelo.php');
	}

	class loginControlador extends loginModelo{

		/*--------- Controlador iniciar sesión ---------*/
		public function iniciar_sesion_controlador() {
			$usuario=mainModel::limpiar_cadena($_POST['usuario_log']);
			$clave=mainModel::limpiar_cadena($_POST['clave_log']);

			/*== comprobar campos vacíos ==*/
			if($usuario == "" || $clave == "") {
				echo '
					<script>
						Swal.fire({
							title: "Ocurrió un error inesperado",
							text: "No se han rellenado todos los campos requeridos",
							type: "error",
							confirmButtonText: "Aceptar"
						});
					</script>
				';
				exit();
			}

			/*== Verificando integridad de los datos ==*/
			if(mainModel::verificar_datos("[a-zA-Z0-9]{1,50}",$usuario)) {
				echo '
					<script>
						Swal.fire({
							title: "Ocurrió un error inesperado",
							text: "El NOMBRE DE USUARIO no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 50 de longitud)",
							type: "error",
							confirmButtonText: "Aceptar"
						});
					</script>
				';
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-Z0-9$@.-]{5,50}",$clave)) {
				echo '
					<script>
						Swal.fire({
							title: "Ocurrió un error inesperado",
							text: "La CONTRASEÑA no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 50 de longitud)",
							type: "error",
							confirmButtonText: "Aceptar"
						});
					</script>
				';
				exit();
			}
			
			$clave=mainModel::encryption($clave);
			
			$datos_login=["Usuario"=>$usuario,
				"Clave"=>$clave];
			
			$datos_cuenta=loginModelo::iniciar_sesion_modelo($datos_login);
			if($datos_cuenta->rowCount()==1) {
				$row=$datos_cuenta->fetch();
				
				session_start(['name'=>APP_NAME]);
				session_unset(); // liberamos los datos que pudieran existir en la sesión
				$_SESSION['id_gw']=$row['id'];
				$_SESSION['nombre_gw']=$row['nombre'];
				$_SESSION['apellidos_gw']=$row['apellidos'];
				$_SESSION['usuario_gw']=$row['usuario'];
				$_SESSION['privilegio_gw']=$row['privilegio'];
				$_SESSION['token_gw']=md5(uniqid(mt_rand(),true));

				if(headers_sent()) {
					echo "<script>window.location.href='".SERVERURL."home/';</script>";
				} else {
					return header("Location: ".SERVERURL."home/");
				}
			} else {
				echo '
					<script>
						Swal.fire({
							title: "Ocurrió un error inesperado",
							text: "El USUARIO y/o la CONTRASEÑA son incorrectos",
							type: "error",
							confirmButtonText: "Aceptar"
						});
					</script>
				';
			}
		} /* Fin controlador */

		/*--------- Controlador forzar cierre de sesión ---------*/
		public function forzar_cierre_sesion_controlador() {
			session_unset();
			session_destroy();
			if(headers_sent()) {
				echo "<script>window.location.href='".SERVERURL."login/';</script>";
			} else {
				return header("Location: ".SERVERURL."login/");
			}
		} /* Fin controlador */

		/*--------- Controlador cierre de sesión ---------*/
		public function cerrar_sesion_controlador() {
			session_start(['name'=>APP_NAME]);
			$token=mainModel::decryption($_POST['token']);
			$usuario=mainModel::decryption($_POST['usuario']);
			
			if($token==$_SESSION['token_gw'] && $usuario==$_SESSION['usuario_gw']) {
				session_unset();
				session_destroy();
				$alerta=["Alerta"=>"redireccionar",
					"URL"=>SERVERURL."login/"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se pudo cerrar la sesión en el sistema",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */
	}
