<?php
require_once project_path(DIR_CONTROLLERS . 'stockControlador.php');
$ins_stock = new stockControlador();

$modulo_activo = $ins_stock->modulo_activo($pagina[0]);
require_once project_path(DIR_CONFIG . 'paramsSearchList.php');

// Se limpian algunos campos que puedan existir en la sesión de albaranes anteriores
unset($_SESSION['datos_stock']);
unset($_SESSION['datos_proveedor']);
unset($_SESSION['datos_productos']);
unset($_SESSION['proveedor_eliminado']);
unset($_SESSION['producto_eliminado']);
?>

<div class="full-box page-header">
    <h3 class="text-left">
        <i class="fas fa-cubes-stacked fa-fw"></i> &nbsp; LISTA DE STOCKS
    </h3>
</div>

<div class="container-fluid">
    <ul class="full-box list-unstyled page-nav-tabs">
        <li>
            <a href="<?php echo SERVERURL; ?>stock-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO STOCK</a>
        </li>
        <li>
            <a class="active" href="<?php echo SERVERURL; ?>stock-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE STOCKS</a>
        </li>
    </ul>
</div>

<div class="container-fluid box-busqueda">
	<div class="row">
		<div class="col-10 col-lg-6">
			<div class="form-group">
				<label for="inputSearch" class="bmd-label-floating">¿Qué stock estás buscando?</label>
				<input type="text" class="form-control field-search" name="busqueda_inicial" id="inputSearch" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" maxlength="100" value="<?php echo $criterio_busqueda; ?>">
			</div>
		</div>
		<div class="col-5 col-lg-2">
			<div class="form-group">
				<label for="busqueda_inicio_prestamo" >Fecha inicial</label>
				<input type="date" class="form-control field-search" name="busqueda_inicio_stock" id="busqueda_inicio_stock" maxlength="8" value="<?php echo $fecha_inicio; ?>">
			</div>
		</div>
		<div class="col-5 col-lg-2">
			<div class="form-group">
				<label for="busqueda_final_prestamo" >Fecha final</label>
				<input type="date" class="form-control field-search" name="busqueda_final_stock" id="busqueda_final_stock" maxlength="8" value="<?php echo $fecha_fin; ?>">
			</div>
		</div>
		<div class="col-2 col-lg-2">
			<div class="form-group">
				<label for="iconSearch">&nbsp;</label>
				<button type="button" id="iconSearch" class="form-control btn" onclick="javascript: lanzar_busqueda('<?php echo SERVERURL.$pagina[0]; ?>', '<?php echo $num_pagina; ?>', '<?php echo $campo_orden; ?>', '<?php echo $criterio_orden; ?>')"><i class="fa-solid fa-search"></i> </button>
			</div>
		</div>
	</div>
</div>

<div class="container-fluid">
<?php
	echo $ins_stock->paginador_stock_controlador($num_pagina, REG_PAGINAS, $_SESSION['privilegio_gw'], $pagina[0], $campo_orden, $criterio_orden, $criterio_busqueda, $fecha_inicio, $fecha_fin);
?>
</div>
<?php include_once project_path(DIR_INCLUDES . 'search-list-fields.php'); ?>
