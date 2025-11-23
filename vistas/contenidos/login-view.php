<div class="title-container roboto-medium text-center">
	<h1 class="title-app">BIENVENIDO A <?php echo APP_NAME; ?></h1>
</div>
<div class="login-container">
	<div class="login-content">
		<p class="text-center">
			<i class="fas fa-user-circle fa-5x"></i>
		</p>
		<p class="text-center">
			Iniciar sesión
		</p>
		<form action="" method="POST" autocomplete="off" >
			<div class="form-group">
				<label for="UserName" class="bmd-label-floating"><i class="fas fa-user-secret"></i> &nbsp; Usuario</label>
				<input type="text" class="form-control" id="UserName" name="usuario_log" pattern="[a-zA-Z0-9]{1,50}" maxlength="50" required="" >
			</div>
			<div class="form-group">
				<label for="UserPassword" class="bmd-label-floating"><i class="fas fa-key"></i> &nbsp; Contraseña</label>
				<input type="password" class="form-control" id="UserPassword" name="clave_log" pattern="[a-zA-Z0-9$@.-]{5,50}" maxlength="50" required="" >
			</div>
			<button type="submit" class="btn-login text-center">ACCEDER</button>
		</form>
	</div>
</div>
<?php
	if(isset($_POST['usuario_log']) && isset($_POST['clave_log'])) {
		require_once project_path(DIR_CONTROLLERS . 'loginControlador.php');
		
		$ins_login=new loginControlador();
		
		$ins_login->iniciar_sesion_controlador();
	}
?>