<?php
	class vistasModelo{

		/*--------- Modelo obtener vistas ---------*/
		protected static function obtener_vistas_modelo($vistas){
			$listaBlanca=["backup",
				"bank-list","bank-new","bank-update",
				"budget-list","budget-new","budget-update",
				"budget2-list","budget2-new","budget2-update",
				"client-list","client-new","client-update",
				"company",
				"delivery-list","delivery-new","delivery-update",
				"family-list","family-new","family-update",
				"invoice-list","invoice-new","invoice-update",
				"home",
				"product-list","product-new","product-update",
				"stock-list","stock-new","stock-update",
				"supplier-list","supplier-new","supplier-update",
				"tax-list","tax-new","tax-update",
				"user-list","user-new","user-update",
				"year-list","year-new","year-update"];
			if(in_array($vistas, $listaBlanca)){
				if(is_file(project_path(DIR_VIEWS_APP . $vistas . '-view.php'))){
					$contenido = project_path(DIR_VIEWS_APP . $vistas . '-view.php');
				}else{
					$contenido = "404";
				}
			}elseif($vistas=="login" || $vistas=="index"){
				$contenido="login";
			}else{
				$contenido="404";
			}
			return $contenido;
		}
	}