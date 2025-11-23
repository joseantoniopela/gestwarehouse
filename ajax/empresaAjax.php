<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['empresa_cif_reg']) || isset($_POST['empresa_id_up']) || isset($_POST['empresa_id_del'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'empresaControlador.php');
		$ins_empresa = new empresaControlador();

		/*--------- Agregar un empresa ---------*/
		if(isset($_POST['empresa_cif_reg'])) {
			echo $ins_empresa->agregar_empresa_controlador();
		}

		/*--------- Actualizar un empresa ---------*/
		if(isset($_POST['empresa_id_up'])) {
			echo $ins_empresa->actualizar_empresa_controlador();
		}
		
		/*--------- Eliminar un empresa ---------*/
		if(isset($_POST['empresa_id_del'])) {
			echo $ins_empresa->eliminar_empresa_controlador();
		}

		
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}