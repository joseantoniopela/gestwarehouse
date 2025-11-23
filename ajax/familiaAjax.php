<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['familia_familia_reg']) || isset($_POST['familia_id_up']) || isset($_POST['familia_id_del'])
	  || isset($_POST['producto_familia_id'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'familiaControlador.php');
		$ins_familia = new familiaControlador();

		/*--------- Agregar un familia ---------*/
		if(isset($_POST['familia_familia_reg'])) {
			echo $ins_familia->agregar_familia_controlador();
		}

		/*--------- Actualizar un familia ---------*/
		if(isset($_POST['familia_id_up'])) {
			echo $ins_familia->actualizar_familia_controlador();
		}
		
		/*--------- Eliminar un familia ---------*/
		if(isset($_POST['familia_id_del'])) {
			echo $ins_familia->eliminar_familia_controlador();
		}
		
		/*--------- Eliminar un familia ---------*/
		if(isset($_POST['producto_familia_id'])) {
			echo $ins_familia->ver_productos_familia_controlador();
		}

		
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}