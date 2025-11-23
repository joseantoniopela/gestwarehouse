<?php
if($_SESSION['privilegio_gw'] < 1 || $_SESSION['privilegio_gw'] > 2) {
	echo $lc->forzar_cierre_sesion_controlador();
	exit();
}
?>
<div class="full-box page-header">
	<h3 class="text-left"> <i class="fas file-invoice fa-fw"></i> &nbsp; ACTUALIZAR FACTURA </h3>
</div>
<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li> <a href="<?php echo SERVERURL; ?>invoice-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE FACTURAS</a> </li>
	</ul>
</div>
<div class="container-fluid">
	<?php
	require_once project_path(DIR_CONTROLLERS . 'facturaControlador.php');
	$ins_factura = new facturaControlador();
	$datos_factura = $ins_factura->datos_factura_controlador( "unico", $pagina[1]);

	require_once project_path(DIR_CONTROLLERS . 'bancoControlador.php');
	$ins_banco = new bancoControlador();
	$lista_bancos = $ins_banco->datos_banco_controlador( 'contar', 0)->fetchAll();

	if($datos_factura->rowCount() == 1) {
		$campos = $datos_factura->fetch();

		if(empty($_SESSION['datos_factura'])) {
			$num_factura = $campos['num_factura'];
			$fecha_factura = $campos['fecha'];
			$estado_factura = $campos['estado'];
			$banco_id_factura = $campos['banco_id'];
			$observaciones_factura = $campos['observaciones'];
		} else {
			$num_factura = $_SESSION['datos_factura']['num_factura'];
			$fecha_factura = $_SESSION['datos_factura']['fecha_factura'];
			$estado_factura = $_SESSION['datos_factura']['estado_factura'];
			$banco_id_factura = $_SESSION['datos_factura']['banco_id_factura'];
			$observaciones_factura = $_SESSION['datos_factura']['observaciones_factura'];
		}

		// Obtenemos los datos del cliente y los ponemos en la sesión, por primera vez
		// Para que en cada recarga no vuelva a obtener los datos
		if(empty($_SESSION['cliente_eliminado'])) {
				require_once project_path(DIR_CONTROLLERS . 'clienteControlador.php');
			$ins_cliente = new clienteControlador();
			$datos_cliente = $ins_cliente->datos_cliente_controlador("unico", $lc->encryption( $campos['cliente_id']));
			$campos_cliente = $datos_cliente->fetch();

			$_SESSION['datos_cliente'] = [
				"ID" => $campos_cliente['id'],
				"codigo" => $campos_cliente['codigo'],
				"cliente" => $campos_cliente['cliente'],
				"contacto" => $campos_cliente['contacto'],
				"NIF" => $campos_cliente['nif'],];
		}

		// Obtenemos el detalle del albaran y se agrega en la sesión, por primera vez
		// Para que en cada recarga no vuelva a obtener los datos
		if(empty($_SESSION['factura_albaranes']) && empty($_SESSION['albaran_eliminado'])) {
			$ins_factura->agregar_albaranes_factura_actualizar_controlador($pagina[1]);
		}

		?>
	<div class="container-fluid form-neon">
		<form class="FormularioAjax" action="<?php echo SERVERURL; ?>ajax/facturaAjax.php"  method="POST" data-form="save" autocomplete="off">
			<?php include_once 'buttons-operations-update.php'; ?>
			<input type="hidden" name="factura_ejercicio_up" value="<?php echo $campos['ejercicio']; ?>">
			<input type="hidden" name="factura_id_up" id="factura_id_up" value="<?php echo $pagina[1]; ?>">
			<input type="hidden" name="factura_check_estado_up" id="factura_check_estado_up" value="<?php echo $estado_factura; ?>">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-sm-6 col-xl-3">
						<div class="form-group">
							<label for="factura_num_factura">Nº de factura</label>
							<input type="type" pattern="[0-9]{1,10}" class="form-control" name="factura_num_factura_up" id="factura_num_factura" value="<?php echo $num_factura; ?>" required="" title="El nº de factura debe ser un número">
						</div>
					</div>
					<div class="col-12 col-sm-6 col-xl-3">
						<div class="form-group">
							<label for="factura_fecha">Fecha</label>
							<input type="date" class="form-control" name="factura_fecha_up" id="factura_fecha" value="<?php echo $fecha_factura; ?>" required="">
						</div>
					</div>
					<div class="col-12 col-sm-6 col-xl-3">
						<div class="form-group">
							<label for="factura_estado">Estado</label>
							<select class="form-control" name="factura_estado_up" id="factura_estado" required="">
								<option value="">Seleccione una opción</option>
								<option value="0"<?php echo ($estado_factura == 0) ? ' selected=""' : ''; ?>>Pendiente<?php echo ($estado_factura == 0) ? ' (Actual)' : ''; ?></option>
								<option value="1"<?php echo ($estado_factura == 1) ? ' selected=""' : ''; ?>>Pagada<?php echo ($estado_factura == 1) ? ' (Actual)' : ''; ?></option>
							</select>
						</div>
					</div>
					<div class="col-12 col-sm-6 col-xl-3">
						<div class="form-group">
							<label for="factura_banco_id">Forma de pago</label>
							<select class="form-control" name="factura_banco_id_up" id="factura_banco_id" required="">
								<option value="">Seleccione una opción</option>
								<option value="0"<?php echo ($banco_id_factura == '0') ? ' selected=""' : ''; ?>>---CUENTA ASOCIADA AL CLIENTE---<?php echo ($banco_id_factura == '0') ? ' (Actual)' : ''; ?></option>
								<?php
								foreach($lista_bancos as $regBanco) {
									echo '<option value="' . $regBanco['id'] . '"' . ( ( $banco_id_factura == $regBanco['id']) ? ' selected=""' : '') . '>' . $regBanco['banco'] . ( ( $banco_id_factura == $regBanco['id']) ? ' (Actual)' : '') . '</option>';
								}
								?>
							</select>
						</div>
					</div>
<!--
					<div class="col-12">
						<div class="form-group">
							<label for="factura_observaciones">Observaciones</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="factura_observaciones_up" id="factura_observaciones" maxlength="100" value="<?php echo $observaciones_factura; ?>">
						</div>
					</div>
-->
					<input type="hidden" name="factura_observaciones_up" id="factura_observaciones" value="<?php echo $observaciones_factura; ?>">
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
				<?php echo $_SESSION['datos_cliente']['codigo'].' - '.$_SESSION['datos_cliente']['cliente']." (".$_SESSION['datos_cliente']['NIF'].")" ?>
				<button type="button" class="btn btn-danger" title="Quitar cliente" onclick="eliminar_cliente_update()"><i class="fas fa-user-times"></i></button>

				<?php } ?>
			</div>
		</div>
		<div class="container-fluid">
			<div class="table-responsive">
				<?php include_once 'invoice-table-details.php'; ?>
			</div>
		</div>
	</div>
	<?php } else { ?>
	<div class="alert alert-danger text-center" role="alert">
		<p><i class="fas fa-exclamation-triangle fa-5x"></i></p>
		<h4 class="alert-heading">¡Ocurrió un error inesperado!</h4>
		<p class="mb-0">Lo sentimos, no podemos mostrar la información solicitada debido a un error.</p>
	</div>
	<?php } ?>
</div>
<?php include_once 'invoice-modals-view.php'; ?>
<?php include_once project_path(DIR_INCLUDES . 'factura.php'); ?>
