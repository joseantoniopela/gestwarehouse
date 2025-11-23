<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['buscar_cliente']) || isset($_POST['id_agregar_cliente']) || isset($_POST['id_eliminar_cliente'])
	   || isset($_POST['buscar_producto']) || isset($_POST['id_agregar_producto']) || isset($_POST['id_eliminar_producto'])
	   || isset($_POST['albaran_fecha_reg']) || isset($_POST['albaran_id_up']) || isset($_POST['albaran_id_del']) 
	   || isset($_POST['id_eliminar_cliente_up']) || isset($_POST['id_eliminar_producto_up']) || isset($_POST['id_agregar_observaciones'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'albaranControlador.php');
		$ins_albaran = new albaranControlador();

		/*--------- Buscar cliente ---------*/
		if(isset($_POST['buscar_cliente'])) {
			echo $ins_albaran->buscar_cliente_albaran_controlador();
		}

		/*--------- Agregar cliente ---------*/
		if(isset($_POST['id_agregar_cliente'])) {
			echo $ins_albaran->agregar_cliente_albaran_controlador();
		}

		/*--------- Eliminar cliente ---------*/
		if(isset($_POST['id_eliminar_cliente'])) {
			echo $ins_albaran->eliminar_cliente_albaran_controlador();
		}

		/*--------- Buscar produto ---------*/
		if(isset($_POST['buscar_producto'])) {
			echo $ins_albaran->buscar_producto_albaran_controlador();
		}

		/*--------- Agregar producto ---------*/
		if(isset($_POST['id_agregar_producto'])) {
			echo $ins_albaran->agregar_producto_albaran_controlador();
		}

		/*--------- Eliminar producto ---------*/
		if(isset($_POST['id_eliminar_producto'])) {
			echo $ins_albaran->eliminar_producto_albaran_controlador();
		}

		/*--------- Agregar albaran ---------*/
		if(isset($_POST['albaran_fecha_reg'])) {
			echo $ins_albaran->agregar_albaran_controlador();
		}

		/*--------- Actualizar albaran ---------*/
		if(isset($_POST['albaran_id_up'])) {
			echo $ins_albaran->actualizar_albaran_controlador();
		}

		/*--------- Eliminar albaran ---------*/
		if(isset($_POST['albaran_id_del'])) {
			echo $ins_albaran->eliminar_albaran_controlador();
		}

		/*--------- Eliminar cliente en update ---------*/
		if(isset($_POST['id_eliminar_cliente_up'])) {
			echo $ins_albaran->eliminar_cliente_update_albaran_controlador();
		}

		/*--------- Eliminar producto en update ---------*/
		if(isset($_POST['id_eliminar_producto_up'])) {
			echo $ins_albaran->eliminar_producto_update_albaran_controlador();
		}

		/*--------- Agregar observaciones ---------*/
		if(isset($_POST['id_agregar_observaciones'])) {
			echo $ins_albaran->agregar_observaciones_albaran_controlador();
		}
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}