<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['producto_producto_reg']) || isset($_POST['producto_id_up']) 
			|| isset($_POST['producto_id_del']) || isset($_POST['producto_id_stock'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'productoControlador.php');
		$ins_producto = new productoControlador();

		/*--------- Agregar un producto ---------*/
		if(isset($_POST['producto_producto_reg'])) {
			echo $ins_producto->agregar_producto_controlador();
		}

		/*--------- Actualizar un producto ---------*/
		if(isset($_POST['producto_id_up'])) {
			echo $ins_producto->actualizar_producto_controlador();
		}
		
		/*--------- Eliminar un producto ---------*/
		if(isset($_POST['producto_id_del'])) {
			echo $ins_producto->eliminar_producto_controlador();
		}
		
		/*--------- Detalle de stock de un producto ---------*/
		if(isset($_POST['producto_id_stock'])) {
			echo $ins_producto->detalle_stock_producto_controlador();
		}

		
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}