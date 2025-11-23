<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'empresaModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'empresaModelo.php');
	}

	class empresaControlador extends empresaModelo {

		/*--------- Controlador control campos empresa ---------*/
		public function control_campos_empresa_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$cif=mainModel::limpiar_cadena($_POST['empresa_cif_reg']);
					$nombre=mainModel::limpiar_cadena($_POST['empresa_nombre_reg']);
					$razon_social=mainModel::limpiar_cadena($_POST['empresa_razon_social_reg']);
					$direccion1=mainModel::limpiar_cadena($_POST['empresa_direccion1_reg']);
					$direccion2=mainModel::limpiar_cadena($_POST['empresa_direccion2_reg']);
					$poblacion=mainModel::limpiar_cadena($_POST['empresa_poblacion_reg']);
					$provincia=mainModel::limpiar_cadena($_POST['empresa_provincia_reg']);
					$cod_postal=mainModel::limpiar_cadena($_POST['empresa_cod_postal_reg']);
					$telefono1=mainModel::limpiar_cadena($_POST['empresa_telefono1_reg']);
					$telefono2=mainModel::limpiar_cadena($_POST['empresa_telefono2_reg']);
					$fax=mainModel::limpiar_cadena($_POST['empresa_fax_reg']);
					$email=mainModel::limpiar_cadena($_POST['empresa_email_reg']);
					$web=mainModel::limpiar_cadena($_POST['empresa_web_reg']);
				}; break;

				case 'update': {
					$id = mainModel::limpiar_cadena($_POST['empresa_id_up']);
					$cif=mainModel::limpiar_cadena($_POST['empresa_cif_up']);
					$nombre=mainModel::limpiar_cadena($_POST['empresa_nombre_up']);
					$razon_social=mainModel::limpiar_cadena($_POST['empresa_razon_social_up']);
					$direccion1=mainModel::limpiar_cadena($_POST['empresa_direccion1_up']);
					$direccion2=mainModel::limpiar_cadena($_POST['empresa_direccion2_up']);
					$poblacion=mainModel::limpiar_cadena($_POST['empresa_poblacion_up']);
					$provincia=mainModel::limpiar_cadena($_POST['empresa_provincia_up']);
					$cod_postal=mainModel::limpiar_cadena($_POST['empresa_cod_postal_up']);
					$telefono1=mainModel::limpiar_cadena($_POST['empresa_telefono1_up']);
					$telefono2=mainModel::limpiar_cadena($_POST['empresa_telefono2_up']);
					$fax=mainModel::limpiar_cadena($_POST['empresa_fax_up']);
					$email=mainModel::limpiar_cadena($_POST['empresa_email_up']);
					$web=mainModel::limpiar_cadena($_POST['empresa_web_up']);
				}; break;

				case 'delete': break;
					
				default: {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"Operación no válida",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}; break;

			}

			// comprobar la empresa en la BD
			if($operacion == 'update') {
				$check_company = mainModel::ejecutar_consulta_simple("SELECT * FROM empresas WHERE id='$id'");
				if($check_company->rowCount() <= 0) {
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se ha encontrado la empresa en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_company->fetch();
				}
			}

			/* Comprobar los privilegios */
			if($operacion == 'update') {
				if(!mainModel::privilegio_actualizar_vistas_controlador()) {
					exit();
				}
			}

			/*== comprobar campos vacios ==*/
			if($operacion == 'store' || $operacion == 'update') {
				if($cif=="" || $nombre=="" || $razon_social=="") {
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
				if(mainModel::verificar_datos("([a-z]|[A-Z]|[0-9])([-]{0,1})([0-9]{7})([0-9]{7}|[-]{0,1})([a-z]|[A-Z]|[0-9])",$cif)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo CIF no coincide con el formato solicitado (XXXXXXXX-X)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}",$nombre)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo NOMBRE DE LA EMPRESA no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}",$razon_social)){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo RAZÓN SOCIAL DE LA EMPRESA no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if($direccion1 != "") {
					if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}",$direccion1)){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo DIRECCIÓN DE LA EMPRESA no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}

				if($direccion2 != "") {
					if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}",$direccion2)){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo DIRECCIÓN ADICIONAL DE LA EMPRESA no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}

				if($poblacion != "") {
					if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}",$poblacion)){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo POBLACIÓN no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}

				if($provincia != "") {
					if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}",$provincia)){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo PROVINCIA no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}

				if($cod_postal != "") {
					if(mainModel::verificar_datos("[0-9]{5}",$cod_postal)){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo CÓDIGO POSTAL no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}

				if($telefono1 != "") {
					if(mainModel::verificar_datos("[0-9()+]{9,12}",$telefono1)){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo TELÉFONO 1 no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}

				if($telefono2 != "") {
					if(mainModel::verificar_datos("[0-9()+]{9,12}",$telefono2)){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo TELÉFONO 2 no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}

				if($fax != "") {
					if(mainModel::verificar_datos("[0-9()+]{9,12}",$fax)){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo FAX no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}

				if($email != "") {
					if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
						$alerta=["Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo E-MAIL no contiene un email válido (xxxxxxxx@xxxxxxxx.xxx)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}
			}

			/*== Comprobando empresas registradas ==*/
			if($operacion == 'store') {
				$check_company=mainModel::ejecutar_consulta_simple("SELECT id FROM empresas");
				if($check_company->rowCount()>=1){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"Ya existe una empresa registrada en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
		}

		/*--------- Controlador datos del empresa ---------*/
		public function datos_empresa_controlador() {
			return empresaModelo::datos_empresa_modelo();
		} /* Fin controlador */

		/*--------- Controlador agregar empresa ---------*/
		public function agregar_empresa_controlador() {
			$this->control_campos_empresa_controlador("store");

			$cif=mainModel::limpiar_cadena($_POST['empresa_cif_reg']);
			$nombre=mainModel::limpiar_cadena($_POST['empresa_nombre_reg']);
			$razon_social=mainModel::limpiar_cadena($_POST['empresa_razon_social_reg']);
			$direccion1=mainModel::limpiar_cadena($_POST['empresa_direccion1_reg']);
			$direccion2=mainModel::limpiar_cadena($_POST['empresa_direccion2_reg']);
			$poblacion=mainModel::limpiar_cadena($_POST['empresa_poblacion_reg']);
			$provincia=mainModel::limpiar_cadena($_POST['empresa_provincia_reg']);
			$cod_postal=mainModel::limpiar_cadena($_POST['empresa_cod_postal_reg']);
			$telefono1=mainModel::limpiar_cadena($_POST['empresa_telefono1_reg']);
			$telefono2=mainModel::limpiar_cadena($_POST['empresa_telefono2_reg']);
			$fax=mainModel::limpiar_cadena($_POST['empresa_fax_reg']);
			$email=mainModel::limpiar_cadena($_POST['empresa_email_reg']);
			$web=mainModel::limpiar_cadena($_POST['empresa_web_reg']);

			$datos_empresa_reg=["CIF"=>$cif,
				"Nombre"=>$nombre,
				"Razon_Social"=>$razon_social,
				"Direccion1"=>$direccion1,
				"Direccion2"=>$direccion2,
				"Poblacion"=>$poblacion,
				"Provincia"=>$provincia,
				"Cod_Postal"=>$cod_postal,
				"Telefono1"=>$telefono1,
				"Telefono2"=>$telefono2,
				"Fax"=>$fax,
				"Email"=>$email,
				"Web"=>$web];

			$agregar_empresa=empresaModelo::agregar_empresa_modelo($datos_empresa_reg);

			if($agregar_empresa->rowCount() == 1) {
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Empresa creada",
					"Texto"=>"Los datos de la empresa han sido creados con éxito",
					"Tipo"=>"success"];
			} else {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear la empresa",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador actualizar empresa ---------*/
		public function actualizar_empresa_controlador() {
			$this->control_campos_empresa_controlador("update");

			// Recibiendo el id
			$id = mainModel::limpiar_cadena($_POST['empresa_id_up']);
			
			$cif=mainModel::limpiar_cadena($_POST['empresa_cif_up']);
			$nombre=mainModel::limpiar_cadena($_POST['empresa_nombre_up']);
			$razon_social=mainModel::limpiar_cadena($_POST['empresa_razon_social_up']);
			$direccion1=mainModel::limpiar_cadena($_POST['empresa_direccion1_up']);
			$direccion2=mainModel::limpiar_cadena($_POST['empresa_direccion2_up']);
			$poblacion=mainModel::limpiar_cadena($_POST['empresa_poblacion_up']);
			$provincia=mainModel::limpiar_cadena($_POST['empresa_provincia_up']);
			$cod_postal=mainModel::limpiar_cadena($_POST['empresa_cod_postal_up']);
			$telefono1=mainModel::limpiar_cadena($_POST['empresa_telefono1_up']);
			$telefono2=mainModel::limpiar_cadena($_POST['empresa_telefono2_up']);
			$fax=mainModel::limpiar_cadena($_POST['empresa_fax_up']);
			$email=mainModel::limpiar_cadena($_POST['empresa_email_up']);
			$web=mainModel::limpiar_cadena($_POST['empresa_web_up']);

			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_empresa_up=["ID"=>$id,
				"CIF"=>$cif,
				"Nombre"=>$nombre,
				"Razon_Social"=>$razon_social,
				"Direccion1"=>$direccion1,
				"Direccion2"=>$direccion2,
				"Poblacion"=>$poblacion,
				"Provincia"=>$provincia,
				"Cod_Postal"=>$cod_postal,
				"Telefono1"=>$telefono1,
				"Telefono2"=>$telefono2,
				"Fax"=>$fax,
				"Email"=>$email,
				"Web"=>$web];

			if(empresaModelo::actualizar_empresa_modelo($datos_empresa_up)){
				$alerta=["Alerta"=>"recargar",
					"Titulo"=>"Empresa actualizada",
					"Texto"=>"Los datos de la empresa han sido actualizados con éxito",
					"Tipo"=>"success"];
			}else{
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar los datos de la empresa",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */
	
	}