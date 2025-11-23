<div class="full-box page-header">
    <h3 class="text-left">
        <i class="fas fa-pallet fa-fw"></i> &nbsp; NUEVO PRODUCTO
    </h3>
</div>

<div class="container-fluid">
    <ul class="full-box list-unstyled page-nav-tabs">
        <li>
            <a class="active" href="<?php echo SERVERURL; ?>product-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO PRODUCTO</a>
        </li>
        <li>
            <a href="<?php echo SERVERURL; ?>product-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE PRODUCTOS</a>
        </li>
    </ul>
</div>

<div class="container-fluid">
<?php
	require_once project_path(DIR_CONTROLLERS . 'familiaControlador.php');
	$ins_familia = new familiaControlador();

	$datos_familia = $ins_familia->datos_familia_controlador("contar", "");

	if($datos_familia->rowCount() > 0) {
		$lista_familias = $datos_familia->fetchAll();
?>
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/productoAjax.php" method="POST" data-form="save" autocomplete="off">
		<?php include_once 'buttons-operations-save.php'; ?>
		<div class="container-fluid">
			<div class="row">
				<div class="col-12 col-lg-2">
					<div class="form-group">
						<label for="producto_codigo" class="bmd-label-floating">Código</label>
						<input type="text" pattern="[a-zA-Z0-9-.,]{1,10}" class="form-control" name="producto_codigo_reg" id="producto_codigo" maxlength="10" required="">
					</div>
				</div>
				<div class="col-12 col-lg-8">
					<div class="form-group">
						<label for="producto_producto" class="bmd-label-floating">Producto</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="producto_producto_reg" id="producto_producto" maxlength="100" required="">
					</div>
				</div>
				<div class="col-12 col-lg-2">
					<div class="form-group">
						<label for="producto_unidad" class="bmd-label-floating">Unidad</label>
						<input type="text" pattern="[a-zA-Z0-9-]{1,10}" class="form-control" name="producto_unidad_reg" id="producto_unidad" maxlength="10">
					</div>
				</div>
				<div class="col-12 col-lg-8">
					<div class="form-group">
						<label for="producto_familia_id" class="bmd-label-floating">Familia</label>
						<select class="form-control" name="producto_familia_id_reg" id="producto_familia_id" required="">
							<option value="" selected="">Seleccione una opción</option>
<?php
foreach($lista_familias as $reg_familia) {
	echo '<option value="'.$reg_familia['id'].'">'.$reg_familia['familia'].'</option>';
}
?>
						</select>
					</div>
				</div>
				<div class="col-12 col-lg-2 col-md-6">
					<div class="form-group">
						<label for="producto_baja" class="bmd-label-floating">Baja</label>
						<select class="form-control" name="producto_baja_reg" id="producto_baja">
							<option value="0">No</option>
							<option value="1">Sí</option>
						</select>
					</div>
				</div>
				<div class="col-12 col-lg-2 col-md-6">
					<div class="form-group">
						<label for="producto_almacenable" class="bmd-label-floating">Control de stock</label>
						<select class="form-control" name="producto_almacenable_reg" id="producto_almacenable">
							<option value="0">No</option>
							<option value="1">Sí</option>
						</select>
					</div>
				</div>
				<div class="col-12 col-lg-3 col-md-6">
					<div class="form-group">
						<label for="producto_precio" class="bmd-label-floating">Precio</label>
						<input type="text" pattern="[+-]?([0-9]+[,])?[0-9]+" class="form-control numerico" name="producto_precio_reg" id="producto_precio" maxlength="10" value="0,00">
					</div>
				</div>
				<div class="col-12 col-lg-3 col-md-6">
					<div class="form-group">
						<label for="producto_iva_venta" class="bmd-label-floating">IVA Venta</label>
						<input type="text" pattern="((\d{1,2})+(,\d{1,2})?)" class="form-control numerico" name="producto_iva_venta_reg" id="producto_iva_venta" maxlength="5" value="0,00">
					</div>
				</div>
				<input type="hidden" id="producto_fecha_precio" name="producto_fecha_precio_reg" value="<?php echo date('d/m/Y'); ?>">
				<div class="col-12 col-lg-3 col-md-6">
					<div class="form-group">
						<label for="producto_costo" class="bmd-label-floating">Costo</label>
						<input type="text" pattern="[+-]?([0-9]+[,])?[0-9]+" class="form-control numerico" name="producto_costo_reg" id="producto_costo" maxlength="10" value="0,00">
					</div>
				</div>
				<div class="col-12 col-lg-3 col-md-6">
					<div class="form-group">
						<label for="producto_iva_compra" class="bmd-label-floating">IVA Compra</label>
						<input type="text" pattern="((\d{1,2})+(,\d{1,2})?)" class="form-control numerico" name="producto_iva_compra_reg" id="producto_iva_compra" maxlength="5" value="0,00">
					</div>
				</div>
				<input type="hidden" id="producto_fecha_costo" name="producto_fecha_costo_reg" value="<?php echo date('d/m/Y'); ?>">
			</div>
		</div>
	</form>
<?php } else { ?>
	<div class="alert alert-danger text-center" role="alert">
		<p><i class="fas fa-exclamation-triangle fa-5x"></i></p>
		<h4 class="alert-heading">¡Ocurrió un error inesperado!</h4>
		<p class="mb-0">Lo sentimos, no podemos mostrar la información solicitada debido a un error.</p>
	</div>
<?php } ?>
</div>