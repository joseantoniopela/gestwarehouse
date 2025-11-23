<?php
	
	require_once __DIR__ . '/mainModel.php';

	class facturaModelo extends mainModel {
		
		/*--------- Modelo agregar factura ---------*/
		protected static function agregar_factura_modelo($datos){
			$pdo = mainModel::conectar();
			$sql = $pdo->prepare("INSERT INTO facturas (id, ejercicio, num_factura, cliente_id, estado, fecha, banco_id, observaciones) VALUES (NULL, :Ejercicio, :Num_Factura, :Cliente_ID, :Estado, :Fecha, :Banco_ID, :Observaciones)");

			$sql->bindParam(":Ejercicio",$datos['Ejercicio']);
			$sql->bindParam(":Num_Factura",$datos['Num_Factura']);
			$sql->bindParam(":Cliente_ID",$datos['Cliente_ID']);
			$sql->bindParam(":Estado",$datos['Estado']);
			$sql->bindParam(":Fecha",$datos['Fecha']);
			$sql->bindParam(":Banco_ID",$datos['Banco_ID']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			
			$sql->execute();
			if($sql->rowCount() == 1) {
				return $pdo->lastInsertId();
			} else {
				return false;
			}
		}

		/*--------- Modelo agregar factura_detalle ---------*/
		protected static function agregar_factura_detalle_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO facturas_detalle (id, factura_id, albaran_id) VALUES (NULL, :Factura_ID, :Albaran_ID)");

			$sql->bindParam(":Factura_ID",$datos['Factura_ID']);
			$sql->bindParam(":Albaran_ID",$datos['Albaran_ID']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo asociar albaranes ---------*/
		protected static function asociar_factura_albaranes_modelo($datos){
			$sql=mainModel::conectar()->prepare("UPDATE albaranes SET factura_id=:Factura_ID WHERE id=:Albaran_ID");

			$sql->bindParam(":Factura_ID",$datos['Factura_ID']);
			$sql->bindParam(":Albaran_ID",$datos['Albaran_ID']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar factura ---------*/
		protected static function eliminar_factura_modelo($id, $tipo) {
			if($tipo=="Factura") {
				$sql=mainModel::conectar()->prepare("DELETE FROM facturas WHERE id=:Factura_ID");
			} elseif($tipo=="FacturaDetalle") {
				$sql=mainModel::conectar()->prepare("DELETE FROM facturas_detalle WHERE factura_id=:Factura_ID");
			} elseif($tipo=="Albaran") {
				$sql=mainModel::conectar()->prepare("UPDATE albaranes SET factura_id=0 WHERE factura_id=:Factura_ID");
			}

			$sql->bindParam(":Factura_ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de factura ---------*/
		protected static function datos_factura_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM listado_facturas WHERE id=:Factura_ID");
				$sql->bindParam(":Factura_ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT id FROM facturas");
			} elseif($tipo == "detalle") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM listado_facturas_detalle WHERE factura_id=:Factura_ID ORDER BY num_albaran ASC, fecha ASC");
				$sql->bindParam(":Factura_ID", $id);
			} elseif($tipo == "ultimo") {
				$sql=mainModel::conectar()->prepare("SELECT num_factura FROM facturas WHERE ejercicio=:Ejercicio ORDER BY num_factura DESC LIMIT 1");
				$sql->bindParam(":Ejercicio", $id);
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar factura ---------*/
		protected static function actualizar_factura_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE facturas SET ejercicio=:Ejercicio, num_factura=:Num_Factura, cliente_id=:Cliente_ID, estado=:Estado, fecha=:Fecha, banco_id=:Banco_ID, observaciones=:Observaciones WHERE id=:ID");

			$sql->bindParam(":Ejercicio",$datos['Ejercicio']);
			$sql->bindParam(":Num_Factura",$datos['Num_Factura']);
			$sql->bindParam(":Cliente_ID",$datos['Cliente_ID']);
			$sql->bindParam(":Estado",$datos['Estado']);
			$sql->bindParam(":Fecha",$datos['Fecha']);
			$sql->bindParam(":Banco_ID",$datos['Banco_ID']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			$sql->bindParam(":ID",$datos['ID']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar factura_detalle ---------*/
		protected static function actualizar_factura_detalle_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE facturas_detalle SET factura_id=:Factura_ID, albaran_id=:Albaran_ID WHERE id=:ID");

			$sql->bindParam(":Factura_ID",$datos['Factura_ID']);
			$sql->bindParam(":Albaran_ID",$datos['Albaran_ID']);
			$sql->bindParam(":ID",$datos['ID']);

			$sql->execute();
			return $sql;
		}

	}
