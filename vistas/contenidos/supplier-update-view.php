<?php
	if($_SESSION['privilegio_gw'] < 1 || $_SESSION['privilegio_gw'] > 2) {
		echo $lc->forzar_cierre_sesion_controlador();
		exit();
	}
?>
<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-truck fa-fw"></i> &nbsp; ACTUALIZAR PROVEEDOR
	</h3>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a href="<?php echo SERVERURL; ?>supplier-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO PROVEEDOR</a>
		</li>
		<li>
			<a href="<?php echo SERVERURL; ?>supplier-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE PROVEEDORES</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">
<?php
	require_once project_path(DIR_CONTROLLERS . 'proveedorControlador.php');
	$ins_proveedor = new proveedorControlador();

	$datos_proveedor = $ins_proveedor->datos_proveedor_controlador("unico", $pagina[1]);

	if($datos_proveedor->rowCount() == 1) {
		$campos = $datos_proveedor->fetch();
?>
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/proveedorAjax.php" method="POST" data-form="update" autocomplete="off">
		<?php include_once 'buttons-operations-update.php'; ?>
		<input type="hidden" name="proveedor_id_up" value="<?php echo $pagina[1]; ?>">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12 col-xl-2 col-lg-3">
					<div class="form-group">
						<label for="proveedor_nif" class="bmd-label-floating">NIF</label>
						<input type="text" pattern="([a-z]|[A-Z]|[0-9])([-]{0,1})([0-9]{7})([0-9]{7}|[-]{0,1})([a-z]|[A-Z]|[0-9])" class="form-control" name="proveedor_nif_up" id="proveedor_nif" maxlength="10" value="<?php echo $campos['nif']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-3 col-lg-9">
					<div class="form-group">
						<label for="proveedor_contacto" class="bmd-label-floating">Contacto</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="proveedor_contacto_up" id="proveedor_contacto" maxlength="100" value="<?php echo $campos['contacto']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-7 col-lg-12">
					<div class="form-group">
						<label for="proveedor_proveedor" class="bmd-label-floating">Proveedor</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="proveedor_proveedor_up" id="proveedor_proveedor" maxlength="100" required="" value="<?php echo $campos['proveedor']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-12">
					<div class="form-group">
						<label for="proveedor_domicilio" class="bmd-label-floating">Domicilio</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="proveedor_domicilio_up" id="proveedor_domicilio" maxlength="100" value="<?php echo $campos['domicilio']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-6">
					<div class="form-group">
						<label for="proveedor_poblacion" class="bmd-label-floating">Población</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="proveedor_poblacion_up" id="proveedor_poblacion" maxlength="100" value="<?php echo $campos['poblacion']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-4">
					<div class="form-group">
						<label for="proveedor_provincia" class="bmd-label-floating">Provincia</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}" class="form-control" name="proveedor_provincia_up" id="proveedor_provincia" maxlength="50" value="<?php echo $campos['provincia']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-2">
					<div class="form-group">
						<label for="proveedor_cod_postal" class="bmd-label-floating">C.P.</label>
						<input type="text" pattern="[0-9]{1,5}" class="form-control" name="proveedor_cod_postal_up" id="proveedor_cod_postal" maxlength="5" value="<?php echo $campos['cod_postal']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-4">
					<div class="form-group">
						<label for="proveedor_telefono" class="bmd-label-floating">Teléfono</label>
						<input type="text" pattern="[0-9()+]{1,12}" class="form-control" name="proveedor_telefono_up" id="proveedor_telefono" maxlength="12" value="<?php echo $campos['telefono']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-4">
					<div class="form-group">
						<label for="proveedor_movil" class="bmd-label-floating">Móvil</label>
						<input type="text" pattern="[0-9()+]{1,12}" class="form-control" name="proveedor_movil_up" id="proveedor_movil" maxlength="12" value="<?php echo $campos['movil']; ?>">
					</div>
				</div>
				<div class="col-12 col-lg-4">
					<div class="form-group">
						<label for="proveedor_fax" class="bmd-label-floating">Fax</label>
						<input type="text" pattern="[0-9()+]{1,12}" class="form-control" name="proveedor_fax_up" id="proveedor_fax" maxlength="12" value="<?php echo $campos['fax']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-6 col-lg-12">
					<div class="form-group">
						<label for="proveedor_email" class="bmd-label-floating">E-mail</label>
						<input type="text" class="form-control" name="proveedor_email_up" id="proveedor_email" maxlength="100" value="<?php echo $campos['email']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-6 col-lg-12">
					<div class="form-group">
						<label for="proveedor_web" class="bmd-label-floating">Web</label>
						<input type="text" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" class="form-control" name="proveedor_web_up" id="proveedor_web" maxlength="100" value="<?php echo $campos['web']; ?>">
					</div>
				</div>
				<div class="col-12">
					<div class="form-group">
						<label for="proveedor_cuenta" class="bmd-label-floating">Cuenta</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="proveedor_cuenta_up" id="proveedor_cuenta" maxlength="100" value="<?php echo $campos['cuenta']; ?>">
					</div>
				</div>
				<div class="col-12">
					<div class="form-group">
						<label for="proveedor_observaciones" class="bmd-label-floating">Observaciones</label>
						<input type="text" class="form-control" name="proveedor_observaciones_up" id="proveedor_observaciones" maxlength="100" value="<?php echo $campos['observaciones']; ?>">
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