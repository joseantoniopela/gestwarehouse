<?php
if($_SESSION['privilegio_gw'] < 1 || $_SESSION['privilegio_gw'] > 2) {
	echo $lc->forzar_cierre_sesion_controlador();
	exit();
}
?>
<div class="full-box page-header">
	<h3 class="text-left"> <i class="fas fa-cubes-stacked fa-fw"></i> &nbsp; ACTUALIZAR ENTRADA DE STOCK </h3>
</div>
<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li> <a href="<?php echo SERVERURL; ?>stock-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE STOCKS</a> </li>
	</ul>
</div>
<div class="container-fluid">
	<?php
	require_once project_path(DIR_CONTROLLERS . 'stockControlador.php');
	$ins_stock = new stockControlador();
	$datos_stock = $ins_stock->datos_stock_controlador( "unico", $pagina[1]);

	if($datos_stock->rowCount() == 1) {
		$campos = $datos_stock->fetch();

		if(empty($_SESSION['datos_stock'])) {
			$fecha_stock = $campos['fecha'];
			$observaciones_stock = $campos['observaciones'];
		} else {
			$fecha_stock = $_SESSION['datos_stock']['fecha_stock'];
			$observaciones_stock = $_SESSION['datos_stock']['observaciones_stock'];
		}

		// Obtenemos los datos del proveedor y los ponemos en la sesión, por primera vez
		// Para que en cada recarga no vuelva a obtener los datos
		if(empty($_SESSION['proveedor_eliminado'])) {
			require_once project_path(DIR_CONTROLLERS . 'proveedorControlador.php');
			$ins_proveedor = new proveedorControlador();
			$datos_proveedor = $ins_proveedor->datos_proveedor_controlador( "unico", $lc->encryption( $campos['proveedor_id']));
			$campos_proveedor = $datos_proveedor->fetch();

			$_SESSION['datos_proveedor'] = ["ID" => $campos_proveedor['id'],
				"proveedor" => $campos_proveedor['proveedor'],
				"contacto" => $campos_proveedor['contacto'],
				"NIF" => $campos_proveedor['nif'],];
		}

		// Obtenemos el detalle del stock y se agrega en la sesión, por primera vez
		// Para que en cada recarga no vuelva a obtener los datos
		if(empty($_SESSION['datos_productos']) && empty($_SESSION['producto_eliminado'])) {
			$datos_detalle = $ins_stock->datos_stock_controlador("detalle", $pagina[1]);
			if($datos_detalle->rowCount() > 0) {
				$_SESSION['datos_productos'] = array();
				$campos_detalle = $datos_detalle->fetchAll();
				$i=0;
				foreach ($campos_detalle as $regProducto) {
					$_SESSION['datos_productos'][$i] = [
						"id_stock_producto" => $i,
						"ID" => $regProducto['producto_id'],
						"orden" => $regProducto['orden'],
						"codigo" => $regProducto['codigo'],
						"producto" => $regProducto['producto'],
						"cantidad" => number_format( $regProducto['cantidad'], 2, '.', '')];
					$i++;
				}
			}
		}
		?>
	<div class="container-fluid form-neon">
		<form class="FormularioAjax" action="<?php echo SERVERURL; ?>ajax/stockAjax.php"  method="POST" data-form="update" autocomplete="off">
			<?php include_once 'buttons-operations-update.php'; ?>
			<input type="hidden" name="stock_id_up" value="<?php echo $pagina[1]; ?>">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-sm-4 col-md-4 col-lg-3">
						<div class="form-group">
							<label for="stock_fecha">Fecha</label>
							<input type="date" class="form-control" name="stock_fecha_up" id="stock_fecha" value="<?php echo $fecha_stock; ?>" required="">
						</div>
					</div>
<!--
					<div class="col-12 col-sm-8 col-md-8 col-lg-9">
						<div class="form-group">
							<label for="stock_observaciones">Observaciones</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="stock_observaciones_up" id="stock_observaciones" maxlength="100" value="<?php echo $observaciones_stock; ?>">
						</div>
					</div>
-->
					<input type="hidden" name="stock_observaciones_up" id="stock_observaciones" value="<?php echo $observaciones_stock; ?>">
				</div>
			</div>
		</form>
		<div class="container-fluid">
			<div> <span class="roboto-medium">OBSERVACIONES:</span>
				<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalObservaciones" title="OBSERVACIONES">
				<?php if($observaciones_stock == "") { ?>
					<i class="fas fa-plus"></i><i class="fas fa-clipboard"> <span class="btn text-danger" >&nbsp; Agregar observaciones</span></i>
				<?php } else { ?>
					<i class="fas fa-edit"></i><i class="fas fa-clipboard"> <span class="btn text-danger" >&nbsp; Ver observaciones</span></i>
				<?php } ?>
				</button>
			</div>
		</div>
		<div class="container-fluid">
			<div> <span class="roboto-medium">PROVEEDOR:</span>
				<?php if(empty($_SESSION['datos_proveedor'])) { ?>
				<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalProveedor" title="AGREGAR PROVEEDOR"><i class="fas fa-plus"></i><i class="fas fa-truck"> <span class="btn text-danger" >&nbsp; <i class="fas fa-exclamation-triangle"></i> Seleccione un proveedor</span></i></button>
				<?php } else { ?>
				<?php echo $_SESSION['datos_proveedor']['proveedor']." (".$_SESSION['datos_proveedor']['NIF'].")" ?>
				<button type="button" class="btn btn-danger" title="Quitar proveedor" onclick="eliminar_proveedor_update()"><i class="fas fa-user-times"></i></button>
				<?php } ?>
			</div>
		</div>
		<div class="container-fluid">
			<div class="table-responsive">
				<table class="table table-dark table-sm">
					<thead>
						<tr class="text-center roboto-medium">
							<th width="10%">#</th>
							<th width="15%">CÓDIGO</th>
							<th>PRODUCTO</th>
							<th width="10%">CANTIDAD</th>
							<th width="15%">AGREGAR/ELIMINAR</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if(isset($_SESSION['datos_productos']) && count($_SESSION['datos_productos']) > 0) {
								$_SESSION['stock_productos'] = 0;
								
								$contador=0;
								foreach ($_SESSION['datos_productos'] as $regProducto) {
									$contador++;
									$_SESSION['stock_productos'] += $regProducto['cantidad'];
									
								
						?>
						<tr class="text-center" >
							<td><?php echo $contador; ?></td>
							<td class="text-left"><?php echo $regProducto['codigo']; ?></td>
							<td class="text-left"><?php echo $regProducto['producto']; ?></td>
							<td class="text-right"><?php echo number_format($regProducto['cantidad'],2,',','.'); ?></td>
							<td><button type="button" class="btn btn-warning" title="Quitar producto" onclick="eliminar_producto_update('<?php echo $regProducto['id_stock_producto']; ?>')"> <i class="fas fa-trash-alt fa-xl"></i> </button>
								</form></td>
						</tr>
						<?php 
								} 
						?>
						<tr class="text-center" >
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalProducto" title="Agregar producto"><i class="fas fa-square-plus fa-2xl"></i></button></td>
						</tr>
						<tr class="text-center bg-light">
							<td colspan="2" class="text-right"><strong>TOTALES</strong></td>
							<td class="text-center"><strong><?php echo $contador; ?></strong></td>
							<td class="text-right"><strong><?php echo number_format($_SESSION['stock_productos'],2,',','.'); ?></strong></td>
							<td>&nbsp;</td>
						</tr>
						<?php
							} else {
								$_SESSION['stock_productos'] = 0;
						?>
						<tr class="text-center" >
							<td colspan="4">No se han seleccionado productos</td>
							<td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalProducto" title="Agregar producto"><i class="fas fa-square-plus fa-2xl"></i></button></td>
						</tr>
						<?php
							}
						?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<?php } else { ?>
	<div class="alert alert-danger text-center" role="alert">
		<p><i class="fas fa-exclamation-triangle fa-5x"></i></p>
		<h4 class="alert-heading">¡Ocurrió un error inesperado!</h4>
		<p class="mb-0">Lo sentimos, no podemos mostrar la información solicitada debido a un error.</p>
	</div>
	<?php } ?>
</div>
<?php include_once 'stock-modals-view.php'; ?>
<?php include_once project_path(DIR_INCLUDES . 'stock.php'); ?>
