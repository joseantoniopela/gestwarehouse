<?php
	
	require_once __DIR__ . '/mainModel.php';

	class usuarioModelo extends mainModel {

		/*--------- Modelo agregar usuario ---------*/
		protected static function agregar_usuario_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO usuarios(id, nombre, apellidos, usuario, password, privilegio) VALUES(NULL, :Nombre,:Apellidos, :Usuario,:Password,:Privilegio)");

			$sql->bindParam(":Nombre",$datos['Nombre']);
			$sql->bindParam(":Apellidos",$datos['Apellidos']);
			$sql->bindParam(":Usuario",$datos['Usuario']);
			$sql->bindParam(":Password",$datos['Clave']);
			$sql->bindParam(":Privilegio",$datos['Privilegio']);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo eliminar usuario ---------*/
		protected static function eliminar_usuario_modelo($id) {
			$sql=mainModel::conectar()->prepare("DELETE FROM usuarios WHERE id=:ID");

			$sql->bindParam(":ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de usuario ---------*/
		protected static function datos_usuario_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM usuarios WHERE id=:ID");
				$sql->bindParam(":ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM usuarios WHERE id!=1");
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar usuario ---------*/
		protected static function actualizar_usuario_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE usuarios SET nombre=:Nombre, apellidos=:Apellidos, usuario=:Usuario, password=:Password, privilegio=:Privilegio WHERE id=:ID");

			$sql->bindParam(":Nombre",$datos['Nombre']);
			$sql->bindParam(":Apellidos",$datos['Apellidos']);
			$sql->bindParam(":Usuario",$datos['Usuario']);
			$sql->bindParam(":Password",$datos['Clave']);
			$sql->bindParam(":Privilegio",$datos['Privilegio']);
			$sql->bindParam(":ID",$datos['ID']);

			$sql->execute();
			return $sql;
		}
	}