<!-- MODAL OBSERVACIONES -->
<div class="modal fade" id="ModalObservaciones" tabindex="-1" role="dialog" aria-labelledby="ModalObservaciones" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="ModalObservaciones">Observaciones</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
			</div>
			<div class="modal-body">
				<input type="hidden" name="id_agregar_observaciones" id="id_agregar_observaciones">
				<div class="container-fluid">
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<textarea class="form-control" name="text_observaciones" id="text_observaciones" rows="4" style="resize:none;"><?php echo $observaciones_albaran; ?></textarea>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-raised btn-primary" id="btn_observaciones" onclick="agregar_observaciones()">Aceptar</button>
				&nbsp; &nbsp;
				<button type="button" class="btn btn-raised btn-secondary" data-dismiss="modal">Cancelar</button>
			</div>
		</div>
	</div>
</div>

<!-- MODAL CLIENTE -->
<div class="modal fade" id="ModalCliente" tabindex="-1" role="dialog" aria-labelledby="ModalCliente" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="ModalCliente">Agregar cliente</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
			</div>
			<div class="modal-body">
				<div class="container-fluid">
					<div class="form-group">
						<label for="input_cliente" class="bmd-label-floating">NIF, Contacto, Nombre</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="input_cliente" id="input_cliente" maxlength="100">
					</div>
				</div>
				<br>
				<div class="container-fluid" id="tabla_clientes"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-raised btn-primary" id="btn_search_client" onclick="buscar_cliente()"><i class="fas fa-search fa-fw"></i> &nbsp; Buscar</button>
				&nbsp; &nbsp;
				<button type="button" class="btn btn-raised btn-secondary" data-dismiss="modal">Cerrar</button>
			</div>
		</div>
	</div>
</div>

<!-- MODAL PRODUCTO -->
<div class="modal fade" id="ModalProducto" tabindex="-1" role="dialog" aria-labelledby="ModalProducto" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="ModalProducto">Agregar producto</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
			</div>
			<div class="modal-body">
				<div class="container-fluid">
					<div class="form-group">
						<label for="input_producto" class="bmd-label-floating">Código, Nombre</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,30}" class="form-control numerico" name="input_producto" id="input_producto" maxlength="30">
					</div>
				</div>
				<br>
				<div class="container-fluid" id="tabla_productos"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-raised btn-primary" id="btn_search_product" onclick="buscar_producto()"><i class="fas fa-search fa-fw"></i> &nbsp; Buscar</button>
				&nbsp; &nbsp;
				<button type="button" class="btn btn-raised btn-secondary" data-dismiss="modal">Cerrar</button>
			</div>
		</div>
	</div>
</div>

<!-- MODAL AGREGAR PRODUCTO -->
<div class="modal fade" id="ModalAgregarProducto" tabindex="-1" role="dialog" aria-labelledby="ModalAgregarProducto" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="ModalAgregarProducto">Seleccione la cantidad de productos</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
			</div>
			<div class="modal-body">
				<input type="hidden" name="id_agregar_producto" id="id_agregar_producto">
				<div class="container-fluid">
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<label for="detalle_cantidad" class="bmd-label-floating">Cantidad</label>
								<input type="num" pattern="[+-]?([0-9]+[,])?[0-9]+" class="form-control numerico" name="detalle_cantidad" id="detalle_cantidad" maxlength="10" required="" >
							</div>
						</div>
						<div class="col-12">
							<div class="form-group">
								<label for="detalle_precio">Precio (€)</label>
								<input type="num" pattern="[+-]?([0-9]+[,])?[0-9]+" class="form-control numerico" name="detalle_precio" id="detalle_precio" maxlength="10" required="" >
							</div>
						</div>
						<div class="col-12">
							<div class="form-group">
								<label for="detalle_iva">IVA</label>
								<input type="num" pattern="(\d{1,2})+(,\d{1,2})?" class="form-control numerico" name="detalle_iva" id="detalle_iva" maxlength="6" required="" >
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-raised btn-primary" id="btn_add_product" onclick="agregar_producto()">Agregar</button>
				&nbsp; &nbsp;
				<button type="button" class="btn btn-raised btn-secondary" onclick="modal_buscar_producto()">Cancelar</button>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$("#ModalCliente").on("shown.bs.modal", function () {
		$("#ModalCliente #input_cliente").focus();
	});

	$("#ModalProducto").on("shown.bs.modal", function () {
		$("#ModalProducto #input_producto").focus();
	});

	$("#ModalAgregarProducto").on("shown.bs.modal", function () {
		$("#ModalAgregarProducto #detalle_cantidad").focus();
	});

	$("#ModalCliente #input_cliente").on("keyup", function(e) {
		if(e.keyCode === 13) {
			$("#ModalCliente #btn_search_client").click();
		}
	});

	$("#ModalProducto #input_producto").on("keyup", function(e) {
		if(e.keyCode === 13) {
			$("#ModalProducto #btn_search_product").click();
		}
	});

	$("#ModalAgregarProducto #detalle_cantidad").on("keyup", function(e) {
		if(e.keyCode === 13) {
			$("#ModalAgregarProducto #btn_add_product").click();
		}
	});

	$("#ModalAgregarProducto #detalle_precio").on("keyup", function(e) {
		if(e.keyCode === 13) {
			$("#ModalAgregarProducto #btn_add_product").click();
		}
	});

	$("#ModalAgregarProducto #detalle_iva").on("keyup", function(e) {
		if(e.keyCode === 13) {
			$("#ModalAgregarProducto #btn_add_product").click();
		}
	});

	$("#ModalObservaciones #text_observaciones").on("keydown", function (e) {
		var keynum, lines = $(this).val().split('\n').length;
		// IE
		if(window.event) {
			keynum = e.keyCode;
		// Netscape/Firefox/Opera
		} else if(e.which) {
			keynum = e.which;
		}

		if(keynum == 13 && lines == $(this).attr("rows")) {
			return false;
		}
	});

</script> 
