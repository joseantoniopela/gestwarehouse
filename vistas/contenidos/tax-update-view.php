<?php
	if($_SESSION['privilegio_gw'] < 1 || $_SESSION['privilegio_gw'] > 2) {
		echo $lc->forzar_cierre_sesion_controlador();
		exit();
	}
?>
<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-ticket-alt fa-fw"></i> &nbsp; ACTUALIZAR IMPUESTO
	</h3>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a href="<?php echo SERVERURL; ?>tax-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO IMPUESTO</a>
		</li>
		<li>
			<a href="<?php echo SERVERURL; ?>tax-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE IMPUESTOS</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">
<?php
	require_once project_path(DIR_CONTROLLERS . 'impuestoControlador.php');
	$ins_impuesto = new impuestoControlador();

	$datos_impuesto = $ins_impuesto->datos_impuesto_controlador("unico", $pagina[1]);

	if($datos_impuesto->rowCount() == 1) {
		$campos = $datos_impuesto->fetch();
		$campos['tipo'] = number_format($campos['tipo'], 2, ',', '.');
?>
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/impuestoAjax.php" method="POST" data-form="update" autocomplete="off">
		<input type="hidden" name="impuesto_id_up" value="<?php echo $pagina[1]; ?>">
		<fieldset>
			<legend><i class="fas fa-ticket-alt"></i> &nbsp; Información del impuesto</legend>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="impuesto_impuesto" class="bmd-label-floating">Tipo</label>
							<input type="text" pattern="(([0-9,]{1,2})+(,[0-9]{2})?)" class="form-control" name="impuesto_impuesto_up" id="impuesto_impuesto" maxlength="5" value="<?php echo $campos['tipo']; ?>" required="">
						</div>
					</div>
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="impuesto_descripcion" class="bmd-label-floating">Descripción</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="impuesto_descripcion_up" id="impuesto_descripcion" maxlength="100" value="<?php echo $campos['descripcion']; ?>">
						</div>
					</div>
				</div>
			</div>
		</fieldset>
		<br><br><br>
		<p class="text-center" style="margin-top: 40px;">
			<button type="submit" class="btn btn-raised btn-success btn-sm"><i class="fas fa-sync-alt"></i> &nbsp; ACTUALIZAR</button>
		</p>
	</form>
<?php } else { ?>
	<div class="alert alert-danger text-center" role="alert">
		<p><i class="fas fa-exclamation-triangle fa-5x"></i></p>
		<h4 class="alert-heading">¡Ocurrió un error inesperado!</h4>
		<p class="mb-0">Lo sentimos, no podemos mostrar la información solicitada debido a un error.</p>
	</div>
<?php } ?>
	
</div>