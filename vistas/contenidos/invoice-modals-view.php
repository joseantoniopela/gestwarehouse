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
								<textarea class="form-control" name="text_observaciones" id="text_observaciones" rows="4" style="resize:none;"><?php echo $observaciones_factura; ?></textarea>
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
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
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

<!-- MODAL AGREGAR ALBARANES -->
<div class="modal fade" id="ModalAgregarAlbaranes" tabindex="-1" role="dialog" aria-labelledby="ModalAgregarAlbaranes" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<form class="modal-content FormularioAjax" action="<?php echo SERVERURL; ?>ajax/facturaAjax.php" method="POST" data-form="default" autocomplete="off">
			<div class="modal-header">
				<h5 class="modal-title" id="ModalAgregarAlbaranes">Seleccione el/los albarán/es a agregar</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="container-fluid" id="tabla_albaranes"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-raised btn-primary" onclick="agregar_albaranes()">Agregar</button>
				&nbsp; &nbsp;
				<button type="button" class="btn btn-raised btn-secondary" data-dismiss="modal">Cerrar</button>
			</div>
		</form>
	</div>
</div>

<script type="text/javascript">
	$("#ModalCliente").on("shown.bs.modal", function () {
		$("#ModalCliente #input_cliente").focus();
	});

	$("#ModalCliente #input_cliente").on("keyup", function(e) {
		if(e.keyCode === 13) {
			$("#ModalCliente #btn_search_client").click();
		}
	});

	$("#ModalAgregarAlbaranes").on("shown.bs.modal", function () {
		chequear_sel_todos_albaranes();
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
