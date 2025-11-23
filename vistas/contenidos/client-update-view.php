<?php
if($_SESSION['privilegio_gw'] < 1 || $_SESSION['privilegio_gw'] > 2) {
	echo $lc->forzar_cierre_sesion_controlador();
	exit();
}
?>
<div class="full-box page-header">
	<h3 class="text-left"> <i class="fas fa-users fa-fw"></i> &nbsp; ACTUALIZAR CLIENTE </h3>
</div>
<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li> <a href="<?php echo SERVERURL; ?>client-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO CLIENTE</a> </li>
		<li> <a href="<?php echo SERVERURL; ?>client-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE CLIENTES</a> </li>
	</ul>
</div>
<div class="container-fluid">
	<?php
	require_once project_path(DIR_CONTROLLERS . 'clienteControlador.php');
	$ins_cliente = new clienteControlador();

	$datos_cliente = $ins_cliente->datos_cliente_controlador( "unico", $pagina[1]);

	if( $datos_cliente->rowCount() == 1) {
		$campos = $datos_cliente->fetch();
		?>
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/clienteAjax.php" method="POST" data-form="update" autocomplete="off">
		<?php include_once 'buttons-operations-update.php'; ?>
		<input type="hidden" name="cliente_id_up" value="<?php echo $pagina[1]; ?>">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12 col-xl-2 col-lg-3">
					<div class="form-group">
						<label for="cliente_codigo" class="bmd-label-floating">Código</label>
						<input type="text" pattern="[0-9]{1,10}" class="form-control" name="cliente_codigo_up" id="cliente_codigo" maxlength="10" value="<?php echo $campos['codigo']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-2 col-lg-3">
					<div class="form-group">
						<label for="cliente_nif" class="bmd-label-floating">NIF</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,16}" class="form-control" name="cliente_nif_up" id="cliente_nif" maxlength="16" value="<?php echo $campos['nif']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-8 col-lg-6">
					<div class="form-group">
						<label for="cliente_contacto" class="bmd-label-floating">Contacto</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="cliente_contacto_up" id="cliente_contacto" maxlength="100" value="<?php echo $campos['contacto']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-3 col-lg-3">
					<div class="form-group">
						<label for="cliente_titulo" class="bmd-label-floating">Título</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,10}" class="form-control" name="cliente_titulo_up" id="cliente_titulo" maxlength="10" value="<?php echo $campos['titulo']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-9 col-lg-9">
					<div class="form-group">
						<label for="cliente_cliente" class="bmd-label-floating">Cliente</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="cliente_cliente_up" id="cliente_cliente" maxlength="100" required="" value="<?php echo $campos['cliente']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-12 col-lg-12">
					<div class="form-group">
						<label for="cliente_domicilio" class="bmd-label-floating">Domicilio</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="cliente_domicilio_up" id="cliente_domicilio" maxlength="100" value="<?php echo $campos['domicilio']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-4 col-lg-6">
					<div class="form-group">
						<label for="cliente_poblacion" class="bmd-label-floating">Población</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="cliente_poblacion_up" id="cliente_poblacion" maxlength="100" value="<?php echo $campos['poblacion']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-4 col-lg-4">
					<div class="form-group">
						<label for="cliente_provincia" class="bmd-label-floating">Provincia</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}" class="form-control" name="cliente_provincia_up" id="cliente_provincia" maxlength="50" value="<?php echo $campos['provincia']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-4 col-lg-2">
					<div class="form-group">
						<label for="cliente_cod_postal" class="bmd-label-floating">C.P.</label>
						<input type="text" pattern="[0-9]{1,5}" class="form-control" name="cliente_cod_postal_up" id="cliente_cod_postal" maxlength="5" value="<?php echo $campos['cod_postal']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-4 col-lg-4">
					<div class="form-group">
						<label for="cliente_telefono" class="bmd-label-floating">Teléfono</label>
						<input type="text" pattern="[0-9()+]{1,12}" class="form-control" name="cliente_telefono_up" id="cliente_telefono" maxlength="12" value="<?php echo $campos['telefono']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-4 col-lg-4">
					<div class="form-group">
						<label for="cliente_movil" class="bmd-label-floating">Móvil</label>
						<input type="text" pattern="[0-9()+]{1,12}" class="form-control" name="cliente_movil_up" id="cliente_movil" maxlength="12" value="<?php echo $campos['movil']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-4 col-lg-4">
					<div class="form-group">
						<label for="cliente_fax" class="bmd-label-floating">Fax</label>
						<input type="text" pattern="[0-9()+]{1,12}" class="form-control" name="cliente_fax_up" id="cliente_fax" maxlength="12" value="<?php echo $campos['fax']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-6 col-lg-6">
					<div class="form-group">
						<label for="cliente_email" class="bmd-label-floating">E-mail</label>
						<input type="text" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" class="form-control" name="cliente_email_up" id="cliente_email" maxlength="100" value="<?php echo $campos['email']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-6 col-lg-6">
					<div class="form-group">
						<label for="cliente_web" class="bmd-label-floating">Web</label>
						<input type="text" class="form-control" name="cliente_web_up" id="cliente_web" maxlength="100" value="<?php echo $campos['web']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-6 col-lg-6">
					<div class="form-group">
						<label for="cliente_cuenta" class="bmd-label-floating">Cuenta</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="cliente_cuenta_up" id="cliente_cuenta" maxlength="100" value="<?php echo $campos['cuenta']; ?>">
					</div>
				</div>
				<div class="col-12 col-xl-6 col-lg-6">
					<div class="form-group">
						<label for="cliente_observaciones" class="bmd-label-floating">Observaciones</label>
						<input type="text" class="form-control" name="cliente_observaciones_up" id="cliente_observaciones" maxlength="100" value="<?php echo $campos['observaciones']; ?>">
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
