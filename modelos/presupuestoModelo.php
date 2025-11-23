<?php
	
	require_once __DIR__ . '/mainModel.php';

	class presupuestoModelo extends mainModel {
		
		/*--------- Modelo agregar presupuesto ---------*/
		protected static function agregar_presupuesto_modelo($datos){
			$pdo = mainModel::conectar();
			$sql = $pdo->prepare("INSERT INTO presupuestos (id, ejercicio, num_presupuesto, cliente_id, fecha, observaciones) VALUES (NULL, :Ejercicio, :Num_Presupuesto, :Cliente_ID, :Fecha, :Observaciones)");

			$sql->bindParam(":Ejercicio",$datos['Ejercicio']);
			$sql->bindParam(":Num_Presupuesto",$datos['Num_Presupuesto']);
			$sql->bindParam(":Cliente_ID",$datos['Cliente_ID']);
			$sql->bindParam(":Fecha",$datos['Fecha']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			
			$sql->execute();
			if($sql->rowCount() == 1) {
				return $pdo->lastInsertId();
			} else {
				return false;
			}
		}

		/*--------- Modelo agregar presupuesto_detalle ---------*/
		protected static function agregar_presupuesto_detalle_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO presupuestos_detalle (id, presupuesto_id, orden, producto_id, cantidad, precio, iva) VALUES (NULL, :Presupuesto_ID, :Orden, :Producto_ID, :Cantidad, :Precio, :IVA)");

			$sql->bindParam(":Presupuesto_ID",$datos['Presupuesto_ID']);
			$sql->bindParam(":Orden",$datos['Orden']);
			$sql->bindParam(":Producto_ID",$datos['Producto_ID']);
			$sql->bindParam(":Cantidad",$datos['Cantidad']);
			$sql->bindParam(":Precio",$datos['Precio']);
			$sql->bindParam(":IVA",$datos['IVA']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar presupuesto ---------*/
		protected static function eliminar_presupuesto_modelo($id, $tipo) {
			if($tipo=="presupuesto") {
				$sql=mainModel::conectar()->prepare("DELETE FROM presupuestos WHERE id=:Presupuesto_ID");
			} elseif($tipo=="presupuestoDetalle") {
				$sql=mainModel::conectar()->prepare("DELETE FROM presupuestos_detalle WHERE presupuesto_id=:Presupuesto_ID");
			}

			$sql->bindParam(":Presupuesto_ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de presupuesto ---------*/
		protected static function datos_presupuesto_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM listado_presupuestos WHERE id=:Presupuesto_ID");
				$sql->bindParam(":Presupuesto_ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT id FROM presupuestos");
			} elseif($tipo == "detalle") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM listado_presupuestos_detalle WHERE presupuesto_id=:Presupuesto_ID ORDER BY orden");
				$sql->bindParam(":Presupuesto_ID", $id);
			} elseif($tipo == "ultimo") {
				$sql=mainModel::conectar()->prepare("SELECT num_presupuesto FROM presupuestos WHERE ejercicio=:Ejercicio ORDER BY num_presupuesto DESC LIMIT 1");
				$sql->bindParam(":Ejercicio", $id);
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar presupuesto ---------*/
		protected static function actualizar_presupuesto_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE presupuestos SET ejercicio=:Ejercicio, num_presupuesto=:Num_Presupuesto, cliente_id=:Cliente_ID, fecha=:Fecha, observaciones=:Observaciones WHERE id=:ID");

			$sql->bindParam(":Ejercicio",$datos['Ejercicio']);
			$sql->bindParam(":Num_Presupuesto",$datos['Num_Presupuesto']);
			$sql->bindParam(":Cliente_ID",$datos['Cliente_ID']);
			$sql->bindParam(":Fecha",$datos['Fecha']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			$sql->bindParam(":ID",$datos['ID']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar presupuesto_detalle ---------*/
		protected static function actualizar_presupuesto_detalle_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE presupuestos_detalle SET presupuesto_id=:Presupuesto_ID, orden=:Orden, producto_id=:Producto_ID, cantidad=:Cantidad, precio=:Precio, iva=:IVA WHERE id=:ID");

			$sql->bindParam(":Presupuesto_ID",$datos['Presupuesto_ID']);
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
