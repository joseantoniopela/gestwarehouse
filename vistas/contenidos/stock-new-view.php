<?php
if(empty($_SESSION['datos_stock'])) {
	$fecha_stock = date('Y-m-d');
	$observaciones_stock = "";
} else {
	$fecha_stock = $_SESSION['datos_stock']['fecha_stock'];
	$observaciones_stock = $_SESSION['datos_stock']['observaciones_stock'];
}
?>
<div class="full-box page-header">
	<h3 class="text-left"> <i class="fas fa-cubes-stacked fa-fw"></i> &nbsp; NUEVA ENTRADA DE STOCK </h3>
</div>
<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li> <a class="active" href="<?php echo SERVERURL; ?>stock-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO STOCK</a> </li>
		<li> <a href="<?php echo SERVERURL; ?>stock-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE STOCKS</a> </li>
	</ul>
</div>
<div class="container-fluid">
	<div class="container-fluid form-neon">
		<form class="FormularioAjax" action="<?php echo SERVERURL; ?>ajax/stockAjax.php" method="POST" data-form="save" autocomplete="off">
			<?php include_once 'buttons-operations-save.php'; ?>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-sm-4 col-md-4 col-lg-3">
						<div class="form-group">
							<label for="stock_fecha">Fecha</label>
							<input type="date" class="form-control" name="stock_fecha_reg" id="stock_fecha" value="<?php echo $fecha_stock ?>" required="">
						</div>
					</div>
<!--
					<div class="col-12 col-sm-8 col-md-8 col-lg-9">
						<div class="form-group">
							<label for="stock_observaciones">Observaciones</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="stock_observaciones_reg" id="stock_observaciones" maxlength="100" value="<?php echo $observaciones_stock; ?>">
						</div>
					</div>
-->
					<input type="hidden" name="stock_observaciones_reg" id="stock_observaciones" value="<?php echo $observaciones_stock; ?>">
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
				<button type="button" class="btn btn-danger" title="Quitar proveedor" onclick="eliminar_proveedor()"><i class="fas fa-user-times"></i></button>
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
							<td><button type="submit" class="btn btn-warning" title="Quitar producto" onclick="eliminar_producto('<?php echo $regProducto['id_stock_producto']; ?>')"> <i class="fas fa-trash-alt fa-xl"></i> </button></td>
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
							<td class="text-right"><strong><?php echo $_SESSION['stock_productos']; ?></strong></td>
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
</div>
<?php include_once 'stock-modals-view.php'; ?>
<?php include_once project_path(DIR_INCLUDES . 'stock.php'); ?>
