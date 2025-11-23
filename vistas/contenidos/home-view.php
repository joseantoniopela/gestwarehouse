<?php
	require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
	$ins_ejercicio = new ejercicioControlador();
?>
<!-- Page header -->
<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fab fa-dashcube fa-fw"></i> &nbsp; CUADRO DE MANDOS
	</h3>
</div>

<!-- Content -->
<div class="full-box tile-container">
	<?php
		require_once project_path(DIR_CONTROLLERS . 'clienteControlador.php');
		$ins_cliente = new clienteControlador();
		$total_clientes = $ins_cliente->datos_cliente_controlador("contar", 0);
	?>
	<a href="<?php echo SERVERURL; ?>client-list/" class="tile">
		<div class="tile-tittle">Clientes</div>
		<div class="tile-icon">
			<i class="fas fa-users fa-fw"></i>
			<p><?php echo $total_clientes->rowCount(); ?> Registrados</p>
		</div>
	</a>
	
	<?php
		require_once project_path(DIR_CONTROLLERS . 'facturaControlador.php');
		$ins_factura = new facturaControlador();
		$total_facturas = $ins_factura->datos_factura_controlador("contar", 0);
	?>
	<a href="<?php echo SERVERURL; ?>invoice-list/" class="tile">
		<div class="tile-tittle">Facturas</div>
		<div class="tile-icon">
			<i class="fas fa-file-invoice fa-fw"></i>
			<p><?php echo $total_facturas->rowCount(); ?> Registradas</p>
		</div>
	</a>
	
	<?php
		require_once project_path(DIR_CONTROLLERS . 'albaranControlador.php');
		$ins_albaran = new albaranControlador();
		$total_albaranes = $ins_albaran->datos_albaran_controlador("contar", 0);
	?>
	<a href="<?php echo SERVERURL; ?>delivery-list/" class="tile">
		<div class="tile-tittle">Albaranes</div>
		<div class="tile-icon">
			<i class="fas fa-clipboard fa-fw"></i>
			<p><?php echo $total_albaranes->rowCount(); ?> Registrados</p>
		</div>
	</a>
	
	<?php
		require_once project_path(DIR_CONTROLLERS . 'presupuestoControlador.php');
		$ins_presupuesto = new presupuestoControlador();
		$total_presupuestos = $ins_presupuesto->datos_presupuesto_controlador("contar", 0);
	?>
	<a href="<?php echo SERVERURL; ?>budget-list/" class="tile">
		<div class="tile-tittle">Presupuestos</div>
		<div class="tile-icon">
			<i class="fas fa-file-lines fa-fw"></i>
			<p><?php echo $total_presupuestos->rowCount(); ?> Registrados</p>
		</div>
	</a>
	
	<?php
		require_once project_path(DIR_CONTROLLERS . 'presupuesto2Controlador.php');
		$ins_presupuesto2 = new presupuesto2Controlador();
		$total_presupuestos2 = $ins_presupuesto2->datos_presupuesto2_controlador("contar", 0);
	?>
	<a href="<?php echo SERVERURL; ?>budget2-list/" class="tile">
		<div class="tile-tittle">Presupuestos 2</div>
		<div class="tile-icon">
			<i class="fas fa-file-lines fa-fw"></i>
			<p><?php echo $total_presupuestos2->rowCount(); ?> Registrados</p>
		</div>
	</a>
	
	<?php
		require_once project_path(DIR_CONTROLLERS . 'productoControlador.php');
		$ins_producto = new productoControlador();
		$total_productos = $ins_producto->datos_producto_controlador("contar", 0);
	?>
	<a href="<?php echo SERVERURL; ?>product-list/" class="tile">
		<div class="tile-tittle">Productos</div>
		<div class="tile-icon">
			<i class="fas fa-pallet fa-fw"></i>
			<p><?php echo $total_productos->rowCount(); ?> Registrados</p>
		</div>
	</a>
	
	<?php
		require_once project_path(DIR_CONTROLLERS . 'familiaControlador.php');
		$ins_familia = new familiaControlador();
		$total_familias = $ins_familia->datos_familia_controlador("contar", 0);
	?>
	<a href="<?php echo SERVERURL; ?>family-list/" class="tile">
		<div class="tile-tittle">Familias</div>
		<div class="tile-icon">
			<i class="fas fa-boxes fa-fw"></i>
			<p><?php echo $total_familias->rowCount(); ?> Registradas</p>
		</div>
	</a>

	<?php
		require_once project_path(DIR_CONTROLLERS . 'proveedorControlador.php');
		$ins_proveedor = new proveedorControlador();
		$total_proveedores = $ins_proveedor->datos_proveedor_controlador("contar", 0);
	?>
	<a href="<?php echo SERVERURL; ?>supplier-list/" class="tile">
		<div class="tile-tittle">Proveedores</div>
		<div class="tile-icon">
			<i class="fas fa-truck fa-fw"></i>
			<p><?php echo $total_proveedores->rowCount(); ?> Registrados</p>
		</div>
	</a>
	
	<?php
		require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
		$ins_ejercicio = new ejercicioControlador();
		$total_ejercicios = $ins_ejercicio->datos_ejercicio_controlador("contar", 0);
	?>
	<a href="<?php echo SERVERURL; ?>year-list/" class="tile">
		<div class="tile-tittle">Ejercicios</div>
		<div class="tile-icon">
			<i class="fas fa-layer-group fa-fw"></i>
			<p><?php echo $total_ejercicios->rowCount(); ?> Registrados</p>
		</div>
	</a>

	<?php
		require_once project_path(DIR_CONTROLLERS . 'bancoControlador.php');
		$ins_banco = new bancoControlador();
		$total_bancos = $ins_banco->datos_banco_controlador("contar", 0);
	?>
	<a href="<?php echo SERVERURL; ?>bank-list/" class="tile">
		<div class="tile-tittle">Formas de Pago</div>
		<div class="tile-icon">
			<i class="fas fa-building-columns fa-fw"></i>
			<p><?php echo $total_bancos->rowCount(); ?> Registrados</p>
		</div>
	</a>

	<?php
			if($_SESSION['privilegio_gw'] == 1) {
				require_once project_path(DIR_CONTROLLERS . 'usuarioControlador.php');
				$ins_usuario = new usuarioControlador();
				$total_usuarios = $ins_usuario->datos_usuario_controlador("contar", 0);
	?>
	<a href="<?php echo SERVERURL; ?>user-list/" class="tile">
		<div class="tile-tittle">Usuarios</div>
		<div class="tile-icon">
			<i class="fas fa-user-secret fa-fw"></i>
			<p><?php echo $total_usuarios->rowCount(); ?> Registrados</p>
		</div>
	</a>
	<?php } ?>

	<a href="<?php echo SERVERURL; ?>company/" class="tile">
		<div class="tile-tittle">Datos de la Empresa</div>
		<div class="tile-icon">
			<i class="fas fa-store-alt fa-fw"></i>
			<p>&nbsp;</p>
		</div>
	</a>
</div>