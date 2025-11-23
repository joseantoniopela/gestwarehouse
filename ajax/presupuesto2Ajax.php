<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['buscar_cliente']) || isset($_POST['id_agregar_cliente']) || isset($_POST['id_eliminar_cliente'])
	   || isset($_POST['buscar_producto']) || isset($_POST['id_agregar_producto']) || isset($_POST['id_eliminar_producto'])
	   || isset($_POST['presupuesto_fecha_reg']) || isset($_POST['presupuesto_id_up']) || isset($_POST['presupuesto_id_del']) 
	   || isset($_POST['id_eliminar_cliente_up']) || isset($_POST['id_eliminar_producto_up']) || isset($_POST['id_agregar_observaciones'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'presupuesto2Controlador.php');
		$ins_presupuesto = new presupuesto2Controlador();

		/*--------- Buscar cliente ---------*/
		if(isset($_POST['buscar_cliente'])) {
			echo $ins_presupuesto->buscar_cliente_presupuesto2_controlador();
		}

		/*--------- Agregar cliente ---------*/
		if(isset($_POST['id_agregar_cliente'])) {
			echo $ins_presupuesto->agregar_cliente_presupuesto2_controlador();
		}

		/*--------- Eliminar cliente ---------*/
		if(isset($_POST['id_eliminar_cliente'])) {
			echo $ins_presupuesto->eliminar_cliente_presupuesto2_controlador();
		}

		/*--------- Buscar produto ---------*/
		if(isset($_POST['buscar_producto'])) {
			echo $ins_presupuesto->buscar_producto_presupuesto2_controlador();
		}

		/*--------- Agregar producto ---------*/
		if(isset($_POST['id_agregar_producto'])) {
			echo $ins_presupuesto->agregar_producto_presupuesto2_controlador();
		}

		/*--------- Eliminar producto ---------*/
		if(isset($_POST['id_eliminar_producto'])) {
			echo $ins_presupuesto->eliminar_producto_presupuesto2_controlador();
		}

		/*--------- Agregar presupuesto ---------*/
		if(isset($_POST['presupuesto_fecha_reg'])) {
			echo $ins_presupuesto->agregar_presupuesto2_controlador();
		}

		/*--------- Actualizar presupuesto ---------*/
		if(isset($_POST['presupuesto_id_up'])) {
			echo $ins_presupuesto->actualizar_presupuesto2_controlador();
		}

		/*--------- Eliminar presupuesto ---------*/
		if(isset($_POST['presupuesto_id_del'])) {
			echo $ins_presupuesto->eliminar_presupuesto2_controlador();
		}

		/*--------- Eliminar cliente en update ---------*/
		if(isset($_POST['id_eliminar_cliente_up'])) {
			echo $ins_presupuesto->eliminar_cliente_update_presupuesto2_controlador();
		}

		/*--------- Eliminar producto en update ---------*/
		if(isset($_POST['id_eliminar_producto_up'])) {
			echo $ins_presupuesto->eliminar_producto_update_presupuesto2_controlador();
		}

		/*--------- Agregar observaciones ---------*/
		if(isset($_POST['id_agregar_observaciones'])) {
			echo $ins_presupuesto->agregar_observaciones_presupuesto2_controlador();
		}
	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}