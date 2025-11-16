<?php
	$num_pagina = (isset($pagina[1]) && $pagina[1] != "") ? $pagina[1] : "1";
	// $modulo_activo debe venir definido
	$campo_defecto = ["cliente" => ["cliente", "asc"],
		"albaran" => ["cod-albaran", "desc"],
		"presupuesto" => ["num-presupuesto", "desc"],
		"presupuesto2" => ["num-presupuesto", "desc"],
		"familia" => ["familia", "asc"],
		"factura" => ["num-factura", "desc"],
		"producto" => ["producto", "asc"],
		"stock" => ["fecha", "desc"],
		"proveedor" => ["proveedor", "asc"],
		"impuesto" => ["tipo", "asc"],
		"usuario" => ["usuario", "asc"],
		"ejercicio" => ["ejercicio", "desc"],
		"banco" => ["banco", "asc"]];

	$campo_orden = isset($pagina[2]) ? $pagina[2] : (isset($modulo_activo) ? $campo_defecto[$modulo_activo][0] : "");
	$criterio_orden = isset($pagina[3]) ? $pagina[3] : $campo_defecto[$modulo_activo][1];

	$pos_busqueda = 4;

	//Vemos si la url trae filtrado por ejercicio (para los albaranes y facturas)
	$ejercicio_busqueda = "";
	if($num_pagina[0] == "y") {
		$num_pagina = substr($num_pagina,strlen($num_pagina[0]));
		$ejercicio_busqueda = $pagina[$pos_busqueda];
		$pos_busqueda++;
	}

	//Vemos si la url trae filtrado por fechas
	$fecha_inicio = "";
	$fecha_fin = "";
	if($num_pagina[0] == "f") {
		$num_pagina = substr($num_pagina,strlen($num_pagina[0]));
		$fecha_inicio = $pagina[$pos_busqueda];
		$pos_busqueda++;
		$fecha_fin = $pagina[$pos_busqueda];
		$pos_busqueda++;
	}

	//Vemos si la url trae filtrado por estado (para las facturas)
	$estado_factura = "";
	if($num_pagina[0] == "e") {
		$num_pagina = substr($num_pagina,strlen($num_pagina[0]));
		$estado_factura = $pagina[$pos_busqueda];
		$pos_busqueda++;
	}

	//Vemos si la url trae filtrado por familia (para los productos)
	$familia_busqueda = "";
	if($num_pagina[0] == "m") {
		$num_pagina = substr($num_pagina,strlen($num_pagina[0]));
		$familia_busqueda = $pagina[$pos_busqueda];
		$pos_busqueda++;
	}

	//Vemos si la url trae filtrado por almacenable (para los productos)
	$almacenable_busqueda = "";
	if($num_pagina[0] == "s") {
		$num_pagina = substr($num_pagina,strlen($num_pagina[0]));
		$almacenable_busqueda = $pagina[$pos_busqueda];
		$pos_busqueda++;
	}

	$criterio_busqueda = "";
	if(isset($pagina[$pos_busqueda])) {
		for($i=$pos_busqueda; $i<count($pagina); $i++) {
			$criterio_busqueda .= ($criterio_busqueda != "") ? " " : "";
			$criterio_busqueda .= $pagina[$i];
		}
	}

?>
