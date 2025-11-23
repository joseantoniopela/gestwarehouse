<?php
	
	require_once __DIR__ . '/mainModel.php';

	class bancoModelo extends mainModel {
		
		/*--------- Modelo agregar banco ---------*/
		protected static function agregar_banco_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO bancos(id, banco, iban) VALUES(NULL, :Banco, :IBAN)");

			$sql->bindParam(":Banco",$datos['Banco']);
			$sql->bindParam(":IBAN",$datos['IBAN']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar banco ---------*/
		protected static function eliminar_banco_modelo($id) {
			$sql=mainModel::conectar()->prepare("DELETE FROM bancos WHERE id=:ID");

			$sql->bindParam(":ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de banco ---------*/
		protected static function datos_banco_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM bancos WHERE id=:ID");
				$sql->bindParam(":ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM bancos ORDER BY banco");
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar banco ---------*/
		protected static function actualizar_banco_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE bancos SET banco=:Banco, iban=:IBAN WHERE id=:ID");

			$sql->bindParam(":Banco",$datos['Banco']);
			$sql->bindParam(":IBAN",$datos['IBAN']);
			$sql->bindParam(":ID",$datos['ID']);

			$sql->execute();
			return $sql;
		}

	}
