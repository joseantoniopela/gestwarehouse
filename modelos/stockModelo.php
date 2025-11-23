<?php
	
	require_once __DIR__ . '/mainModel.php';

	class stockModelo extends mainModel {
		
		/*--------- Modelo agregar stock ---------*/
		protected static function agregar_stock_modelo($datos){
			$pdo = mainModel::conectar();
			$sql = $pdo->prepare("INSERT INTO stocks(id, proveedor_id, fecha, observaciones) VALUES (NULL, :Proveedor_ID, :Fecha, :Observaciones)");

			$sql->bindParam(":Proveedor_ID",$datos['Proveedor_ID']);
			$sql->bindParam(":Fecha",$datos['Fecha']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			
			$sql->execute();
			if($sql->rowCount() == 1) {
				return $pdo->lastInsertId();
			} else {
				return false;
			}
		}

		/*--------- Modelo agregar stock_detalle ---------*/
		protected static function agregar_stock_detalle_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO stocks_detalle(id, stock_id, producto_id, orden, cantidad) VALUES (NULL, :Stock_ID, :Producto_ID, :Orden, :Cantidad)");

			$sql->bindParam(":Stock_ID",$datos['Stock_ID']);
			$sql->bindParam(":Producto_ID",$datos['Producto_ID']);
			$sql->bindParam(":Orden",$datos['Orden']);
			$sql->bindParam(":Cantidad",$datos['Cantidad']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar stock ---------*/
		protected static function eliminar_stock_modelo($id, $tipo) {
			if($tipo=="Stock") {
				$sql=mainModel::conectar()->prepare("DELETE FROM stocks WHERE id=:Stock_ID");
			} elseif($tipo=="StockDetalle") {
				$sql=mainModel::conectar()->prepare("DELETE FROM stocks_detalle WHERE stock_id=:Stock_ID");
			}

			$sql->bindParam(":Stock_ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de stock ---------*/
		protected static function datos_stock_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM stocks WHERE id=:Stock_ID");
				$sql->bindParam(":Stock_ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT id FROM stocks");
			} elseif($tipo == "detalle") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM listado_stocks_detalle WHERE stock_id=:Stock_ID ORDER BY orden");
				$sql->bindParam(":Stock_ID", $id);
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar stock ---------*/
		protected static function actualizar_stock_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE stocks SET proveedor_id=:Proveedor_ID, fecha=:Fecha, observaciones=:Observaciones WHERE id=:ID)");

			$sql->bindParam(":Proveedor_ID",$datos['Proveedor_ID']);
			$sql->bindParam(":Fecha",$datos['Fecha']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			$sql->bindParam(":ID",$datos['ID']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar stock_detalle ---------*/
		protected static function actualizar_stock_detalle_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE stocks_detalle SET stock_id=:Stock_ID, producto_id=:Producto_ID, orden=:Orden, cantidad=:Cantidad WHERE id=:ID");

			$sql->bindParam(":Stock_ID",$datos['Stock_ID']);
			$sql->bindParam(":Producto_ID",$datos['Producto_ID']);
			$sql->bindParam(":Orden",$datos['Orden']);
			$sql->bindParam(":Cantidad",$datos['Cantidad']);
			$sql->bindParam(":ID",$datos['ID']);

			$sql->execute();
			return $sql;
		}

	}
