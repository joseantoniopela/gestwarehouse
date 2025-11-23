<?php
	if($lc->encryption($_SESSION['id_gw']) != $pagina[1]) {
		if($_SESSION['privilegio_gw'] != 1) {
			echo $lc->forzar_cierre_sesion_controlador();
			exit();
		}
	}
?>

<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-user-secret fa-fw"></i> &nbsp; ACTUALIZAR USUARIO
	</h3>
</div>

<?php if($_SESSION['privilegio_gw'] == 1) { ?>
<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a href="<?php echo SERVERURL; ?>user-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO USUARIO</a>
		</li>
		<li>
			<a href="<?php echo SERVERURL; ?>user-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE USUARIOS</a>
		</li>
	</ul>	
</div>
<?php } ?>

<div class="container-fluid">
<?php
	require_once project_path(DIR_CONTROLLERS . 'usuarioControlador.php');
	$ins_usuario = new usuarioControlador();

	$datos_usuario = $ins_usuario->datos_usuario_controlador("unico", $pagina[1]);

	if($datos_usuario->rowCount() == 1) {
		$campos = $datos_usuario->fetch();
?>
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/usuarioAjax.php" method="POST" data-form="update" autocomplete="off">
		<?php include_once 'buttons-operations-update.php'; ?>
		<input type="hidden" name="usuario_id_up" value="<?php echo $pagina[1]; ?>">
		<fieldset>
			<legend><i class="fas fa-address-card"></i> &nbsp; Información personal</legend>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-lg-6 col-md-12">
						<div class="form-group">
							<label for="usuario_nombre" class="bmd-label-floating">Nombre</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}" class="form-control" name="usuario_nombre_up" id="usuario_nombre" maxlength="50" required="" value="<?php echo $campos['nombre']; ?>">
						</div>
					</div>
					<div class="col-12 col-lg-6 col-md-12">
						<div class="form-group">
							<label for="usuario_apellido" class="bmd-label-floating">Apellidos</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}" class="form-control" name="usuario_apellidos_up" id="usuario_apellidos" maxlength="50" required="" value="<?php echo $campos['apellidos']; ?>">
						</div>
					</div>
				</div>
			</div>
		</fieldset>
		<br>
		<fieldset>
			<legend><i class="fas fa-user-lock"></i> &nbsp; Información de la cuenta</legend>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<div class="form-group">
							<label for="usuario_usuario" class="bmd-label-floating">Nombre de usuario</label>
							<input type="text" pattern="[a-zA-Z0-9]{1,50}" class="form-control" name="usuario_usuario_up" id="usuario_usuario" maxlength="50" required="" value="<?php echo $campos['usuario']; ?>">
						</div>
					</div>
				</div>
			</div>
		</fieldset>
		<br>
		<fieldset>
			<legend style="margin-top: 40px;"><i class="fas fa-lock"></i> &nbsp; Nueva contraseña</legend>
			<p>Para actualizar la contraseña de esta cuenta ingrese una nueva y vuelva a escribirla. En caso que no desee actualizarla debe dejar vacíos los dos campos de las contraseñas.</p>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="usuario_clave_nueva_1" class="bmd-label-floating">Contraseña</label>
							<input type="password" class="form-control" name="usuario_clave_nueva_1" id="usuario_clave_nueva_1" pattern="[a-zA-Z0-9$@.-]{5,50}" maxlength="50" >
						</div>
					</div>
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="usuario_clave_nueva_2" class="bmd-label-floating">Repetir contraseña</label>
							<input type="password" class="form-control" name="usuario_clave_nueva_2" id="usuario_clave_nueva_2" pattern="[a-zA-Z0-9$@.-]{5,50}" maxlength="50" >
						</div>
					</div>
				</div>
			</div>
		</fieldset>
		<?php if($_SESSION['privilegio_gw'] == 1) { ?>
		<br>
		<fieldset>
			<legend><i class="fas fa-medal"></i> &nbsp; Nivel de privilegio</legend>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<p><span class="badge badge-info">Control total (Administrador)</span> Permisos para añadir, actualizar y eliminar</p>
						<p><span class="badge badge-success">Edición</span> Permisos para añadir y actualizar</p>
						<p><span class="badge badge-dark">Registrar</span> Solo permisos para añadir</p>
						<div class="form-group">
							<select class="form-control" name="usuario_privilegio_up" required="">
								<option value="1" <?php if($campos['privilegio'] == 1) { echo 'selected=""'; } ?> >Control total <?php if($campos['privilegio'] == 1) { echo '(Actual)'; } ?></option>
								<option value="2" <?php if($campos['privilegio'] == 2) { echo 'selected=""'; } ?> >Edición <?php if($campos['privilegio'] == 2) { echo '(Actual)'; } ?></option>
								<option value="3" <?php if($campos['privilegio'] == 3) { echo 'selected=""'; } ?> >Registrar <?php if($campos['privilegio'] == 3) { echo '(Actual)'; } ?></option>
							</select>
						</div>
					</div>
				</div>
			</div>
		</fieldset>
		<?php } ?>
		<br>
		<fieldset>
			<p class="text-center">Para poder guardar los cambios en esta cuenta debe de ingresar su nombre de usuario y contraseña</p>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="usuario_admin" class="bmd-label-floating">Nombre de usuario</label>
							<input type="text" pattern="[a-zA-Z0-9]{1,50}" class="form-control" name="usuario_admin" id="usuario_admin" maxlength="35" required="" >
						</div>
					</div>
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="clave_admin" class="bmd-label-floating">Contraseña</label>
							<input type="password" class="form-control" name="clave_admin" id="clave_admin" pattern="[a-zA-Z0-9$@.-]{5,50}" maxlength="100" required="" >
						</div>
					</div>
				</div>
			</div>
		</fieldset>
		<?php if($lc->encryption($_SESSION['id_gw']) != $pagina[1]) { ?>
		<input type="hidden" name="tipo_cuenta" value="impropia">
		<?php } else { ?>
		<input type="hidden" name="tipo_cuenta" value="propia">
		<?php } ?>
	</form>
	<?php } else { ?>
	<div class="alert alert-danger text-center" role="alert">
		<p><i class="fas fa-exclamation-triangle fa-5x"></i></p>
		<h4 class="alert-heading">¡Ocurrió un error inesperado!</h4>
		<p class="mb-0">Lo sentimos, no podemos mostrar la información solicitada debido a un error.</p>
	</div>
	<?php } ?>
	
</div>