<?php
	require_once project_path(DIR_CONTROLLERS . 'clienteControlador.php');
	$ins_cliente = new clienteControlador();

	$modulo_activo = $ins_cliente->modulo_activo($pagina[0]);
	require_once project_path(DIR_CONFIG . 'paramsSearchList.php');
?>

<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-users fa-fw"></i> &nbsp; LISTA DE CLIENTES
	</h3>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a href="<?php echo SERVERURL; ?>client-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO CLIENTE</a>
		</li>
		<li>
			<a class="active" href="<?php echo SERVERURL; ?>client-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE CLIENTES</a>
		</li>
	</ul>	
</div>

<div class="container-fluid box-busqueda">
	<div class="row">
		<div class="col-10">
			<div class="form-group">
				<label for="inputSearch" class="bmd-label-floating">¿Qué cliente estás buscando?</label>
				<input type="text" class="form-control field-search" name="busqueda_inicial" id="inputSearch" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" maxlength="100" value="<?php echo $criterio_busqueda; ?>">
			</div>
		</div>
		<div class="col-2">
			<div class="form-group">
				<label for="iconSearch">&nbsp;</label>
				<button type="button" id="iconSearch" class="form-control btn" onclick="javascript: lanzar_busqueda('<?php echo SERVERURL.$pagina[0]; ?>', '<?php echo $num_pagina; ?>', '<?php echo $campo_orden; ?>', '<?php echo $criterio_orden; ?>')"><i class="fa-solid fa-search"></i> </button>
			</div>
		</div>
	</div>
</div>

<div class="container-fluid">
<?php
	echo $ins_cliente->paginador_cliente_controlador($num_pagina, REG_PAGINAS, $_SESSION['privilegio_gw'], $pagina[0], $campo_orden, $criterio_orden, $criterio_busqueda);
?>
</div>
<?php include_once project_path(DIR_INCLUDES . 'search-list-fields.php'); ?>
