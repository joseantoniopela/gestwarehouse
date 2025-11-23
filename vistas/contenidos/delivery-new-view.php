<?php
$ins_albaran = new albaranControlador();

$ins_ejercicio = new ejercicioControlador();
require_once project_path(DIR_CONTROLLERS . 'albaranControlador.php');
require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
$ejercicio_activo = $ins_ejercicio->ejercicio_activo_controlador();

if(empty($_SESSION['datos_albaran'])) {
	$num_albaran = $ins_albaran::obtener_nuevo_num_albaran_controlador();
	$fecha_albaran = date('Y-m-d');
	$observaciones_albaran = "";
} else {
	$num_albaran = $_SESSION['datos_albaran']['num_albaran'];
	$fecha_albaran = $_SESSION['datos_albaran']['fecha_albaran'];
	$observaciones_albaran = $_SESSION['datos_albaran']['observaciones_albaran'];
}
?>
<div class="full-box page-header">
	<h3 class="text-left"> <i class="fas fa-clipboard fa-fw"></i> &nbsp; NUEVO ALBARÁN </h3>
</div>
<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li> <a class="active" href="<?php echo SERVERURL; ?>delivery-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO ALBARÁN</a> </li>
		<li> <a href="<?php echo SERVERURL; ?>delivery-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE ALBARANES</a> </li>
	</ul>
</div>
<div class="container-fluid">
	<div class="container-fluid form-neon">
		<form class="FormularioAjax" action="<?php echo SERVERURL; ?>ajax/albaranAjax.php"  method="POST" data-form="save" autocomplete="off">
			<?php include_once 'buttons-operations-save.php'; ?>
			<input type="hidden" name="albaran_ejercicio_reg" value="<?php echo $ejercicio_activo; ?>">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-sm-6 col-xl-2">
						<div class="form-group">
							<label for="albaran_num_albaran">Nº de albarán</label>
							<input type="type" pattern="[0-9]{1,4}[\-]?[0-9]{4}" class="form-control" name="albaran_num_albaran_reg" id="albaran_num_albaran" value="<?php echo $num_albaran; ?>" required="" title="El nº de albarán debe ser XXXX-XXXX">
						</div>
					</div>
					<div class="col-12 col-sm-6 col-xl-2">
						<div class="form-group">
							<label for="albaran_fecha">Fecha</label>
							<input type="date" class="form-control" name="albaran_fecha_reg" id="albaran_fecha" value="<?php echo $fecha_albaran ?>" required="">
						</div>
					</div>
<!--
					<div class="col-12 col-sm-12 col-xl-8">
						<div class="form-group">
							<label for="albaran_observaciones">Observaciones</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="albaran_observaciones_reg" id="albaran_observaciones" maxlength="100" value="<?php echo $observaciones_albaran; ?>">
						</div>
					</div>
-->
					<input type="hidden" name="albaran_observaciones_reg" id="albaran_observaciones" value="<?php echo $observaciones_albaran; ?>">
				</div>
			</div>
		</form>
		<div class="container-fluid">
			<div> <span class="roboto-medium">OBSERVACIONES:</span>
				<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalObservaciones" title="OBSERVACIONES">
				<?php if($observaciones_albaran == "") { ?>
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
				<?php echo $_SESSION['datos_cliente']['cliente']." (".$_SESSION['datos_cliente']['NIF'].")" ?>
				<button type="button" class="btn btn-danger" title="Quitar cliente" onclick="eliminar_cliente()"><i class="fas fa-user-times"></i></button>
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
								$_SESSION['albaran_productos'] = 0;
								$albaran_base = 0.0;
								$albaran_iva = 0.0;
								$albaran_total = 0.0;
								
								$contador=0;
								foreach ($_SESSION['datos_productos'] as $regProducto) {
									$contador++;
									$_SESSION['albaran_productos'] += $regProducto['cantidad'];

									$importe_base = $regProducto['cantidad']*$regProducto['precio'];
									$importe_iva = $importe_base * ($regProducto['iva']/100);
									$albaran_base += $importe_base;
									$albaran_iva += $importe_iva;
									$albaran_total += $importe_base + $importe_iva;
						?>
						<tr class="text-center" >
							<td><?php echo $contador; ?></td>
							<td class="text-left"><?php echo $regProducto['codigo']; ?></td>
							<td class="text-left"><?php echo $regProducto['producto']; ?></td>
							<td class="text-right"><?php echo number_format($regProducto['cantidad'],2,',','.'); ?></td>
							<td class="text-right"><?php echo number_format($regProducto['precio'],2,',','.'); ?>€</td>
							<td class="text-right"><?php echo number_format($importe_base,2,',','.'); ?>€</td>
							<td><button type="button" class="btn btn-warning" title="Quitar producto" onclick="eliminar_producto('<?php echo $regProducto['id_albaran_producto']; ?>')"> <i class="fas fa-trash-alt fa-xl"></i> </button></td>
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
						<tr class="text-center bg-light">
							<td colspan="5" class="text-right"><strong>BASE IMPONIBLE</strong></td>
							<td class="text-right"><strong><?php echo number_format($albaran_base,2,',','.'); ?>€</strong></td>
							<td>&nbsp;</td>
						</tr>
						<tr class="text-center bg-light">
							<td colspan="5" class="text-right"><strong>IVA</strong></td>
							<td class="text-right"><strong><?php echo number_format($albaran_iva,2,',','.'); ?>€</strong></td>
							<td>&nbsp;</td>
						</tr>
						<tr class="text-center bg-light">
							<td colspan="5" class="text-right"><strong>TOTAL ALBARÁN</strong></td>
							<td class="text-right"><strong><?php echo number_format($albaran_total,2,',','.'); ?>€</strong></td>
							<td>&nbsp;</td>
						</tr>
						<?php
							} else {
								$_SESSION['albaran_productos'] = 0;
								$albaran_base = 0;
								$albaran_iva = 0;
								$albaran_total = 0;
						?>
						<tr class="text-center" >
							<td colspan="6">No se han seleccionado productos</td>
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
</div>
<?php include_once 'delivery-modals-view.php'; ?>
<?php include_once project_path(DIR_INCLUDES . 'albaran.php'); ?>
