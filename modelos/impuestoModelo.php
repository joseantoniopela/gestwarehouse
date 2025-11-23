<?php
	
	require_once __DIR__ . '/mainModel.php';

	class impuestoModelo extends mainModel {
		
		/*--------- Modelo agregar impuesto ---------*/
		protected static function agregar_impuesto_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO tipos_iva(id, tipo, descripcion) VALUES(NULL, :Tipo, :Descripcion)");

			$sql->bindParam(":Tipo",$datos['Tipo']);
			$sql->bindParam(":Descripcion",$datos['Descripcion']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar impuesto ---------*/
		protected static function eliminar_impuesto_modelo($id) {
			$sql=mainModel::conectar()->prepare("DELETE FROM tipos_iva WHERE id=:ID");

			$sql->bindParam(":ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de impuesto ---------*/
		protected static function datos_impuesto_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM tipos_iva WHERE id=:ID");
				$sql->bindParam(":ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM tipos_iva");
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar impuesto ---------*/
		protected static function actualizar_impuesto_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE tipos_iva SET tipo=:Tipo, descripcion=:Descripcion WHERE id=:ID");

			$sql->bindParam(":Tipo",$datos['Tipo']);
			$sql->bindParam(":Descripcion",$datos['Descripcion']);
			$sql->bindParam(":ID",$datos['ID']);

			$sql->execute();
			return $sql;
		}

	}
