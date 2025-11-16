<?php
	if($_SESSION['privilegio_gw'] != 1) {
		echo $lc->forzar_cierre_sesion_controlador();
		exit();
	}
?>

<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-user-secret fa-fw"></i> &nbsp; NUEVO USUARIO
	</h3>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a class="active" href="<?php echo SERVERURL; ?>user-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO USUARIO</a>
		</li>
		<li>
			<a href="<?php echo SERVERURL; ?>user-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE USUARIOS</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/usuarioAjax.php" method="POST" data-form="save" autocomplete="off">
		<?php include_once 'buttons-operations-save.php'; ?>
		<fieldset>
			<legend><i class="fas fa-address-card"></i> &nbsp; Información personal</legend>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-lg-6 col-md-12">
						<div class="form-group">
							<label for="usuario_nombre" class="bmd-label-floating">Nombre</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}" class="form-control" name="usuario_nombre_reg" id="usuario_nombre" maxlength="50" required="" >
						</div>
					</div>
					<div class="col-12 col-lg-6 col-md-12">
						<div class="form-group">
							<label for="usuario_apellido" class="bmd-label-floating">Apellidos</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}" class="form-control" name="usuario_apellidos_reg" id="usuario_apellidos" maxlength="50" required="" >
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
					<div class="col-12 col-lg-4 col-md-12">
						<div class="form-group">
							<label for="usuario_usuario" class="bmd-label-floating">Nombre de usuario</label>
							<input type="text" pattern="[a-zA-Z0-9]{1,50}" class="form-control" name="usuario_usuario_reg" id="usuario_usuario" maxlength="50" required="" >
						</div>
					</div>
					<div class="col-12 col-lg-4 col-md-12">
						<div class="form-group">
							<label for="usuario_clave_1" class="bmd-label-floating">Contraseña</label>
							<input type="password" class="form-control" name="usuario_clave_1_reg" id="usuario_clave_1" pattern="[a-zA-Z0-9$@.-]{5,50}" maxlength="50" required="" >
						</div>
					</div>
					<div class="col-12 col-lg-4 col-md-12">
						<div class="form-group">
							<label for="usuario_clave_2" class="bmd-label-floating">Repetir contraseña</label>
							<input type="password" class="form-control" name="usuario_clave_2_reg" id="usuario_clave_2" pattern="[a-zA-Z0-9$@.-]{5,50}" maxlength="50" required="" >
						</div>
					</div>
				</div>
			</div>
		</fieldset>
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
							<select class="form-control" name="usuario_privilegio_reg" required="">
								<option value="1" selected="">Control total</option>
								<option value="2">Edición</option>
								<option value="3">Registrar</option>
							</select>
						</div>
					</div>
				</div>
			</div>
		</fieldset>
	</form>
</div>