<?php
	
	require_once __DIR__ . '/mainModel.php';

	class loginModelo extends mainModel{

		/*--------- Modelo iniciar sesi�n ---------*/
		protected static function iniciar_sesion_modelo($datos) {
			$sql=mainModel::conectar()->prepare("SELECT * FROM usuarios WHERE usuario=:Usuario AND password=:Clave");
			
			$sql->bindParam(":Usuario",$datos['Usuario']);
			$sql->bindParam(":Clave",$datos['Clave']);
			$sql->execute();
			return $sql;
		}
	}