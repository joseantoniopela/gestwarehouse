<?php
	
	require_once __DIR__ . '/mainModel.php';

	class clienteModelo extends mainModel {
		
		/*--------- Modelo agregar cliente ---------*/
		protected static function agregar_cliente_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO clientes(id, cliente, contacto, codigo, titulo, cuenta, nif, domicilio, poblacion, provincia, cod_postal, telefono, movil, fax, email, web, observaciones) VALUES(NULL, :Cliente, :Contacto, :Codigo, :Titulo, :Cuenta, :Nif, :Domicilio, :Poblacion, :Provincia, :Cod_Postal, :Telefono, :Movil, :Fax, :Email, :Web, :Observaciones)");

			$sql->bindParam(":Cliente",$datos['Cliente']);
			$sql->bindParam(":Contacto",$datos['Contacto']);
			$sql->bindParam(":Codigo",$datos['Codigo']);
			$sql->bindParam(":Titulo",$datos['Titulo']);
			$sql->bindParam(":Cuenta",$datos['Cuenta']);
			$sql->bindParam(":Nif",$datos['Nif']);
			$sql->bindParam(":Domicilio",$datos['Domicilio']);
			$sql->bindParam(":Poblacion",$datos['Poblacion']);
			$sql->bindParam(":Provincia",$datos['Provincia']);
			$sql->bindParam(":Cod_Postal",$datos['Cod_Postal']);
			$sql->bindParam(":Telefono",$datos['Telefono']);
			$sql->bindParam(":Movil",$datos['Movil']);
			$sql->bindParam(":Fax",$datos['Fax']);
			$sql->bindParam(":Email",$datos['Email']);
			$sql->bindParam(":Web",$datos['Web']);
			$sql->bindParam(":Observaciones",$datos['Observaciones']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar cliente ---------*/
		protected static function eliminar_cliente_modelo($id) {
			$sql=mainModel::conectar()->prepare("DELETE FROM clientes WHERE id=:ID");

			$sql->bindParam(":ID",$id);
			$sql->execute();

			return $sql;
		}

		/*--------- Modelo datos de cliente ---------*/
		protected static function datos_cliente_modelo($tipo, $id){
			if($tipo == "unico") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM clientes WHERE id=:ID");
				$sql->bindParam(":ID", $id);
			} elseif($tipo == "contar") {
				$sql=mainModel::conectar()->prepare("SELECT * FROM clientes");
			}

			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar cliente ---------*/
		protected static function actualizar_cliente_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE clientes SET cliente=:Cliente, contacto=:Contacto, codigo=:Codigo, titulo=:Titulo, cuenta=:Cuenta, nif=:Nif, domicilio=:Domicilio, poblacion=:Poblacion, provincia=:Provincia, cod_postal=:Cod_Postal, telefono=:Telefono, movil=:Movil, fax=:Fax, email=:Email, web=:Web, observaciones=:Observaciones WHERE id=:ID");

			$sql->bindParam(":Cliente",$datos['Cliente']);
			$sql->bindParam(":Contacto",$datos['Contacto']);
			$sql->bindParam(":Codigo",$datos['Codigo']);
			$sql->bindParam(":Titulo",$datos['Titulo']);
			$sql->bindParam(":Cuenta",$datos['Cuenta']);
			$sql->bindParam(":Nif",$datos['Nif']);
			$sql->bindParam(":Domicilio",$datos['Domicilio']);
			$sql->bindParam(":Poblacion",$datos['Poblacion']);
			$sql->bindParam(":Provincia",$datos['Provincia']);
			$sql->bindParam(":Cod_Postal",$datos['Cod_Postal']);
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
