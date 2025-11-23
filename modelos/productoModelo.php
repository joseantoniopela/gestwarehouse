<?php
	
	require_once __DIR__ . '/mainModel.php';

	class productoModelo extends mainModel {
		
		/*--------- Modelo agregar producto ---------*/
		protected static function agregar_producto_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO productos(id, producto, familia_id, codigo, unidad, precio, fecha_precio, costo, fecha_costo, iva_compra, iva_venta, baja, almacenable) VALUES(NULL, :Producto, :Familia_ID, :Codigo, :Unidad, :Precio, :Fecha_Precio, :Costo, :Fecha_Costo, :IVA_Compra, :IVA_Venta, :Baja, :Almacenable)");

			$sql->bindParam(":Producto",$datos['Producto']);
			$sql->bindParam(":Familia_ID",$datos['Familia_ID']);
			$sql->bindParam(":Codigo",$datos['Codigo']);
			$sql->bindParam(":Unidad",$datos['Unidad']);
			$sql->bindParam(":Precio",$datos['Precio']);
			$sql->bindParam(":Fecha_Precio",$datos['Fecha_Precio']);
			$sql->bindParam(":Costo",$datos['Costo']);
			$sql->bindParam(":Fecha_Costo",$datos['Fecha_Costo']);
			$sql->bindParam(":IVA_Compra",$datos['IVA_Compra']);
			$sql->bindParam(":IVA_Venta",$datos['IVA_Venta']);
			$sql->bindParam(":Baja",$datos['Baja']);
			$sql->bindParam(":Almacenable",$datos['Almacenable']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar producto ---------*/
		protected static function eliminar_producto_modelo($id) {
			$sql=mainModel::conectar()->prepare("DELETE FROM productos WHERE id=:ID");

			$sql->bindParam(":ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de producto ---------*/
		protected static function datos_producto_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM productos WHERE id=:ID");
				$sql->bindParam(":ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM productos");
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar producto ---------*/
		protected static function actualizar_producto_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE productos SET producto=:Producto, familia_id=:Familia_ID, codigo=:Codigo, unidad=:Unidad, precio=:Precio, fecha_precio=:Fecha_Precio, costo=:Costo, fecha_costo=:Fecha_Costo, iva_compra=:IVA_Compra, iva_venta=:IVA_Venta, baja=:Baja, almacenable=:Almacenable WHERE id=:ID");

			$sql->bindParam(":Producto",$datos['Producto']);
			$sql->bindParam(":Familia_ID",$datos['Familia_ID']);
			$sql->bindParam(":Codigo",$datos['Codigo']);
			$sql->bindParam(":Unidad",$datos['Unidad']);
			$sql->bindParam(":Precio",$datos['Precio']);
			$sql->bindParam(":Fecha_Precio",$datos['Fecha_Precio']);
			$sql->bindParam(":Costo",$datos['Costo']);
			$sql->bindParam(":Fecha_Costo",$datos['Fecha_Costo']);
			$sql->bindParam(":IVA_Compra",$datos['IVA_Compra']);
			$sql->bindParam(":IVA_Venta",$datos['IVA_Venta']);
			$sql->bindParam(":Baja",$datos['Baja']);
			$sql->bindParam(":Almacenable",$datos['Almacenable']);
			$sql->bindParam(":ID",$datos['ID']);

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo detalle stock de producto ---------*/
		protected static function detalle_stock_producto_modelo($id){
			$sql=mainModel::conectar()->prepare("(SELECT albaranes.fecha as fecha, 'V' as tipo, albaranes.cliente_id as id_externo, clientes.cliente as nombre, albaranes_detalle.cantidad as cantidad FROM clientes INNER JOIN ( (albaranes INNER JOIN albaranes_detalle ON albaranes.id = albaranes_detalle.albaran_id) ) ON clientes.id = albaranes.cliente_id WHERE albaranes_detalle.producto_id = :ID) UNION (SELECT stocks.fecha as fecha, 'C' as tipo, stocks.proveedor_id as id_externo, proveedores.proveedor as nombre, stocks_detalle.cantidad as cantidad FROM proveedores INNER JOIN ( (stocks INNER JOIN stocks_detalle ON stocks.id = stocks_detalle.stock_id) ) ON proveedores.id = stocks.proveedor_id WHERE stocks_detalle.producto_id = :ID) ORDER BY fecha DESC");
			$sql->bindParam(":ID", $id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo listado stock de producto ---------*/
		protected static function listado_stock_producto_modelo(){
			$sql=mainModel::conectar()->prepare("SELECT productos.id, productos.codigo, productos.producto, SUM(stocks_detalle.cantidad) as compras FROM productos, stocks_detalle WHERE productos.id = stocks_detalle.producto_id AND productos.almacenable = 1 GROUP BY productos.id ORDER BY productos.producto ASC");
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo compras de producto ---------*/
		protected static function compras_producto_modelo($id){
			$sql=mainModel::conectar()->prepare("SELECT SUM(stocks_detalle.cantidad) as compras FROM stocks_detalle WHERE stocks_detalle.producto_id = :ID");
			$sql->bindParam(":ID", $id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo ventas de producto ---------*/
		protected static function ventas_producto_modelo($id){
			$sql=mainModel::conectar()->prepare("SELECT SUM(albaranes_detalle.cantidad) as ventas FROM albaranes_detalle WHERE albaranes_detalle.producto_id = :ID");
			$sql->bindParam(":ID", $id);
			$sql->execute();

			return $sql;
		}

	}
