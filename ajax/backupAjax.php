<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['backup_store']) || isset($_POST['backup_restore'])) {
		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'backupControlador.php');
		$ins_backup = new backupControlador();

		/*--------- Realizar un backup ---------*/
		if(isset($_POST['backup_store'])) {
			echo $ins_backup->realizar_backup_controlador();
		}

		/*--------- Restaurar un backup ---------*/
		if(isset($_POST['backup_restore'])) {
			echo $ins_backup->restaurar_backup_controlador();
		}		
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}