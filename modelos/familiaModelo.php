<?php
	
	require_once __DIR__ . '/mainModel.php';

	class familiaModelo extends mainModel {
		
		/*--------- Modelo agregar familia ---------*/
		protected static function agregar_familia_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO familias(id, familia, descripcion) VALUES(NULL, :Familia, :Descripcion)");

			$sql->bindParam(":Familia",$datos['Familia']);
			$sql->bindParam(":Descripcion",$datos['Descripcion']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar familia ---------*/
		protected static function eliminar_familia_modelo($id) {
			$sql=mainModel::conectar()->prepare("DELETE FROM familias WHERE id=:ID");

			$sql->bindParam(":ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de familia ---------*/
		protected static function datos_familia_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM familias WHERE id=:ID");
				$sql->bindParam(":ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM familias ORDER BY familia");
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar familia ---------*/
		protected static function actualizar_familia_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE familias SET familia=:Familia, descripcion=:Descripcion WHERE id=:ID");

			$sql->bindParam(":Familia",$datos['Familia']);
			$sql->bindParam(":Descripcion",$datos['Descripcion']);
			$sql->bindParam(":ID",$datos['ID']);

			$sql->execute();
			return $sql;
		}

	}
