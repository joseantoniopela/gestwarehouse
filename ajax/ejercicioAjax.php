<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['ejercicio_ejercicio_reg']) || isset($_POST['ejercicio_id_up']) || isset($_POST['ejercicio_id_del'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
		$ins_ejercicio = new ejercicioControlador();

		/*--------- Agregar un ejercicio ---------*/
		if(isset($_POST['ejercicio_ejercicio_reg'])) {
			echo $ins_ejercicio->agregar_ejercicio_controlador();
		}

		/*--------- Actualizar un ejercicio ---------*/
		if(isset($_POST['ejercicio_id_up'])) {
			echo $ins_ejercicio->actualizar_ejercicio_controlador();
		}
		
		/*--------- Eliminar un ejercicio ---------*/
		if(isset($_POST['ejercicio_id_del'])) {
			echo $ins_ejercicio->eliminar_ejercicio_controlador();
		}
		
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}