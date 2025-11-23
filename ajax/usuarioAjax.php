<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['usuario_usuario_reg']) || isset($_POST['usuario_id_up']) || isset($_POST['usuario_id_del'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'usuarioControlador.php');
		$ins_usuario = new usuarioControlador();

		/*--------- Agregar un usuario ---------*/
		if(isset($_POST['usuario_nombre_reg']) 
		   && isset($_POST['usuario_apellidos_reg']) 
		   && isset($_POST['usuario_usuario_reg']) 
		   && isset($_POST['usuario_clave_1_reg']) 
		   && isset($_POST['usuario_clave_2_reg'])) {
			echo $ins_usuario->agregar_usuario_controlador();
		}

		/*--------- Actualizar un usuario ---------*/
		if(isset($_POST['usuario_id_up'])) {
			echo $ins_usuario->actualizar_usuario_controlador();
		}
		
		/*--------- Eliminar un usuario ---------*/
		if(isset($_POST['usuario_id_del'])) {
			echo $ins_usuario->eliminar_usuario_controlador();
		}

		
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}