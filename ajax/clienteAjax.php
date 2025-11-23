<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['cliente_cliente_reg']) || isset($_POST['cliente_id_up']) || isset($_POST['cliente_id_del'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'clienteControlador.php');
		$ins_cliente = new clienteControlador();

		/*--------- Agregar un cliente ---------*/
		if(isset($_POST['cliente_cliente_reg'])) {
			echo $ins_cliente->agregar_cliente_controlador();
		}

		/*--------- Actualizar un cliente ---------*/
		if(isset($_POST['cliente_id_up'])) {
			echo $ins_cliente->actualizar_cliente_controlador();
		}
		
		/*--------- Eliminar un cliente ---------*/
		if(isset($_POST['cliente_id_del'])) {
			echo $ins_cliente->eliminar_cliente_controlador();
		}

		
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}