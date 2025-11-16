				<table class="table table-dark table-sm">
					<thead>
						<tr class="text-center roboto-medium">
							<th width="10%">ALBARÁN</th>
							<th width="10%">FECHA</th>
							<th>CONCEPTOS</th>
							<th width="10%">UNIDADES</th>
							<th width="10%">PRECIO</th>
							<th width="10%">SUBTOTAL</th>
							<th width="15%">AGREGAR/ELIMINAR</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if(isset($_SESSION['factura_albaranes']) && count($_SESSION['factura_albaranes']) > 0) {
								$_SESSION['factura_base_imponible'] = 0;
								$_SESSION['factura_iva'] = 0;

								foreach ($_SESSION['factura_albaranes'] as $regAlbaran) {
									foreach($regAlbaran['datos_productos'] as $regProducto) {
										$importe = $regProducto['cantidad']*($regProducto['precio']*(1+($regProducto['iva']/100)));
										$_SESSION['factura_base_imponible'] += $regProducto['cantidad']*$regProducto['precio'];
										$_SESSION['factura_iva'] += $regProducto['cantidad']*($regProducto['precio']*($regProducto['iva']/100));
									}
						?>
						<tr class="text-center border-top">
							<th scope="row" class="puntero" data-toggle="tooltip" data-placement="bottom" title="Click para mostrar/ocultar detalle" onclick="mostrar_ocultar_tabla('<?php echo $regAlbaran['ID']; ?>')"><?php echo $regAlbaran['num_albaran']; ?></th>
							<th scope="row" class="puntero" data-toggle="tooltip" data-placement="bottom" title="Click para mostrar/ocultar detalle" onclick="mostrar_ocultar_tabla('<?php echo $regAlbaran['ID']; ?>')"><?php echo date('d/m/Y', strtotime($regAlbaran['fecha'])); ?></th>
							<td colspan="3" class="puntero" data-toggle="tooltip" data-placement="bottom" title="Click para mostrar/ocultar detalle" onclick="mostrar_ocultar_tabla('<?php echo $regAlbaran['ID']; ?>')">&nbsp;</td>
							<th scope="row" class="text-right puntero" data-toggle="tooltip" data-placement="bottom" title="Click para mostrar/ocultar detalle" onclick="mostrar_ocultar_tabla('<?php echo $regAlbaran['ID']; ?>')"><strong><?php echo number_format($regAlbaran['importe'],2,',','.'); ?>€</strong></th>
							<td><button type="button" class="btn btn-warning" title="Quitar albarán" onclick="eliminar_albaran_update('<?php echo $regAlbaran['id_factura_albaran']; ?>')"> <i class="fas fa-trash-alt fa-xl"></i> </button></td>
						</tr>
						<?php
									foreach($regAlbaran['datos_productos'] as $regProducto) {
						?>
						<tr class="text-center tabla_mostrar_<?php echo $regAlbaran['ID']; ?>" style="display:none">
							<td colspan="2">&nbsp;</td>
							<td class="text-left"><?php echo $regProducto['producto']; ?></td>
							<td class="text-right"><?php echo number_format($regProducto['cantidad'],2,',','.'); ?></td>
							<td class="text-right"><?php echo number_format($regProducto['precio'],2,',','.'); ?>€</td>
							<td class="text-right"><?php echo number_format($regProducto['cantidad']*$regProducto['precio'],2,',','.'); ?>€</td>
							<td>&nbsp;</td>
						</tr>
						<?php
									}
						?>
						<?php 
								} 
						?>
						<tr class="text-center border-top" >
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>
								<button type="button" class="btn btn-primary" onclick="modal_agregar_actualizar_albaranes()" title="Agregar albaranes"><i class="fas fa-square-plus fa-2xl"></i></button>
							</td>
						</tr>
						<tr class="text-center bg-light">
							<td colspan="3">&nbsp;</td>
							<td colspan="2" class="text-right"><strong>Base Imponible:</strong></td>
							<td class="text-right"><strong><?php echo number_format($_SESSION['factura_base_imponible'],2,',','.'); ?>€</strong></td>
							<td>&nbsp;</td>
						</tr>
						<tr class="text-center bg-light">
							<td colspan="3">&nbsp;</td>
							<td colspan="2" class="text-right"><strong>IVA:</strong></td>
							<td class="text-right"><strong><?php echo number_format($_SESSION['factura_iva'],2,',','.'); ?>€</strong></td>
							<td>&nbsp;</td>
						</tr>
						<tr class="text-center bg-light">
							<td colspan="3">&nbsp;</td>
							<td colspan="2" class="text-right"><strong>TOTAL:</strong></td>
							<td class="text-right"><strong><?php echo number_format($_SESSION['factura_base_imponible']+$_SESSION['factura_iva'],2,',','.'); ?>€</strong></td>
							<td>&nbsp;</td>
						</tr>
						<?php
							} else {
								$_SESSION['factura_base_imponible'] = 0;
								$_SESSION['factura_iva'] = 0;
						?>
						<tr class="text-center" >
							<td colspan="6">No se han seleccionado albaranes</td>
							<td>
								<button type="button" class="btn btn-primary" onclick="modal_agregar_actualizar_albaranes()" title="Agregar albaranes"><i class="fas fa-square-plus fa-2xl"></i></button>
							</td>
						</tr>
						<?php
							}
						?>
					</tbody>
				</table>
