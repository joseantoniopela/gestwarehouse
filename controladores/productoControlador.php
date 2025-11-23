<?php

	if($peticionAjax) {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'productoModelo.php');
	} else {
		require_once dirname(__DIR__) . '/config/DIRS.php';
		require_once project_path(DIR_MODELS . 'productoModelo.php');
	}

	class productoControlador extends productoModelo {

		/*--------- Controlador control campos producto ---------*/
		public function control_campos_producto_controlador($operacion) {
			switch($operacion) {
				case 'store': {
					$producto=mainModel::limpiar_cadena($_POST['producto_producto_reg']);
					$familia_id=mainModel::limpiar_cadena($_POST['producto_familia_id_reg']);
					$codigo=mainModel::limpiar_cadena($_POST['producto_codigo_reg']);
					$unidad=mainModel::limpiar_cadena($_POST['producto_unidad_reg']);
					$precio=mainModel::limpiar_cadena($_POST['producto_precio_reg']);
					$precio=mainModel::formatear_numero_a_sql($precio);
					$fecha_precio=mainModel::limpiar_cadena($_POST['producto_fecha_precio_reg']);
					$fecha_precio=mainModel::formatear_fecha_a_sql($fecha_precio);
					$costo=mainModel::limpiar_cadena($_POST['producto_costo_reg']);
					$costo=mainModel::formatear_numero_a_sql($costo);
					$fecha_costo=mainModel::limpiar_cadena($_POST['producto_fecha_costo_reg']);
					$fecha_costo=mainModel::formatear_fecha_a_sql($fecha_costo);
					$iva_compra=mainModel::limpiar_cadena($_POST['producto_iva_compra_reg']);
					$iva_compra=mainModel::formatear_numero_a_sql($iva_compra);
					$iva_venta=mainModel::limpiar_cadena($_POST['producto_iva_venta_reg']);
					$iva_venta=mainModel::formatear_numero_a_sql($iva_venta);
					$baja=mainModel::limpiar_cadena($_POST['producto_baja_reg']);
					$almacenable=mainModel::limpiar_cadena($_POST['producto_almacenable_reg']);
				}; break;

				case 'update': {
					$id = mainModel::decryption($_POST['producto_id_up']);
					$id = mainModel::limpiar_cadena($id);
					$producto=mainModel::limpiar_cadena($_POST['producto_producto_up']);
					$familia_id=mainModel::limpiar_cadena($_POST['producto_familia_id_up']);
					$codigo=mainModel::limpiar_cadena($_POST['producto_codigo_up']);
					$unidad=mainModel::limpiar_cadena($_POST['producto_unidad_up']);
					$precio=mainModel::limpiar_cadena($_POST['producto_precio_up']);
					$precio=mainModel::formatear_numero_a_sql($precio);
					$fecha_precio=mainModel::limpiar_cadena($_POST['producto_fecha_precio_up']);
					$fecha_precio=mainModel::formatear_fecha_a_sql($fecha_precio);
					$costo=mainModel::limpiar_cadena($_POST['producto_costo_up']);
					$costo=mainModel::formatear_numero_a_sql($costo);
					$fecha_costo=mainModel::limpiar_cadena($_POST['producto_fecha_costo_up']);
					$fecha_costo=mainModel::formatear_fecha_a_sql($fecha_costo);
					$iva_compra=mainModel::limpiar_cadena($_POST['producto_iva_compra_up']);
					$iva_compra=mainModel::formatear_numero_a_sql($iva_compra);
					$iva_venta=mainModel::limpiar_cadena($_POST['producto_iva_venta_up']);
					$iva_venta=mainModel::formatear_numero_a_sql($iva_venta);
					$baja=mainModel::limpiar_cadena($_POST['producto_baja_up']);
					$almacenable=mainModel::limpiar_cadena($_POST['producto_almacenable_up']);
				}; break;

				case 'delete': {
					$id = mainModel::decryption($_POST['producto_id_del']);
					$id = mainModel::limpiar_cadena($id);
				}; break;
					
				default: {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"Operación no válida",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}; break;

			}

			/* comprobando el producto en BD */
			if($operacion == 'update' || $operacion == 'delete') {
				$check_producto = mainModel::ejecutar_consulta_simple("SELECT * FROM productos WHERE id='$id'");
				if($check_producto->rowCount() <= 0) {
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El producto no existe en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				} else {
					$campos = $check_producto->fetch();
				}
			}

			/* Comprobar los privilegios */
			if($operacion == 'delete') {
				if(!mainModel::privilegio_eliminar_vistas_controlador()) {
					exit();
				}
			} elseif($operacion == 'update') {
				if(!mainModel::privilegio_actualizar_vistas_controlador()) {
					exit();
				}
			}

			/*== comprobar campos vacios ==*/
			if($operacion == 'store' || $operacion == 'update') {
				if($producto=="" || $codigo=="" || $familia_id==""){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No se han rellenado todos los campos que son obligatorios",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Verificando integridad de los datos ==*/
			if($operacion == 'store' || $operacion == 'update') {
				if(mainModel::verificar_datos("[a-zA-Z0-9-.,]{1,10}",$codigo)){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo CÓDIGO no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}",$producto)){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo PRODUCTO no coincide con el formato solicitado (caracteres alfanuméricos de 1 a 100 de longitud)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if(mainModel::verificar_datos("[+-]?([0-9]+[.])?[0-9]+",$precio)){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo PRECIO no coincide con el formato solicitado (numérico con 2 decimales)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if(mainModel::verificar_datos("[+-]?([0-9]+[.])?[0-9]+",$costo)){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo COSTO no coincide con el formato solicitado (numérico con 2 decimales)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if(mainModel::verificar_datos("[-?\d+(?:.\d+)]{1,5}",$iva_compra)){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo IVA COMPRA no coincide con el formato solicitado (numérico con 2 decimales)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if(mainModel::verificar_datos("[-?\d+(?:.\d+)]{1,5}",$iva_venta)){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El campo IVA VENTA no coincide con el formato solicitado (numérico con 2 decimales)",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				if($fecha_precio != "") {
					if(mainModel::verificar_fecha($fecha_precio)){
						$alerta=[
							"Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo FECHA PRECIO no coincide con el formato solicitado (DD/MM/AAAA)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}

				if($fecha_costo != "") {
					if(mainModel::verificar_fecha($fecha_costo)){
						$alerta=[
							"Alerta"=>"simple",
							"Titulo"=>"Ocurrió un error inesperado",
							"Texto"=>"El campo FECHA COSTO no coincide con el formato solicitado (DD/MM/AAAA)",
							"Tipo"=>"error"];
						echo json_encode($alerta);
						exit();
					}
				}
			}

			/*== Comprobando codigo ==*/
/*			if($operacion == 'store' || ($operacion == 'update' && $codigo != $campos['codigo'])) {
				$check_code=mainModel::ejecutar_consulta_simple("SELECT codigo FROM productos WHERE codigo='$codigo'");
				if($check_code->rowCount()>0){
					$alerta=["Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El código introducido ya se encuentra registrado en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}*/

			/*== Comprobando producto ==*/
			if($operacion == 'store' || ($operacion == 'update' && strtoupper($producto) != strtoupper($campos['producto']))) {
				$check_product=mainModel::ejecutar_consulta_simple("SELECT producto FROM productos WHERE producto='$producto'");
				if($check_product->rowCount()>0){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El producto introducido ya se encuentra registrado en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}

			/*== Comprobando familia ==*/
			if($operacion == 'store' || ($operacion == 'update' && $familia_id != $campos['familia_id'])) {
				$check_family=mainModel::ejecutar_consulta_simple("SELECT id FROM familias WHERE id='$familia_id'");
				if($check_family->rowCount()<=0){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"La familia introducida no existe en el sistema",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}


			/*== Comprobando dependencias de otras tablas ==*/
			if($operacion == 'delete') {
				/*== Comprobando producto ==*/
				$check_stock=mainModel::ejecutar_consulta_simple("SELECT producto_id FROM stocks_detalle WHERE producto_id='$id' LIMIT 1");
				if($check_stock->rowCount()>0){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El producto existe en alguna entrada de stock y no puede eliminarse del sistema. Si quiere, puede darlo de baja",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				$check_presupuesto=mainModel::ejecutar_consulta_simple("SELECT producto_id FROM presupuestos_detalle WHERE producto_id='$id' LIMIT 1");
				if($check_presupuesto->rowCount()>0){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El producto existe en algún presupuesto y no puede eliminarse del sistema. Si quiere, puede darlo de baja",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}

				$check_albaran=mainModel::ejecutar_consulta_simple("SELECT producto_id FROM albaranes_detalle WHERE producto_id='$id' LIMIT 1");
				if($check_albaran->rowCount()>0){
					$alerta=[
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El producto existe en algún albarán y no puede eliminarse del sistema. Si quiere, puede darlo de baja",
						"Tipo"=>"error"];
					echo json_encode($alerta);
					exit();
				}
			}
		}

		/*--------- Controlador agregar producto ---------*/
		public function agregar_producto_controlador(){
			$this->control_campos_producto_controlador("store");

			$producto=mainModel::limpiar_cadena($_POST['producto_producto_reg']);
			$familia_id=mainModel::limpiar_cadena($_POST['producto_familia_id_reg']);
			$producto=mainModel::limpiar_cadena($_POST['producto_producto_reg']);
			$codigo=mainModel::limpiar_cadena($_POST['producto_codigo_reg']);
			$unidad=mainModel::limpiar_cadena($_POST['producto_unidad_reg']);
			$precio=mainModel::limpiar_cadena($_POST['producto_precio_reg']);
			$precio=mainModel::formatear_numero_a_sql($precio);
			$fecha_precio=mainModel::limpiar_cadena($_POST['producto_fecha_precio_reg']);
			$fecha_precio=mainModel::formatear_fecha_a_sql($fecha_precio);
			$costo=mainModel::limpiar_cadena($_POST['producto_costo_reg']);
			$costo=mainModel::formatear_numero_a_sql($costo);
			$fecha_costo=mainModel::limpiar_cadena($_POST['producto_fecha_costo_reg']);
			$fecha_costo=mainModel::formatear_fecha_a_sql($fecha_costo);
			$iva_compra=mainModel::limpiar_cadena($_POST['producto_iva_compra_reg']);
			$iva_compra=mainModel::formatear_numero_a_sql($iva_compra);
			$iva_venta=mainModel::limpiar_cadena($_POST['producto_iva_venta_reg']);
			$iva_venta=mainModel::formatear_numero_a_sql($iva_venta);
			$baja=mainModel::limpiar_cadena($_POST['producto_baja_reg']);
			$almacenable=mainModel::limpiar_cadena($_POST['producto_almacenable_reg']);

			$datos_producto_reg = [
				"Producto"=>$producto,
				"Familia_ID"=>$familia_id,
				"Codigo"=>$codigo,
				"Unidad"=>$unidad,
				"Precio"=>$precio,
				"Fecha_Precio"=>$fecha_precio,
				"Costo"=>$costo,
				"Fecha_Costo"=>$fecha_costo,
				"IVA_Compra"=>$iva_compra,
				"IVA_Venta"=>$iva_venta,
				"Baja"=>$baja,
				"Almacenable"=>$almacenable];

			$agregar_producto = productoModelo::agregar_producto_modelo($datos_producto_reg);


			if($agregar_producto->rowCount() == 1) {
				$alerta=[
					"Alerta"=>"limpiar",
					"Titulo"=>"Producto creado",
					"Texto"=>"Los datos del producto han sido creados con éxito",
					"Tipo"=>"success"];
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido crear el producto",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador paginar productos ---------*/
		public function paginador_producto_controlador($pagina, $registros, $privilegio, $url, $campo_orden, $orden, $familia_busqueda, $almacenable_busqueda, $busqueda) {
			$pagina=mainModel::limpiar_cadena($pagina);
			$registros=mainModel::limpiar_cadena($registros);
			$privilegio=mainModel::limpiar_cadena($privilegio);
			$url=mainModel::limpiar_cadena($url);
			$url=SERVERURL.$url."/";
			$campo_orden=mainModel::limpiar_cadena($campo_orden);
			$orden=mainModel::limpiar_cadena($orden);
			$familia_busqueda=mainModel::limpiar_cadena($familia_busqueda);
			$almacenable_busqueda=mainModel::limpiar_cadena($almacenable_busqueda);
			$busqueda=mainModel::limpiar_cadena($busqueda);
			
			$campo_orden = ($campo_orden != "") ? $campo_orden : "producto";
			$orden = ($orden != "") ? $orden : "ASC";
			
			$pagina = (isset($pagina) && $pagina > 0) ? (int) $pagina : 1;
			$inicio = ($pagina > 0) ? (($pagina*$registros)-$registros) : 0;

			$cadena_busqueda = "";
			if(isset($familia_busqueda) && $familia_busqueda != "") {
				$cadena_busqueda .= "familia_id = ".$familia_busqueda;
			}
			if(isset($almacenable_busqueda) && $almacenable_busqueda != "") {
				$cadena_busqueda .= ($cadena_busqueda != "") ? " AND " : "";
				$cadena_busqueda .= "almacenable = ".$almacenable_busqueda;
			}
			if(isset($busqueda) && $busqueda != "") {
				$cadena_busqueda .= ($cadena_busqueda != "") ? " AND " : "";
				$cadena_busqueda .= "((producto LIKE '%$busqueda%') OR ";
				$cadena_busqueda .= "(codigo LIKE '%$busqueda%'))";
			}

			if($cadena_busqueda != "") {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM listado_productos WHERE ".$cadena_busqueda." ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
			} else {
				$consulta = "SELECT SQL_CALC_FOUND_ROWS * FROM listado_productos ORDER BY ".$campo_orden." ".$orden." LIMIT $inicio, $registros";
			}
			
			$conexion = mainModel::conectar();
			$datos = $conexion->query($consulta);
			$datos = $datos->fetchAll();
			
			$total = $conexion->query("SELECT FOUND_ROWS()");
			$total = (int) $total->fetchColumn();
			
			$Npaginas = ceil($total/$registros);

			/* se procesan los datos para adaptar la salida */
			$listado = array();
			$contador = $inicio+1;
			foreach($datos as $rows) {
				// Se comprueba si el producto lleva control de stock
				$producto_stock = '---';
				if($rows['almacenable'] == '1') {
					$stockPositivo = productoModelo::compras_producto_modelo($rows['id']);
					$stockPositivo = $stockPositivo->fetchColumn();

					$stockNegativo = productoModelo::ventas_producto_modelo($rows['id']);
					$stockNegativo = $stockNegativo->fetchColumn();

					$producto_stock = number_format($stockPositivo-$stockNegativo,2,',','.');
				}
				/* se readaptan los campos */
				$listado[] = array(
					"contador" => $contador, 
					"id" => $rows['id'], 
					"codigo" => $rows['codigo'], 
					"producto" => $rows['producto'], 
					"familia" => $rows['familia'],
					"precio" => number_format($rows['precio'],2,',','.'),
					"stock" => $producto_stock,
					"almacenable" => $rows['almacenable']
				);
				$contador++;
			}
			
			/* estructura para la composición de la tabla */
			$configTabla = [
				"nom_tabla" => "producto",
				"privilegio" => $privilegio,
				"url" => $url,
				"campo_orden" => $campo_orden,
				"orden" => $orden,
				"familia" => $familia_busqueda,
				"busqueda" => $busqueda,
				"pagina" => $pagina,
				"registros" => $registros,
				"inicio" => $inicio,
				"total" => $total,
				"num_paginas" => $Npaginas,
				"campo_clave" => "id",

				"columnasDef" => [
					["#", "contador", "center", "5%", ""],
					["CODIGO", "codigo", "center", "10%", (($campo_orden == "codigo") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["PRODUCTO", "producto", "left", "35%",  (($campo_orden == "producto") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["FAMILIA", "familia", "left", "20%",  (($campo_orden == "familia") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["PRECIO (€)", "precio", "right", "10%",  (($campo_orden == "precio") ? (($orden == "asc") ? "desc" : "asc") : "asc")],
					["STOCK", "stock", "right", "10%",  ""]
				],
				"datos" => $listado,
				"href_update" => "product-update",
				"ajax_delete" => "productoAjax",
				"field_id_del" => "producto_id_del",
				"ajax_stock_detalle" => "productoAjax",
				"field_id_stock_detalle" => "producto_id_stock_detalle"];
			return mainModel::composicion_tablas($configTabla);
		} /* Fin controlador */

		/*--------- Controlador eliminar producto ---------*/
		public function eliminar_producto_controlador() {
			$this->control_campos_producto_controlador("delete");

			/* recibiendo id del producto */
			$id = mainModel::decryption($_POST['producto_id_del']);
			$id = mainModel::limpiar_cadena($id);
			
			$eliminar_producto = productoModelo::eliminar_producto_modelo($id);
			
			if($eliminar_producto->rowCount() == 1) {
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Producto eliminado",
					"Texto"=>"El producto ha sido eliminado del sistema satisfactoriamente",
					"Tipo"=>"success"];
			} else {
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido eliminar el producto, por favor inténtelo de nuevo",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador datos del producto ---------*/
		public function datos_producto_controlador($tipo, $id) {
			$tipo = mainModel::limpiar_cadena($tipo);
			
			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);
			
			return productoModelo::datos_producto_modelo($tipo, $id);
		} /* Fin controlador */

		/*--------- Controlador actualizar producto ---------*/
		public function actualizar_producto_controlador() {
			$this->control_campos_producto_controlador("update");

			// Recibiendo el id
			$id = mainModel::decryption($_POST['producto_id_up']);
			$id = mainModel::limpiar_cadena($id);
			
			$producto=mainModel::limpiar_cadena($_POST['producto_producto_up']);
			$familia_id=mainModel::limpiar_cadena($_POST['producto_familia_id_up']);
			$producto=mainModel::limpiar_cadena($_POST['producto_producto_up']);
			$codigo=mainModel::limpiar_cadena($_POST['producto_codigo_up']);
			$unidad=mainModel::limpiar_cadena($_POST['producto_unidad_up']);
			$precio=mainModel::limpiar_cadena($_POST['producto_precio_up']);
			$precio=mainModel::formatear_numero_a_sql($precio);
			$fecha_precio=mainModel::limpiar_cadena($_POST['producto_fecha_precio_up']);
			$fecha_precio=mainModel::formatear_fecha_a_sql($fecha_precio);
			$costo=mainModel::limpiar_cadena($_POST['producto_costo_up']);
			$costo=mainModel::formatear_numero_a_sql($costo);
			$fecha_costo=mainModel::limpiar_cadena($_POST['producto_fecha_costo_up']);
			$fecha_costo=mainModel::formatear_fecha_a_sql($fecha_costo);
			$iva_compra=mainModel::limpiar_cadena($_POST['producto_iva_compra_up']);
			$iva_compra=mainModel::formatear_numero_a_sql($iva_compra);
			$iva_venta=mainModel::limpiar_cadena($_POST['producto_iva_venta_up']);
			$iva_venta=mainModel::formatear_numero_a_sql($iva_venta);
			$baja=mainModel::limpiar_cadena($_POST['producto_baja_up']);
			$almacenable=mainModel::limpiar_cadena($_POST['producto_almacenable_up']);

			
			/*== Preparando datos para enviarlos al modelo ==*/
			$datos_producto_up = ["ID"=>$id,
				"Producto"=>$producto,
				"Familia_ID"=>$familia_id,
				"Producto"=>$producto,
				"Codigo"=>$codigo,
				"Unidad"=>$unidad,
				"Precio"=>$precio,
				"Fecha_Precio"=>$fecha_precio,
				"Costo"=>$costo,
				"Fecha_Costo"=>$fecha_costo,
				"IVA_Compra"=>$iva_compra,
				"IVA_Venta"=>$iva_venta,
				"Baja"=>$baja,
				"Almacenable"=>$almacenable];

			if(productoModelo::actualizar_producto_modelo($datos_producto_up)){
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Producto actualizado",
					"Texto"=>"Los datos del producto han sido actualizados con éxito",
					"Tipo"=>"success"];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No se ha podido actualizar el producto",
					"Tipo"=>"error"];
			}
			echo json_encode($alerta);
		} /* Fin controlador */

		/*--------- Controlador detalle stock producto ---------*/
		public function detalle_stock_producto_controlador() {
			/* recibiendo id del producto */
			$id = mainModel::decryption($_POST['producto_id_stock']);
			$id = mainModel::limpiar_cadena($id);
			
			$detalle_stock_producto = productoModelo::detalle_stock_producto_modelo($id);
			$detalle_stock_producto = $detalle_stock_producto->fetchAll();
			
			/* se procesan los datos para adaptar la salida */
			$tabla = "";

			$tabla .= '<div class="table-responsive tabla-listado" id="stock_detalle_tabla">';
			$tabla .= '<table class="table table-dark table-sm">';
			$tabla .= '<thead>';
			$tabla .= '<tr class="text-center roboto-medium">';
				$tabla .= '<th width="5%">#</th>';
				$tabla .= '<th width="10%">FECHA</th>';
				$tabla .= '<th width="10%">TIPO</th>';
				$tabla .= '<th width="65%">NOMBRE</th>';
				$tabla .= '<th width="10%">CANTIDAD</th>';
			$tabla .= '</tr>';
			$tabla .= '</thead>';

			$tabla .= '<tbody>';
			$contador = 1;
			$cantidadTotal = 0;
			foreach($detalle_stock_producto as $rows) {
				$tabla .= '<tr class="text-center '.(($rows['tipo'] == "V") ? "alert alert-danger" : "alert alert-primary").'">';
					$tabla .= '<td>'.$contador.'</td>';
					$tabla .= '<td>'.date("d/m/Y", strtotime($rows['fecha'])).'</td>';
					$tabla .= '<td>'.(($rows['tipo'] == "V") ? "Venta" : "Compra").'</td>';
					$tabla .= '<td class="text-left">'.$rows['nombre'].'</td>';
					$tabla .= '<td class="text-right">'.(($rows['tipo'] == "V") ? "-" : "").number_format($rows['cantidad'],2,',','.').'</td>';
				$tabla .= '</tr>';
				$contador++;

				if($rows['tipo'] == "V") {
					$cantidadTotal -= $rows['cantidad'];
				} else {
					$cantidadTotal += $rows['cantidad'];
				}
			}
			$tabla .= '</tbody>';

			$tabla .= '<tfoot class="alert alert-secondary">';
			$tabla .= '<tr class="text-right">';
				$tabla .= '<th colspan="4">TOTAL</th>';
				$tabla .= '<th>'.number_format($cantidadTotal,2,',','.').'</th>';
			$tabla .= '</tr>';
			$tabla .= '</tfoot>';

			$tabla .= '</table>';
				
			echo $tabla;
		} /* Fin controlador */

		/*--------- Controlador listado stock producto ---------*/
		public function listado_stock_producto_controlador() {
			/* recibiendo clave del producto */
			$id = mainModel::decryption($_GET['id']);
			$id = mainModel::limpiar_cadena($id);

			$listado = [];

			if($id == 'stock_list') {
				$listado_stock_producto = productoModelo::listado_stock_producto_modelo();
				$listado_stock_producto = $listado_stock_producto->fetchAll();

				foreach($listado_stock_producto as $rows) {
					$stockPositivo = productoModelo::compras_producto_modelo($rows['id']);
					$stockPositivo = $stockPositivo->fetchColumn();

					$stockNegativo = productoModelo::ventas_producto_modelo($rows['id']);
					$stockNegativo = $stockNegativo->fetchColumn();

					$producto_stock = number_format($stockPositivo-$stockNegativo,2,',','.');

					$listado[] = [
						"producto_id" => $rows['id'],
						"codigo" => $rows['codigo'],
						"producto" => $rows['producto'],
						"stock_actual" => $producto_stock
						];
				}
			}

			return $listado;
		} /* Fin controlador */
	
	}