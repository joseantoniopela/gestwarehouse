<?php
	if($_SESSION['privilegio_gw'] < 1 || $_SESSION['privilegio_gw'] > 2) {
		echo $lc->forzar_cierre_sesion_controlador();
		exit();
	}
?>
<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-boxes fa-fw"></i> &nbsp; ACTUALIZAR FAMILIA
	</h3>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a href="<?php echo SERVERURL; ?>family-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVA FAMILIA</a>
		</li>
		<li>
			<a href="<?php echo SERVERURL; ?>family-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE FAMILIAS</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">
<?php
	require_once project_path(DIR_CONTROLLERS . 'familiaControlador.php');
	$ins_familia = new familiaControlador();

	$datos_familia = $ins_familia->datos_familia_controlador("unico", $pagina[1]);

	if($datos_familia->rowCount() == 1) {
		$campos = $datos_familia->fetch();
?>
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/familiaAjax.php" method="POST" data-form="update" autocomplete="off">
		<?php include_once 'buttons-operations-update.php'; ?>
		<input type="hidden" name="familia_id_up" id="familia_id_up" value="<?php echo $pagina[1]; ?>">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="form-group">
						<label for="familia_familia" class="bmd-label-floating">Familia</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="familia_familia_up" id="familia_familia" maxlength="100" required="" value="<?php echo $campos['familia']; ?>">
					</div>
				</div>
				<div class="col-12">
					<div class="form-group">
						<label for="familia_descripcion" class="bmd-label-floating">Descripción</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="familia_descripcion_up" id="familia_descripcion" maxlength="100" value="<?php echo $campos['descripcion']; ?>">
					</div>
				</div>
				<div class="col-12">
					<div class="form-group text-center" id="lista_productos">
						<!--<button type="button" id="ver_productos" class="btn btn-raised btn-info btn-lg" onclick="ver_productos_familia()"><i class="fas fa-pallet fa-fw"></i> VER PRODUCTOS</button>-->
						<?php echo $ins_familia->ver_productos_familia_controlador($pagina[1]); ?>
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
<?php include_once project_path(DIR_INCLUDES . 'familia.php'); ?>
