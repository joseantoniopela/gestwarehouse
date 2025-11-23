<?php
	
	require_once __DIR__ . '/mainModel.php';

	class proveedorModelo extends mainModel {
		
		/*--------- Modelo agregar proveedor ---------*/
		protected static function agregar_proveedor_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO proveedores(id, proveedor, contacto, cuenta, nif, domicilio, poblacion, provincia, cod_postal, telefono, movil, fax, email, web, observaciones) VALUES(NULL, :Proveedor, :Contacto, :Cuenta, :Nif, :Domicilio, :Poblacion, :Provincia, :Cod_postal, :Telefono, :Movil, :Fax, :Email, :Web, :Observaciones)");

			$sql->bindParam(":Proveedor",$datos['Proveedor']);
			$sql->bindParam(":Contacto",$datos['Contacto']);
			$sql->bindParam(":Cuenta",$datos['Cuenta']);
			$sql->bindParam(":Nif",$datos['Nif']);
			$sql->bindParam(":Domicilio",$datos['Domicilio']);
			$sql->bindParam(":Poblacion",$datos['Poblacion']);
			$sql->bindParam(":Provincia",$datos['Provincia']);
			$sql->bindParam(":Cod_postal",$datos['Cod_postal']);
			$sql->bindParam(":Telefono",$datos['Telefono']);
			$sql->bindParam(":Movil",$datos['Movil']);
			$sql->bindParam(":Fax",$datos['Fax']);
			$sql->bindParam(":Email",$datos['Email']);
			$sql->bindParam(":Web",$datos['Web']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar proveedor ---------*/
		protected static function eliminar_proveedor_modelo($id) {
			$sql=mainModel::conectar()->prepare("DELETE FROM proveedores WHERE id=:ID");

			$sql->bindParam(":ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de proveedor ---------*/
		protected static function datos_proveedor_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM proveedores WHERE id=:ID");
				$sql->bindParam(":ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM proveedores");
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar proveedor ---------*/
		protected static function actualizar_proveedor_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE proveedores SET proveedor=:Proveedor, contacto=:Contacto, cuenta=:Cuenta, nif=:Nif, domicilio=:Domicilio, poblacion=:Poblacion, provincia=:Provincia, cod_postal=:Cod_postal, telefono=:Telefono, movil=:Movil, fax=:Fax, email=:Email, web=:Web, observaciones=:Observaciones WHERE id=:ID");

			$sql->bindParam(":Proveedor",$datos['Proveedor']);
			$sql->bindParam(":Contacto",$datos['Contacto']);
			$sql->bindParam(":Cuenta",$datos['Cuenta']);
			$sql->bindParam(":Nif",$datos['Nif']);
			$sql->bindParam(":Domicilio",$datos['Domicilio']);
			$sql->bindParam(":Poblacion",$datos['Poblacion']);
			$sql->bindParam(":Provincia",$datos['Provincia']);
			$sql->bindParam(":Cod_postal",$datos['Cod_postal']);
			$sql->bindParam(":Telefono",$datos['Telefono']);
			$sql->bindParam(":Movil",$datos['Movil']);
			$sql->bindParam(":Fax",$datos['Fax']);
			$sql->bindParam(":Email",$datos['Email']);
			$sql->bindParam(":Web",$datos['Web']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			$sql->bindParam(":ID",$datos['ID']);

			$sql->execute();
			return $sql;
		}

	}
