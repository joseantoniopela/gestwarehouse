<?php
	
	require_once __DIR__ . '/mainModel.php';

	class empresaModelo extends mainModel {
		
		/*--------- Modelo datos de empresa ---------*/
		protected static function datos_empresa_modelo(){
			$sql=mainModel::conectar()->prepare("SELECT * FROM empresas LIMIT 1");
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo agregar empresa ---------*/
		protected static function agregar_empresa_modelo($datos){
			$sql=mainModel::conectar()->prepare("INSERT INTO empresas(id, cif, nombre, razon_social, direccion1, direccion2, telefono1, telefono2, fax, cod_postal, poblacion, provincia, email, web, pie_facturas, logotipo) VALUES(NULL, :CIF, :Nombre, :Razon_Social, :Direccion1, :Direccion2, :Telefono1, :Telefono2, :Fax, :Cod_Postal, :Poblacion, :Provincia, :Email, :Web)");

			$sql->bindParam(":CIF",$datos['CIF']);
			$sql->bindParam(":Nombre",$datos['Nombre']);
			$sql->bindParam(":Razon_Social",$datos['Razon_Social']);
			$sql->bindParam(":Direccion1",$datos['Direccion1']);
			$sql->bindParam(":Direccion2",$datos['Direccion2']);
			$sql->bindParam(":Telefono1",$datos['Telefono1']);
			$sql->bindParam(":Telefono2",$datos['Telefono2']);
			$sql->bindParam(":Fax",$datos['Fax']);
			$sql->bindParam(":Cod_Postal",$datos['Cod_Postal']);
			$sql->bindParam(":Poblacion",$datos['Poblacion']);
			$sql->bindParam(":Provincia",$datos['Provincia']);
			$sql->bindParam(":Email",$datos['Email']);
			$sql->bindParam(":Web",$datos['Web']);
			
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar empresa ---------*/
		protected static function actualizar_empresa_modelo($datos) {
			$sql=mainModel::conectar()->prepare("UPDATE empresas SET cif=:CIF, nombre=:Nombre, razon_social=:Razon_Social, direccion1=:Direccion1, direccion2=:Direccion2, poblacion=:Poblacion, provincia=:Provincia, cod_postal=:Cod_Postal, telefono1=:Telefono1, telefono2=:Telefono2, fax=:Fax, email=:Email, web=:Web WHERE id=:ID");

			$sql->bindParam(":CIF",$datos['CIF']);
			$sql->bindParam(":Nombre",$datos['Nombre']);
			$sql->bindParam(":Razon_Social",$datos['Razon_Social']);
			$sql->bindParam(":Direccion1",$datos['Direccion1']);
			$sql->bindParam(":Direccion2",$datos['Direccion2']);
			$sql->bindParam(":Telefono1",$datos['Telefono1']);
			$sql->bindParam(":Telefono2",$datos['Telefono2']);
			$sql->bindParam(":Fax",$datos['Fax']);
			$sql->bindParam(":Cod_Postal",$datos['Cod_Postal']);
			$sql->bindParam(":Poblacion",$datos['Poblacion']);
			$sql->bindParam(":Provincia",$datos['Provincia']);
			$sql->bindParam(":Email",$datos['Email']);
			$sql->bindParam(":Web",$datos['Web']);
			$sql->bindParam(":ID",$datos['ID']);

			$sql->execute();
			return $sql;
		}

	}
