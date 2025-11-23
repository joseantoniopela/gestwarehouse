<?php
	require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
	$ins_ejercicio = new ejercicioControlador();
?>
<nav class="full-box navbar-info">
	<a href="#" class="float-left show-nav-lateral">
		<i class="fas fa-exchange-alt"></i>
	</a>
	<div class="float-left justify-content-center align-middle title-app"><h2><a href="<?php echo SERVERURL; ?>home/"><?php echo APP_NAME; ?><?php echo ' (Ejercicio activo: '.$ins_ejercicio->ejercicio_activo_controlador().')'; ?></h2></a></div>
	<a href="<?php echo SERVERURL."user-update/".$lc->encryption($_SESSION['id_gw']); ?>" title="Actualizar usuario">
		<i class="fas fa-user-cog"></i>
	</a>
	<a href="#" class="btn-exit-system" title="Salir" id="iconExit">
		<i class="fas fa-power-off"></i>
	</a>
</nav>
<input type="hidden" id="ejercicio_activo" value="<?php echo $ins_ejercicio->ejercicio_activo_controlador(); ?>">