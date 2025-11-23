<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['impuesto_impuesto_reg']) || isset($_POST['impuesto_id_up']) || isset($_POST['impuesto_id_del'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'impuestoControlador.php');
		$ins_impuesto = new impuestoControlador();

		/*--------- Agregar un impuesto ---------*/
		if(isset($_POST['impuesto_impuesto_reg'])) {
			echo $ins_impuesto->agregar_impuesto_controlador();
		}

		/*--------- Actualizar un impuesto ---------*/
		if(isset($_POST['impuesto_id_up'])) {
			echo $ins_impuesto->actualizar_impuesto_controlador();
		}
		
		/*--------- Eliminar un impuesto ---------*/
		if(isset($_POST['impuesto_id_del'])) {
			echo $ins_impuesto->eliminar_impuesto_controlador();
		}

		
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}