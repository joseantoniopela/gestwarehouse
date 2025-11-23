<?php
	require_once project_path(DIR_CONTROLLERS . 'productoControlador.php');
	$ins_producto = new productoControlador();

	require_once project_path(DIR_CONTROLLERS . 'familiaControlador.php');
	$ins_familia = new familiaControlador();
	$lista_familias = $ins_familia->datos_familia_controlador('contar', 0)->fetchAll();

	$modulo_activo = $ins_producto->modulo_activo($pagina[0]);
	require_once project_path(DIR_CONFIG . 'paramsSearchList.php');
?>

<div class="full-box page-header">
    <h3 class="text-left">
        <i class="fas fa-pallet fa-fw"></i> &nbsp; LISTA DE PRODUCTOS
    </h3>
</div>

<div class="container-fluid">
    <ul class="full-box list-unstyled page-nav-tabs">
        <li>
            <a href="<?php echo SERVERURL; ?>product-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO PRODUCTO</a>
        </li>
        <li>
            <a class="active" href="<?php echo SERVERURL; ?>product-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE PRODUCTOS</a>
        </li>
        <li>
            <a href="<?php echo SERVERURL.DIR_PRINT.'stock-list.php?id='.mainModel::encryption('stock_list'); ?>" target="_blank"><i class="fas fa-print fa-fw"></i> &nbsp; IMPRIMIR STOCK</a>
        </li>
    </ul>
</div>

<div class="container-fluid box-busqueda">
	<div class="row">
		<div class="col-12 col-xl-4">
			<div class="form-group">
				<label for="inputSearch" class="bmd-label-floating">¿Qué producto estás buscando?</label>
				<input type="text" class="form-control field-search" name="busqueda_inicial" id="inputSearch" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" maxlength="100" value="<?php echo $criterio_busqueda; ?>">
			</div>
		</div>
		<div class="col-12 col-xl-4">
			<div class="form-group">
				<label for="busqueda_familia" class="bmd-label-floating">Familia</label>
				<select class="form-control field-search" id="busqueda_familia" name="busqueda_familia">
					<option value="">Seleccione una opción</option>
					<?php
					foreach($lista_familias as $regFamilia) {
						echo '<option value="'.$regFamilia['id'].'"'.(($regFamilia['id'] == $familia_busqueda) ? ' selected' : '').'>'.$regFamilia['familia'].'</option>';
					}
					?>
				</select>
			</div>
		</div>
		<div class="col-8 col-xl-2">
			<div class="form-group">
				<label for="busqueda_almacenable" class="bmd-label-floating">Control stock</label>
				<select class="form-control field-search" id="busqueda_almacenable" name="busqueda_almacenable">
					<option value="">Seleccione una opción</option>
					<option value="1"<?php echo (($almacenable_busqueda == 1) ? ' selected' : ''); ?>>Sí</option>
					<option value="0"<?php echo (($almacenable_busqueda == 0) ? ' selected' : ''); ?>>No</option>
				</select>
			</div>
		</div>
		<div class="col-4 col-xl-2">
			<div class="form-group">
				<label for="iconSearch">&nbsp;</label>
				<button type="button" id="iconSearch" class="form-control btn" onclick="javascript: lanzar_busqueda('<?php echo SERVERURL.$pagina[0]; ?>', '<?php echo $num_pagina; ?>', '<?php echo $campo_orden; ?>', '<?php echo $criterio_orden; ?>')"><i class="fa-solid fa-search"></i> </button>
			</div>
		</div>
	</div>
</div>

<div class="container-fluid">
<?php
	echo $ins_producto->paginador_producto_controlador($num_pagina, REG_PAGINAS, $_SESSION['privilegio_gw'], $pagina[0], $campo_orden, $criterio_orden, $familia_busqueda, $almacenable_busqueda, $criterio_busqueda);
?>
</div>
<?php include_once project_path(DIR_INCLUDES . 'search-list-fields.php'); ?>
<?php include_once 'product-modals-view.php'; ?>
<?php include_once project_path(DIR_INCLUDES . 'producto.php'); ?>
