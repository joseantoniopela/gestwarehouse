<?php
	
	require_once __DIR__ . '/mainModel.php';

	class albaranModelo extends mainModel {
		/*--------- Modelo agregar albaran ---------*/
		protected static function agregar_albaran_modelo($datos){
			$num_albaran = intval($datos['Num_Albaran']);


			$pdo = mainModel::conectar();
			$sql = $pdo->prepare("INSERT INTO albaranes (id, ejercicio, num_serie, num_albaran, num_albaran2, cliente_id, factura_id, fecha, observaciones) VALUES (NULL, :Ejercicio, :Num_Serie, :Num_Albaran, :Num_Albaran2, :Cliente_ID, :Factura_ID, :Fecha, :Observaciones)");

			$sql->bindParam(":Ejercicio",$datos['Ejercicio']);
			$sql->bindParam(":Num_Serie",$datos['Num_Serie']);
			$sql->bindParam(":Num_Albaran",$datos['Num_Albaran']);
			$sql->bindParam(":Num_Albaran2",$datos['Num_Albaran2']);
			$sql->bindParam(":Cliente_ID",$datos['Cliente_ID']);
			$sql->bindParam(":Factura_ID",$datos['Factura_ID']);
			$sql->bindParam(":Fecha",$datos['Fecha']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			
			$sql->execute();
			if($sql->rowCount() == 1) {
				return $pdo->lastInsertId();
			} else {
				return false;
			}
		}

		/*--------- Modelo agregar albaran_detalle ---------*/
		protected static function agregar_albaran_detalle_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO albaranes_detalle (id, albaran_id, orden, producto_id, cantidad, precio, iva) VALUES (NULL, :Albaran_ID, :Orden, :Producto_ID, :Cantidad, :Precio, :IVA)");

			$sql->bindParam(":Albaran_ID",$datos['Albaran_ID']);
			$sql->bindParam(":Orden",$datos['Orden']);
			$sql->bindParam(":Producto_ID",$datos['Producto_ID']);
			$sql->bindParam(":Cantidad",$datos['Cantidad']);
			$sql->bindParam(":Precio",$datos['Precio']);
			$sql->bindParam(":IVA",$datos['IVA']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar albaran ---------*/
		protected static function eliminar_albaran_modelo($id, $tipo) {
			if($tipo=="Albaran") {
				$sql=mainModel::conectar()->prepare("DELETE FROM albaranes WHERE id=:Albaran_ID");
			} elseif($tipo=="AlbaranDetalle") {
				$sql=mainModel::conectar()->prepare("DELETE FROM albaranes_detalle WHERE albaran_id=:Albaran_ID");
			}

			$sql->bindParam(":Albaran_ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de albaran ---------*/
		protected static function datos_albaran_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM listado_albaranes WHERE id=:Albaran_ID");
				$sql->bindParam(":Albaran_ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT id FROM albaranes");
			} elseif($tipo == "detalle") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM listado_albaranes_detalle WHERE albaran_id=:Albaran_ID ORDER BY orden");
				$sql->bindParam(":Albaran_ID", $id);
			} elseif($tipo == "ultimo") {
				$sql=mainModel::conectar()->prepare("SELECT num_serie, num_albaran FROM albaranes ORDER BY ejercicio DESC, num_serie DESC, num_albaran DESC LIMIT 1");
				//$sql->bindParam(":Ejercicio", $id);
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar albaran ---------*/
		protected static function actualizar_albaran_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE albaranes SET ejercicio=:Ejercicio, num_serie=:Num_Serie, num_albaran=:Num_Albaran, num_albaran2=:Num_Albaran2, cliente_id=:Cliente_ID, factura_id=:Factura_ID, fecha=:Fecha, observaciones=:Observaciones WHERE id=:ID");

			$sql->bindParam(":Ejercicio",$datos['Ejercicio']);
			$sql->bindParam(":Num_Serie",$datos['Num_Serie']);
			$sql->bindParam(":Num_Albaran",$datos['Num_Albaran']);
			$sql->bindParam(":Num_Albaran2",$datos['Num_Albaran2']);
			$sql->bindParam(":Cliente_ID",$datos['Cliente_ID']);
			$sql->bindParam(":Factura_ID",$datos['Factura_ID']);
			$sql->bindParam(":Fecha",$datos['Fecha']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			$sql->bindParam(":ID",$datos['ID']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar albaran_detalle ---------*/
		protected static function actualizar_albaran_detalle_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE albaranes_detalle SET albaran_id=:Albaran_ID, orden=:Orden, producto_id=:Producto_ID, cantidad=:Cantidad, precio=:Precio, iva=:IVA WHERE id=:ID");

			$sql->bindParam(":Albaran_ID",$datos['Albaran_ID']);
			$sql->bindParam(":Orden",$datos['Orden']);
			$sql->bindParam(":Producto_ID",$datos['Producto_ID']);
			$sql->bindParam(":Cantidad",$datos['Cantidad']);
			$sql->bindParam(":Precio",$datos['Precio']);
			$sql->bindParam(":IVA",$datos['IVA']);
			$sql->bindParam(":ID",$datos['ID']);

			$sql->execute();
			return $sql;
		}

	}
