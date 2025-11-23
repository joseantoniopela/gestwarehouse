<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['token']) && isset($_POST['usuario'])){
		/*--------- Instancia al controlador ---------*/
		require_once "../".DIR_CONTROLLERS."loginControlador.php";
		$ins_login = new loginControlador();
		echo $ins_login->cerrar_sesion_controlador();
	}else{
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}