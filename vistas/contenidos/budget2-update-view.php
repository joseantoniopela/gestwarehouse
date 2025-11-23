<?php
if($_SESSION['privilegio_gw'] < 1 || $_SESSION['privilegio_gw'] > 2) {
	echo $lc->forzar_cierre_sesion_controlador();
	exit();
}
?>
<div class="full-box page-header">
	<h3 class="text-left"> <i class="fas fa-clipboard fa-fw"></i> &nbsp; ACTUALIZAR PRESUPUESTO 2 </h3>
</div>
<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li> <a href="<?php echo SERVERURL; ?>budget2-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE PRESUPUESTOS 2</a> </li>
	</ul>
</div>
<div class="container-fluid">
	<?php
	require_once project_path(DIR_CONTROLLERS . 'presupuesto2Controlador.php');
	$ins_presupuesto = new presupuesto2Controlador();
	$datos_presupuesto = $ins_presupuesto->datos_presupuesto2_controlador("unico", $pagina[1]);

	if($datos_presupuesto->rowCount() == 1) {
		$campos = $datos_presupuesto->fetch();

		if(empty($_SESSION['datos_presupuesto2'])) {
			$num_presupuesto = $campos['num_presupuesto'];
			$fecha_presupuesto = $campos['fecha'];
			$observaciones_presupuesto = $campos['observaciones'];
		} else {
			$num_presupuesto = $_SESSION['datos_presupuesto2']['num_presupuesto'];
			$fecha_presupuesto = $_SESSION['datos_presupuesto2']['fecha_presupuesto'];
			$observaciones_presupuesto = $_SESSION['datos_presupuesto2']['observaciones_presupuesto'];
		}

		// Obtenemos los datos del cliente y los ponemos en la sesión, por primera vez
		// Para que en cada recarga no vuelva a obtener los datos
		if(empty($_SESSION['cliente_eliminado'])) {
			require_once project_path(DIR_CONTROLLERS . 'clienteControlador.php');
			$ins_cliente = new clienteControlador();
			$datos_cliente = $ins_cliente->datos_cliente_controlador("unico", $lc->encryption( $campos['cliente_id']));
			$campos_cliente = $datos_cliente->fetch();

			$_SESSION['datos_cliente'] = [
				"ID" => $campos_cliente['id'],
				"codigo" => $campos_cliente['codigo'],
				"cliente" => $campos_cliente['cliente'],
				"contacto" => $campos_cliente['contacto'],
				"NIF" => $campos_cliente['nif'],];
		}

		// Obtenemos el detalle del presupuesto y se agrega en la sesión, por primera vez
		// Para que en cada recarga no vuelva a obtener los datos
		if(empty($_SESSION['datos_productos']) && empty($_SESSION['producto_eliminado'])) {
			$datos_detalle = $ins_presupuesto->datos_presupuesto2_controlador( "detalle", $pagina[1]);
			if( $datos_detalle->rowCount() > 0) {
				$campos_detalle = $datos_detalle->fetchAll();
				$i=0;
				foreach($campos_detalle as $regProducto) {
					$_SESSION['datos_productos'][$i] = [
						"id_presupuesto_producto" => $i,
						"ID" => $regProducto['producto_id'],
						"orden" => $regProducto['orden'],
						"codigo" => $regProducto['codigo'],
						"producto" => $regProducto['producto'],
						"cantidad" => number_format( $regProducto['cantidad'], 2, '.', ''),
						"precio" => number_format( $regProducto['precio'], 2, '.', '')
					];
					$i++;
				}
			}
		}

		?>
	<div class="container-fluid form-neon">
		<form class="FormularioAjax" action="<?php echo SERVERURL; ?>ajax/presupuesto2Ajax.php"  method="POST" data-form="update" autocomplete="off">
			<?php include_once 'buttons-operations-update.php'; ?>
			<input type="hidden" name="presupuesto_ejercicio_up" value="<?php echo $campos['ejercicio']; ?>">
			<input type="hidden" name="presupuesto_id_up" value="<?php echo $pagina[1]; ?>">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-sm-4 col-xl-2">
						<div class="form-group">
							<label for="presupuesto_num_presupuesto">Nº de presupuesto</label>
							<input type="type" pattern="[P][0-9]{1,10}" class="form-control" name="presupuesto_num_presupuesto_up" id="presupuesto_num_presupuesto" value="<?php echo $num_presupuesto; ?>" required="" title="El nº de presupuesto debe ser la letra P seguida de un número">
						</div>
					</div>
					<div class="col-12 col-sm-4 col-xl-2">
						<div class="form-group">
							<label for="presupuesto_fecha">Fecha</label>
							<input type="date" class="form-control" name="presupuesto_fecha_up" id="presupuesto_fecha" value="<?php echo $fecha_presupuesto; ?>" required="">
						</div>
					</div>
<!--
					<div class="col-12 col-sm-12 col-xl-6">
						<div class="form-group">
							<label for="presupuesto_observaciones">Observaciones</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="presupuesto_observaciones_up" id="presupuesto_observaciones" maxlength="100" value="<?php echo $observaciones_presupuesto; ?>">
						</div>
					</div>
-->
					<input type="hidden" name="presupuesto_observaciones_up" id="presupuesto_observaciones" value="<?php echo $observaciones_presupuesto; ?>">
				</div>
			</div>
		</form>
		<div class="container-fluid">
			<div> <span class="roboto-medium">OBSERVACIONES:</span>
				<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalObservaciones" title="OBSERVACIONES">
				<?php if($observaciones_presupuesto == "") { ?>
					<i class="fas fa-plus"></i><i class="fas fa-clipboard"> <span class="btn text-danger" >&nbsp; Agregar observaciones</span></i>
				<?php } else { ?>
					<i class="fas fa-edit"></i><i class="fas fa-clipboard"> <span class="btn text-danger" >&nbsp; Ver observaciones</span></i>
				<?php } ?>
				</button>
			</div>
		</div>
		<div class="container-fluid">
			<div> <span class="roboto-medium">CLIENTE:</span>
				<?php if(empty($_SESSION['datos_cliente'])) { ?>
				<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalCliente" title="AGREGAR CLIENTE"><i class="fas fa-plus"></i><i class="fas fa-user"> <span class="btn text-danger" >&nbsp; <i class="fas fa-exclamation-triangle"></i> Seleccione un cliente</span></i></button>
				<?php } else { ?>
				<?php echo $_SESSION['datos_cliente']['codigo'].' - '.$_SESSION['datos_cliente']['cliente']." (".$_SESSION['datos_cliente']['NIF'].")" ?>
				<button type="button" class="btn btn-danger" title="Quitar cliente" onclick="eliminar_cliente_update()"><i class="fas fa-user-times"></i></button>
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
							<th width="10%">PRECIO</th>
							<th width="10%">IMPORTE</th>
							<th width="15%">AGREGAR/ELIMINAR</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if(isset($_SESSION['datos_productos']) && count($_SESSION['datos_productos']) > 0) {
								$_SESSION['presupuesto2_productos'] = 0;
								$presupuesto_base = 0.0;
								//$presupuesto_iva = 0.0;
								//$presupuesto_total = 0.0;
								
								$contador=0;
								foreach ($_SESSION['datos_productos'] as $regProducto) {
									$contador++;
									$_SESSION['presupuesto2_productos'] += $regProducto['cantidad'];

									$importe_base = $regProducto['cantidad']*$regProducto['precio'];
									//$importe_iva = $importe_base * ($regProducto['iva']/100);
									$presupuesto_base += $importe_base;
									//$presupuesto_iva += $importe_iva;
									//$presupuesto_total += $importe_base + $importe_iva;
						?>
						<tr class="text-center" >
							<td><?php echo $regProducto['orden']; ?></td>
							<td class="text-left"><?php echo $regProducto['codigo']; ?></td>
							<td class="text-left"><?php echo $regProducto['producto']; ?></td>
							<td class="text-right"><?php echo number_format($regProducto['cantidad'],2,',','.'); ?></td>
							<td class="text-right"><?php echo number_format($regProducto['precio'],2,',','.'); ?>€</td>
							<td class="text-right"><?php echo number_format($importe_base,2,',','.'); ?>€</td>
							<td><button type="button" class="btn btn-warning" title="Quitar producto" onclick="eliminar_producto_update('<?php echo $regProducto['id_presupuesto_producto']; ?>')"> <i class="fas fa-trash-alt fa-xl"></i> </button></td>
						</tr>
						<?php 
								} 
						?>
						<tr class="text-center" >
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalProducto" title="Agregar producto"><i class="fas fa-square-plus fa-2xl"></i></button></td>
						</tr>
<!--
						<tr class="text-center bg-light">
							<td colspan="5" class="text-right"><strong>BASE IMPONIBLE</strong></td>
							<td class="text-right"><strong><?php echo number_format($presupuesto_base,2,',','.'); ?>€</strong></td>
							<td>&nbsp;</td>
						</tr>
						<tr class="text-center bg-light">
							<td colspan="5" class="text-right"><strong>IVA</strong></td>
							<td class="text-right"><strong><?php echo number_format($presupuesto_iva,2,',','.'); ?>€</strong></td>
							<td>&nbsp;</td>
						</tr>
						<tr class="text-center bg-light">
							<td colspan="5" class="text-right"><strong>TOTAL PRESUPUESTO</strong></td>
							<td class="text-right"><strong><?php echo number_format($presupuesto_total,2,',','.'); ?>€</strong></td>
							<td>&nbsp;</td>
						</tr>
-->
						<tr class="text-center bg-light">
							<td colspan="5" class="text-right"><strong>TOTAL</strong></td>
							<td class="text-right"><strong><?php echo number_format($presupuesto_base,2,',','.'); ?>€</strong></td>
							<td>&nbsp;</td>
						</tr>
						<?php
							} else {
								$_SESSION['presupuesto2_productos'] = 0;
								$presupuesto_base = 0;
								//$presupuesto_iva = 0;
								//$presupuesto_total = 0;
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
<?php include_once 'budget2-modals-view.php'; ?>
<?php include_once project_path(DIR_INCLUDES . 'presupuesto2.php'); ?>
