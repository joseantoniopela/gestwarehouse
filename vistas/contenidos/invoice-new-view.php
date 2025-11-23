<?php
	require_once project_path(DIR_CONTROLLERS . 'facturaControlador.php');
	$ins_factura = new facturaControlador();

	require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
	$ins_ejercicio = new ejercicioControlador();
	$ejercicio_activo = $ins_ejercicio->ejercicio_activo_controlador();

	require_once project_path(DIR_CONTROLLERS . 'bancoControlador.php');
	$ins_banco = new bancoControlador();
	$lista_bancos = $ins_banco->datos_banco_controlador( 'contar', 0)->fetchAll();

if(empty($_SESSION['datos_factura'])) {
	$num_factura = $ins_factura::obtener_nuevo_num_factura_controlador();
	$fecha_factura = date('Y-m-d');
	$estado_factura = "";
	$banco_id_factura = "";
	$observaciones_factura = "";
} else {
	$num_factura = $_SESSION['datos_factura']['num_factura'];
	$fecha_factura = $_SESSION['datos_factura']['fecha_factura'];
	$estado_factura = $_SESSION['datos_factura']['estado_factura'];
	$banco_id_factura = $_SESSION['datos_factura']['banco_id_factura'];
	$observaciones_factura = $_SESSION['datos_factura']['observaciones_factura'];
}
?>
<div class="full-box page-header">
	<h3 class="text-left"> <i class="fas fa-file-invoice fa-fw"></i> &nbsp; NUEVA FACTURA </h3>
</div>
<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li> <a class="active" href="<?php echo SERVERURL; ?>invoice-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVA FACTURA</a> </li>
		<li> <a href="<?php echo SERVERURL; ?>invoice-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE FACTURAS</a> </li>
	</ul>
</div>
<div class="container-fluid">
	<div class="container-fluid form-neon">
		<form class="FormularioAjax" action="<?php echo SERVERURL; ?>ajax/facturaAjax.php"  method="POST" data-form="save" autocomplete="off">
			<?php include_once 'buttons-operations-save.php'; ?>
			<input type="hidden" name="factura_ejercicio_reg" value="<?php echo $ejercicio_activo; ?>">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-sm-6 col-xl-3">
						<div class="form-group">
							<label for="factura_num_factura">Nº de factura</label>
							<input type="type" pattern="[0-9]{1,10}" class="form-control" name="factura_num_factura_reg" id="factura_num_factura" value="<?php echo $num_factura; ?>" required="" title="El nº de factura debe ser un número">
						</div>
					</div>
					<div class="col-12 col-sm-6 col-xl-3">
						<div class="form-group">
							<label for="factura_fecha">Fecha</label>
							<input type="date" class="form-control" name="factura_fecha_reg" id="factura_fecha" value="<?php echo $fecha_factura; ?>" required="">
						</div>
					</div>
					<div class="col-12 col-sm-6 col-xl-3">
						<div class="form-group">
							<label for="factura_estado">Estado</label>
							<select class="form-control" name="factura_estado_reg" id="factura_estado" required="">
								<option value=""<?php echo ($estado_factura == "") ? ' selected' : '' ;?>>Seleccione una opción</option>
								<option value="0"<?php echo ($estado_factura == "0") ? ' selected' : '' ;?>>Pendiente</option>
								<option value="1"<?php echo ($estado_factura == "1") ? ' selected' : '' ;?>>Pagada</option>
							</select>
						</div>
					</div>
					<div class="col-12 col-sm-6 col-xl-3">
						<div class="form-group">
							<label for="factura_banco_id">Forma de pago</label>
							<select class="form-control" name="factura_banco_id_reg" id="factura_banco_id" required="">
								<option value=""<?php echo ($banco_id_factura == "") ? ' selected' : '' ;?>>Seleccione una opción</option>
								<option value="0"<?php echo ($banco_id_factura == "0") ? ' selected' : '' ;?>>---CUENTA ASOCIADA AL CLIENTE---</option>
								<?php
								foreach($lista_bancos as $regBanco) {
									echo '<option value="' . $regBanco['id'] .'"' . (($banco_id_factura == $regBanco['id']) ? ' selected' : '') . '>' . $regBanco['banco'] . '</option>';
								}
								?>
							</select>
						</div>
					</div>
<!--
					<div class="col-12">
						<div class="form-group">
							<label for="factura_observaciones">Observaciones</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="factura_observaciones_reg" id="factura_observaciones" maxlength="100" value="<?php echo $observaciones_factura; ?>">
						</div>
					</div>
-->
					<input type="hidden" name="factura_observaciones_reg" id="factura_observaciones" value="<?php echo $observaciones_factura; ?>">
				</div>
			</div>
		</form>
		<div class="container-fluid">
			<div> <span class="roboto-medium">OBSERVACIONES:</span>
				<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalObservaciones" title="OBSERVACIONES">
				<?php if($observaciones_factura == "") { ?>
					<i class="fas fa-plus"></i><i class="fas fa-clipboard"> <span class="btn text-danger" >&nbsp; Agregar observaciones</span></i>
				<?php } else { ?>
					<i class="fas fa-edit"></i><i class="fas fa-clipboard"> <span class="btn text-danger" >&nbsp; Ver observaciones</span></i>
				<?php } ?>
				</button>
			</div>
		</div>
		<div class="container-fluid">
			<div> <span class="roboto-medium">CLIENTE:</span>
				<?php if(empty($_SESSION['datos_cliente'])) { ?>
				<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalCliente" title="AGREGAR CLIENTE"><i class="fas fa-plus"></i><i class="fas fa-user"> <span class="btn text-danger" >&nbsp; <i class="fas fa-exclamation-triangle"></i> Seleccione un cliente</span></i></button>
				<?php } else { ?>
				<?php echo $_SESSION['datos_cliente']['cliente']." (".$_SESSION['datos_cliente']['NIF'].")" ?>
				<button type="button" class="btn btn-danger" title="Quitar cliente" onclick="eliminar_cliente()"><i class="fas fa-user-times"></i></button>
				<?php } ?>
			</div>
		</div>
		<div class="container-fluid">
			<div class="table-responsive">
				<?php include_once 'invoice-table-details.php'; ?>
			</div>
		</div>
	</div>
</div>
<?php include_once 'invoice-modals-view.php'; ?>
<?php include_once project_path(DIR_INCLUDES . 'factura.php'); ?>
