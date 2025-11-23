<?php
	if($_SESSION['privilegio_gw'] < 1 || $_SESSION['privilegio_gw'] > 2) {
		echo $lc->forzar_cierre_sesion_controlador();
		exit();
	}
?>
<div class="full-box page-header">
    <h3 class="text-left">
        <i class="fas fa-pallet fa-fw"></i> &nbsp; ACTUALIZAR PRODUCTO
    </h3>
</div>

<div class="container-fluid">
    <ul class="full-box list-unstyled page-nav-tabs">
        <li>
            <a href="<?php echo SERVERURL; ?>product-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO PRODUCTO</a>
        </li>
        <li>
            <a href="<?php echo SERVERURL; ?>product-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE PRODUCTOS</a>
        </li>
    </ul>
</div>

<div class="container-fluid">
<?php
	require_once project_path(DIR_CONTROLLERS . 'productoControlador.php');
	$ins_producto = new productoControlador();
	$datos_producto = $ins_producto->datos_producto_controlador("unico", $pagina[1]);

	require_once project_path(DIR_CONTROLLERS . 'familiaControlador.php');
	$ins_familia = new familiaControlador();
	$datos_familia = $ins_familia->datos_familia_controlador("contar", "");

	if($datos_producto->rowCount() == 1 && $datos_familia->rowCount() > 0) {
		$campos = $datos_producto->fetch();
		$campos['precio'] = number_format($campos['precio'], 2, ',', '.');
		$campos['iva_venta'] = number_format($campos['iva_venta'], 2, ',', '.');
		$campos['fecha_precio'] = date("d/m/Y", strtotime($campos['fecha_precio']));
		$campos['costo'] = number_format($campos['costo'], 2, ',', '.');
		$campos['iva_compra'] = number_format($campos['iva_compra'], 2, ',', '.');
		if($campos['fecha_costo'] != '0000-00-00') {
			$campos['fecha_costo'] = date("d/m/Y", strtotime($campos['fecha_costo']));
		} else {
			$campos['fecha_costo'] = '';
		}
		
		$lista_familias = $datos_familia->fetchAll();
?>
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/productoAjax.php" method="POST" data-form="update" autocomplete="off">
		<?php include_once 'buttons-operations-update.php'; ?>
		<input type="hidden" name="producto_id_up" value="<?php echo $pagina[1]; ?>">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12 col-lg-2">
					<div class="form-group">
						<label for="producto_codigo" class="bmd-label-floating">Código</label>
						<input type="text" pattern="[a-zA-Z0-9-,.]{1,10}" class="form-control" name="producto_codigo_up" id="producto_codigo" maxlength="10" required="" value="<?php echo $campos['codigo']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-8">
					<div class="form-group">
						<label for="producto_producto" class="bmd-label-floating">Producto</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="producto_producto_up" id="producto_producto" maxlength="100" required="" value="<?php echo $campos['producto']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-2">
					<div class="form-group">
						<label for="producto_unidad" class="bmd-label-floating">Unidad</label>
						<input type="text" pattern="[a-zA-Z0-9-]{1,10}" class="form-control" name="producto_unidad_up" id="producto_unidad" maxlength="10" value="<?php echo $campos['unidad']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-8">
					<div class="form-group">
						<label for="producto_familia_id" class="bmd-label-floating">Familia</label>
						<select class="form-control" name="producto_familia_id_up" id="producto_familia_id">
<?php
foreach($lista_familias as $reg_familia) {
	echo '<option value="'.$reg_familia['id'].'"'.(($campos['familia_id'] == $reg_familia['id']) ? ' selected=""' : '').'>'.$reg_familia['familia'].(($campos['familia_id'] == $reg_familia['id']) ? ' (Actual)' : '').'</option>';
}
?>
						</select>
					</div>
				</div>
				<div class="col-12 col-lg-2 col-md-6">
					<div class="form-group">
						<label for="producto_baja" class="bmd-label-floating">Baja</label>
						<select class="form-control" name="producto_baja_up" id="producto_baja">
							<option value="0" <?php if($campos['baja'] == 0) { echo 'selected=""'; } ?> >No <?php if($campos['baja'] == 0) { echo '(Actual)'; } ?></option>
							<option value="1" <?php if($campos['baja'] == 1) { echo 'selected=""'; } ?> >Sí <?php if($campos['baja'] == 1) { echo '(Actual)'; } ?></option>
						</select>
					</div>
				</div>
				<div class="col-12 col-lg-2 col-md-6">
					<div class="form-group">
						<label for="producto_almacenable" class="bmd-label-floating">Control de stock</label>
						<select class="form-control" name="producto_almacenable_up" id="producto_almacenable">
							<option value="0" <?php if($campos['almacenable'] == 0) { echo 'selected=""'; } ?> >No <?php if($campos['almacenable'] == 0) { echo '(Actual)'; } ?></option>
							<option value="1" <?php if($campos['almacenable'] == 1) { echo 'selected=""'; } ?> >Sí <?php if($campos['almacenable'] == 1) { echo '(Actual)'; } ?></option>
						</select>
					</div>
				</div>
				<div class="col-12 col-lg-2 col-md-4">
					<div class="form-group">
						<label for="producto_precio" class="bmd-label-floating">Precio</label>
						<input type="text" pattern="[+-]?([0-9]+[,])?[0-9]+" class="form-control numerico" name="producto_precio_up" id="producto_precio" maxlength="10" value="<?php echo $campos['precio']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-2 col-md-4">
					<div class="form-group">
						<label for="producto_iva_venta" class="bmd-label-floating">IVA Venta</label>
						<input type="text" pattern="((\d{1,2})+(,\d{1,2})?)" class="form-control numerico" name="producto_iva_venta_up" id="producto_iva_venta" maxlength="5" value="<?php echo $campos['iva_venta']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-2 col-md-4">
					<div class="form-group">
						<label for="producto_iva_venta" class="bmd-label-floating">Fecha Precio</label>
						<input type="text" pattern="([0-2][0-9]|(3)[0-1])(\/)(((0)[0-9])|((1)[0-2]))(\/)\d{4}" class="form-control" name="producto_fecha_precio_up" id="producto_fecha_precio" maxlength="10" value="<?php echo $campos['fecha_precio']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-2 col-md-4">
					<div class="form-group">
						<label for="producto_costo" class="bmd-label-floating">Costo</label>
						<input type="text" pattern="[+-]?([0-9]+[,])?[0-9]+" class="form-control numerico" name="producto_costo_up" id="producto_costo" maxlength="10" value="<?php echo $campos['costo']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-2 col-md-4">
					<div class="form-group">
						<label for="producto_iva_compra" class="bmd-label-floating">IVA Compra</label>
						<input type="text" pattern="((\d{1,2})+(,\d{1,2})?)" class="form-control numerico" name="producto_iva_compra_up" id="producto_iva_compra" maxlength="5" value="<?php echo $campos['iva_compra']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-2 col-md-4">
					<div class="form-group">
						<label for="producto_iva_venta" class="bmd-label-floating">Fecha Costo</label>
						<input type="text" pattern="([0-2][0-9]|(3)[0-1])(\/)(((0)[0-9])|((1)[0-2]))(\/)\d{4}" class="form-control" name="producto_fecha_costo_up" id="producto_fecha_costo" maxlength="10" value="<?php echo $campos['fecha_costo']; ?>">
					</div>
				</div>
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