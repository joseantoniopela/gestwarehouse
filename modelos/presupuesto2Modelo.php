<?php
	
	require_once __DIR__ . '/mainModel.php';

	class presupuesto2Modelo extends mainModel {
		
		/*--------- Modelo agregar presupuesto2 ---------*/
		protected static function agregar_presupuesto2_modelo($datos){
			$pdo = mainModel::conectar();
			$sql = $pdo->prepare("INSERT INTO presupuestos2 (id, ejercicio, num_presupuesto, cliente_id, fecha, observaciones) VALUES (NULL, :Ejercicio, :Num_Presupuesto, :Cliente_ID, :Fecha, :Observaciones)");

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

		/*--------- Modelo agregar presupuesto2_detalle ---------*/
		protected static function agregar_presupuesto2_detalle_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO presupuestos2_detalle (id, presupuesto_id, orden, producto_id, cantidad, precio) VALUES (NULL, :Presupuesto_ID, :Orden, :Producto_ID, :Cantidad, :Precio)");

			$sql->bindParam(":Presupuesto_ID",$datos['Presupuesto_ID']);
			$sql->bindParam(":Orden",$datos['Orden']);
			$sql->bindParam(":Producto_ID",$datos['Producto_ID']);
			$sql->bindParam(":Cantidad",$datos['Cantidad']);
			$sql->bindParam(":Precio",$datos['Precio']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar presupuesto2 ---------*/
		protected static function eliminar_presupuesto2_modelo($id, $tipo) {
			if($tipo=="presupuesto2") {
				$sql=mainModel::conectar()->prepare("DELETE FROM presupuestos2 WHERE id=:Presupuesto_ID");
			} elseif($tipo=="presupuesto2Detalle") {
				$sql=mainModel::conectar()->prepare("DELETE FROM presupuestos2_detalle WHERE presupuesto_id=:Presupuesto_ID");
			}

			$sql->bindParam(":Presupuesto_ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de presupuesto2 ---------*/
		protected static function datos_presupuesto2_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM listado_presupuestos2 WHERE id=:Presupuesto_ID");
				$sql->bindParam(":Presupuesto_ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT id FROM presupuestos2");
			} elseif($tipo == "detalle") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM listado_presupuestos2_detalle WHERE presupuesto_id=:Presupuesto_ID ORDER BY orden");
				$sql->bindParam(":Presupuesto_ID", $id);
			} elseif($tipo == "ultimo") {
				$sql=mainModel::conectar()->prepare("SELECT num_presupuesto FROM presupuestos2 WHERE ejercicio=:Ejercicio ORDER BY num_presupuesto DESC LIMIT 1");
				$sql->bindParam(":Ejercicio", $id);
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar presupuesto2 ---------*/
		protected static function actualizar_presupuesto2_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE presupuestos2 SET ejercicio=:Ejercicio, num_presupuesto=:Num_Presupuesto, cliente_id=:Cliente_ID, fecha=:Fecha, observaciones=:Observaciones WHERE id=:ID");

			$sql->bindParam(":Ejercicio",$datos['Ejercicio']);
			$sql->bindParam(":Num_Presupuesto",$datos['Num_Presupuesto']);
			$sql->bindParam(":Cliente_ID",$datos['Cliente_ID']);
			$sql->bindParam(":Fecha",$datos['Fecha']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			$sql->bindParam(":ID",$datos['ID']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar presupuesto2_detalle ---------*/
		protected static function actualizar_presupuesto2_detalle_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE presupuestos2_detalle SET presupuesto_id=:Presupuesto_ID, orden=:Orden, producto_id=:Producto_ID, cantidad=:Cantidad, precio=:Precio WHERE id=:ID");

			$sql->bindParam(":Presupuesto_ID",$datos['Presupuesto_ID']);
			$sql->bindParam(":Orden",$datos['Orden']);
			$sql->bindParam(":Producto_ID",$datos['Producto_ID']);
			$sql->bindParam(":Cantidad",$datos['Cantidad']);
			$sql->bindParam(":Precio",$datos['Precio']);
			$sql->bindParam(":ID",$datos['ID']);

			$sql->execute();
			return $sql;
		}

	}
