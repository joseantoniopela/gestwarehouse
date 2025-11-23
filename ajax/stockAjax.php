<?php
	$peticionAjax = true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['buscar_proveedor']) || isset($_POST['id_agregar_proveedor']) || isset($_POST['id_eliminar_proveedor']) 
	   || isset($_POST['buscar_producto']) || isset($_POST['id_agregar_producto']) || isset($_POST['id_eliminar_producto']) 
	   || isset($_POST['stock_fecha_reg']) || isset($_POST['stock_id_up']) || isset($_POST['stock_id_del']) 
	   || isset($_POST['id_eliminar_proveedor_up']) || isset($_POST['id_eliminar_producto_up']) || isset($_POST['id_agregar_observaciones'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'stockControlador.php');
		$ins_stock = new stockControlador();

		/*--------- Buscar proveedor ---------*/
		if(isset($_POST['buscar_proveedor'])) {
			echo $ins_stock->buscar_proveedor_stock_controlador();
		}

		/*--------- Agregar proveedor ---------*/
		if(isset($_POST['id_agregar_proveedor'])) {
			echo $ins_stock->agregar_proveedor_stock_controlador();
		}

		/*--------- Eliminar proveedor ---------*/
		if(isset($_POST['id_eliminar_proveedor'])) {
			echo $ins_stock->eliminar_proveedor_stock_controlador();
		}

		/*--------- Buscar produto ---------*/
		if(isset($_POST['buscar_producto'])) {
			echo $ins_stock->buscar_producto_stock_controlador();
		}

		/*--------- Agregar producto ---------*/
		if(isset($_POST['id_agregar_producto'])) {
			echo $ins_stock->agregar_producto_stock_controlador();
		}

		/*--------- Eliminar producto ---------*/
		if(isset($_POST['id_eliminar_producto'])) {
			echo $ins_stock->eliminar_producto_stock_controlador();
		}

		/*--------- Agregar stock ---------*/
		if(isset($_POST['stock_fecha_reg'])) {
			echo $ins_stock->agregar_stock_controlador();
		}

		/*--------- Actualizar stock ---------*/
		if(isset($_POST['stock_id_up'])) {
			echo $ins_stock->actualizar_stock_controlador();
		}

		/*--------- Eliminar stock ---------*/
		if(isset($_POST['stock_id_del'])) {
			echo $ins_stock->eliminar_stock_controlador();
		}

		/*--------- Eliminar proveedor en update ---------*/
		if(isset($_POST['id_eliminar_proveedor_up'])) {
			echo $ins_stock->eliminar_proveedor_update_stock_controlador();
		}

		/*--------- Eliminar producto en update ---------*/
		if(isset($_POST['id_eliminar_producto_up'])) {
			echo $ins_stock->eliminar_producto_update_stock_controlador();
		}

		/*--------- Agregar observaciones ---------*/
		if(isset($_POST['id_agregar_observaciones'])) {
			echo $ins_stock->agregar_observaciones_stock_controlador();
		}

	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}