<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['proveedor_proveedor_reg']) || isset($_POST['proveedor_id_up']) || isset($_POST['proveedor_id_del'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'proveedorControlador.php');
		$ins_proveedor = new proveedorControlador();

		/*--------- Agregar un proveedor ---------*/
		if(isset($_POST['proveedor_proveedor_reg'])) {
			echo $ins_proveedor->agregar_proveedor_controlador();
		}

		/*--------- Actualizar un proveedor ---------*/
		if(isset($_POST['proveedor_id_up'])) {
			echo $ins_proveedor->actualizar_proveedor_controlador();
		}
		
		/*--------- Eliminar un proveedor ---------*/
		if(isset($_POST['proveedor_id_del'])) {
			echo $ins_proveedor->eliminar_proveedor_controlador();
		}

		
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}