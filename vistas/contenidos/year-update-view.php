<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-layer-group fa-fw"></i> &nbsp; ACTUALIZAR EJERCICIO
	</h3>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a href="<?php echo SERVERURL; ?>year-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO EJERCICIO</a>
		</li>
		<li>
			<a href="<?php echo SERVERURL; ?>year-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE EJERCICIOS</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">
<?php
	require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
	$ins_ejercicio = new ejercicioControlador();

	$datos_ejercicio = $ins_ejercicio->datos_ejercicio_controlador("unico", $pagina[1]);

	if($datos_ejercicio->rowCount() == 1) {
		$campos = $datos_ejercicio->fetch();
?>
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/ejercicioAjax.php" method="POST" data-form="update" autocomplete="off">
		<?php include_once 'buttons-operations-update.php'; ?>
		<input type="hidden" name="ejercicio_id_up" value="<?php echo $pagina[1]; ?>">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12 col-md-6">
					<div class="form-group">
						<label for="ejercicio_ejercicio" class="bmd-label-floating">Ejercicio</label>
						<input type="text" pattern="[0-9]{4}" class="form-control" name="ejercicio_ejercicio_up" id="ejercicio_ejercicio" maxlength="4" required="" value="<?php echo $campos['ejercicio']; ?>" readonly>
					</div>
				</div>
				<div class="col-12 col-md-6">
					<div class="form-group">
						<label for="ejercicio_activo" class="bmd-label-floating">Activo</label>
						<select class="form-control" name="ejercicio_activo_up" id="ejercicio_activo" required="">
							<option value="1" <?php if($campos['activo'] == 1) { echo 'selected=""'; } ?> >Sí <?php if($campos['activo'] == 1) { echo '(Actual)'; } ?></option>
							<option value="0" <?php if($campos['activo'] == 0) { echo 'selected=""'; } ?> >No <?php if($campos['activo'] == 0) { echo '(Actual)'; } ?></option>
						</select>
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