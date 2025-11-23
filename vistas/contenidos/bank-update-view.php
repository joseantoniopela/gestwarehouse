<?php
if($_SESSION['privilegio_gw'] < 1 || $_SESSION['privilegio_gw'] > 2) {
	echo $lc->forzar_cierre_sesion_controlador();
	exit();
}
?>
<div class="full-box page-header">
	<h3 class="text-left"> <i class="fas fa-building-columns fa-fw"></i> &nbsp; ACTUALIZAR FORMA DE PAGO </h3>
</div>
<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li> <a href="<?php echo SERVERURL; ?>bank-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVA FORMA DE PAGO</a> </li>
		<li> <a href="<?php echo SERVERURL; ?>bank-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE FORMAS DE PAGO</a> </li>
	</ul>
</div>
<div class="container-fluid">
	<?php
	require_once project_path(DIR_CONTROLLERS . 'bancoControlador.php');
	$ins_banco = new bancoControlador();

	$datos_banco = $ins_banco->datos_banco_controlador( "unico", $pagina[1]);

	if( $datos_banco->rowCount() == 1) {
		$campos = $datos_banco->fetch();
		?>
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/bancoAjax.php" method="POST" data-form="update" autocomplete="off">
		<?php include_once 'buttons-operations-update.php'; ?>
		<input type="hidden" name="banco_id_up" value="<?php echo $pagina[1]; ?>">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="form-group">
						<label for="banco_banco" class="bmd-label-floating">Forma de pago</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="banco_banco_up" id="banco_banco" maxlength="100" required="" value="<?php echo $campos['banco']; ?>">
					</div>
				</div>
				<div class="col-12">
					<div class="form-group">
						<label for="banco_iban" class="bmd-label-floating">IBAN</label>
						<input type="text" class="form-control" name="banco_iban_up" id="banco_iban" maxlength="24" value="<?php echo $campos['iban']; ?>">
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
