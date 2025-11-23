<?php
	$peticionAjax=true;
	require_once dirname(__DIR__) . '/config/DIRS.php';
	require_once project_path(DIR_CONFIG . 'APP.php');

	if(isset($_POST['buscar_cliente']) || isset($_POST['id_agregar_cliente']) || isset($_POST['id_eliminar_cliente'])
	   || isset($_POST['buscar_albaranes']) || isset($_POST['id_lista_albaranes']) || isset($_POST['id_eliminar_albaran'])
	   || isset($_POST['factura_fecha_reg']) || isset($_POST['factura_id_up']) || isset($_POST['factura_id_del'])
	   || isset($_POST['id_eliminar_cliente_up']) || isset($_POST['buscar_albaranes_up']) || isset($_POST['id_eliminar_albaran_up'])
	   || isset($_POST['id_agregar_observaciones'])) {

		/*--------- Instancia al controlador ---------*/
		require_once project_path(DIR_CONTROLLERS . 'facturaControlador.php');
		$ins_factura = new facturaControlador();

		/*--------- Buscar cliente ---------*/
		if(isset($_POST['buscar_cliente'])) {
			echo $ins_factura->buscar_cliente_factura_controlador();
		}

		/*--------- Agregar cliente ---------*/
		if(isset($_POST['id_agregar_cliente'])) {
			echo $ins_factura->agregar_cliente_factura_controlador();
		}

		/*--------- Eliminar cliente ---------*/
		if(isset($_POST['id_eliminar_cliente'])) {
			echo $ins_factura->eliminar_cliente_factura_controlador();
		}

		/*--------- Buscar albaran ---------*/
		if(isset($_POST['buscar_albaranes'])) {
			echo $ins_factura->buscar_albaranes_factura_controlador();
		}

		/*--------- Buscar albaran actualizar ---------*/
		if(isset($_POST['buscar_albaranes_up'])) {
			echo $ins_factura->buscar_albaranes_factura_controlador();
		}

		/*--------- Agregar albaranes ---------*/
		if(isset($_POST['id_lista_albaranes'])) {
			echo $ins_factura->agregar_albaranes_factura_controlador();
		}

		/*--------- Eliminar albaran ---------*/
		if(isset($_POST['id_eliminar_albaran'])) {
			echo $ins_factura->eliminar_albaran_factura_controlador();
		}

		/*--------- Agregar factura ---------*/
		if(isset($_POST['factura_fecha_reg'])) {
			echo $ins_factura->agregar_factura_controlador();
		}

		/*--------- Actualizar factura ---------*/
		if(isset($_POST['factura_id_up'])) {
			echo $ins_factura->actualizar_factura_controlador();
		}

		/*--------- Eliminar factura ---------*/
		if(isset($_POST['factura_id_del'])) {
			echo $ins_factura->eliminar_factura_controlador();
		}

		/*--------- Eliminar cliente en update ---------*/
		if(isset($_POST['id_eliminar_cliente_up'])) {
			echo $ins_factura->eliminar_cliente_update_factura_controlador();
		}

		/*--------- Eliminar albaran en update ---------*/
		if(isset($_POST['id_eliminar_albaran_up'])) {
			echo $ins_factura->eliminar_albaran_update_factura_controlador();
		}

		/*--------- Agregar observaciones ---------*/
		if(isset($_POST['id_agregar_observaciones'])) {
			echo $ins_factura->agregar_observaciones_factura_controlador();
		}

	} else {
		session_start(['name'=>APP_NAME]);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}