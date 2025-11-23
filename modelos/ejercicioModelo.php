<?php
	
	require_once __DIR__ . '/mainModel.php';

	class ejercicioModelo extends mainModel {
		
		/*--------- Modelo agregar ejercicio ---------*/
		protected static function agregar_ejercicio_modelo($datos) {
			$sql=mainModel::conectar()->prepare("INSERT INTO ejercicios(ejercicio, activo) VALUES(:Ejercicio, :Activo)");

			$sql->bindParam(":Ejercicio",$datos['Ejercicio']);
			$sql->bindParam(":Activo",$datos['Activo']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar ejercicio ---------*/
		protected static function eliminar_ejercicio_modelo($ejercicio) {
			$sql=mainModel::conectar()->prepare("DELETE FROM ejercicios WHERE ejercicio=:Ejercicio");

			$sql->bindParam(":Ejercicio",$ejercicio);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de ejercicio ---------*/
		protected static function datos_ejercicio_modelo($tipo, $ejercicio) {
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM ejercicios WHERE ejercicio=:Ejercicio");
				$sql->bindParam(":Ejercicio", $ejercicio);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM ejercicios ORDER BY ejercicio DESC");
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar ejercicio ---------*/
		protected static function actualizar_ejercicio_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE ejercicios SET ejercicio=:Ejercicio, activo=:Activo WHERE ejercicio=:Ejercicio");

			$sql->bindParam(":Ejercicio",$datos['Ejercicio']);
			$sql->bindParam(":Activo",$datos['Activo']);
			$sql->bindParam(":Ejercicio",$datos['Ejercicio']);

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo ejercicio activo ---------*/
		protected static function ejercicio_activo_modelo() {
			$sql=mainModel::conectar()->prepare("SELECT ejercicio FROM ejercicios WHERE activo = 1");
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo desactivar ejercicio activo ---------*/
		protected static function desactivar_ejercicio_activo_modelo() {
			$sql=mainModel::conectar()->prepare("UPDATE ejercicios SET activo = 0  WHERE activo = 1");
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo activar último ejercicio activo ---------*/
		protected static function activar_ultimo_ejercicio_activo_modelo($ejercicio) {
			$sql=mainModel::conectar()->prepare("UPDATE ejercicios SET activo = 1  WHERE ejercicio = (SELECT ejercicio FROM ejercicios WHERE ejercicio != :Ejercicio ORDER BY ejercicio DESC LIMIT 1)");
			$sql->bindParam(":Ejercicio",$ejercicio);

			$sql->execute();
			return $sql;
		}

	}
