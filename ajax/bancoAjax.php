<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['banco_banco_reg']) || isset($_POST['banco_id_up']) || isset($_POST['banco_id_del'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'bancoControlador.php');
		$ins_banco = new bancoControlador();

		/*--------- Agregar un banco ---------*/
		if(isset($_POST['banco_banco_reg'])) {
			echo $ins_banco->agregar_banco_controlador();
		}

		/*--------- Actualizar un banco ---------*/
		if(isset($_POST['banco_id_up'])) {
			echo $ins_banco->actualizar_banco_controlador();
		}
		
		/*--------- Eliminar un banco ---------*/
		if(isset($_POST['banco_id_del'])) {
			echo $ins_banco->eliminar_banco_controlador();
		}

		
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}