<script>

	/****************** buscar cliente ******************/
	function buscar_cliente() {
		let input_cliente = document.querySelector('#input_cliente').value;
		input_cliente = input_cliente.trim();

		if(input_cliente != "") {
			let datos = new FormData();
			datos.append("buscar_cliente", input_cliente);

			fetch("<?php echo SERVERURL; ?>ajax/facturaAjax.php", {
				method: 'POST',
				body: datos
			})
			.then(respuesta => respuesta.text())
			.then(respuesta => {
				let tabla_clientes = document.querySelector('#tabla_clientes');
				tabla_clientes.innerHTML = respuesta;
			});
		} else {
			Swal.fire({
				title: 'Ocurrió un error',
				text: 'Debe introducir el CIF, Contacto, Código o Nombre',
				type: 'error',
				confirmButtonText: 'Aceptar'
			});
		}
	}

	/****************** agregar cliente ******************/
	function agregar_cliente(id) {
		$('#ModalCliente').modal('hide');
		
		let datos = new FormData();
		datos.append("id_agregar_cliente", id);
		datos.append("num_factura", $("#factura_num_factura").val());
		datos.append("fecha_factura", $("#factura_fecha").val());
		datos.append("estado_factura", $("#factura_estado").val());
		datos.append("banco_id_factura", $("#factura_banco_id").val());
		datos.append("observaciones_factura", $("#factura_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/facturaAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

	/****************** eliminar cliente ******************/
	function eliminar_cliente() {
		let datos = new FormData();
		datos.append("id_eliminar_cliente", "X");
		datos.append("num_factura", $("#factura_num_factura").val());
		datos.append("fecha_factura", $("#factura_fecha").val());
		datos.append("estado_factura", $("#factura_estado").val());
		datos.append("banco_id_factura", $("#factura_banco_id").val());
		datos.append("observaciones_factura", $("#factura_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/facturaAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

	/****************** eliminar cliente update ******************/
	function eliminar_cliente_update() {
		let datos = new FormData();
		datos.append("id_eliminar_cliente_up", "X");
		datos.append("num_factura", $("#factura_num_factura").val());
		datos.append("fecha_factura", $("#factura_fecha").val());
		datos.append("estado_factura", $("#factura_estado").val());
		datos.append("banco_id_factura", $("#factura_banco_id").val());
		datos.append("observaciones_factura", $("#factura_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/facturaAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}
	
	/****************** modal agregar albaranes ******************/
	function modal_agregar_albaranes() {
		let datos = new FormData();
		datos.append("buscar_albaranes", "X");

		fetch("<?php echo SERVERURL; ?>ajax/facturaAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.text())
		.then(respuesta => {
			let tabla_albaranes = document.querySelector('#tabla_albaranes');
			tabla_albaranes.innerHTML = respuesta;
			$('#ModalAgregarAlbaranes').modal('show');
		});
	}
	
	/****************** modal agregar actualizacion albaranes ******************/
	function modal_agregar_actualizar_albaranes() {
		if($("#factura_check_estado_up").val() == "1") {
			Swal.fire({
				title: 'Ocurrió un error',
				text: 'No se pueden añadir albaranes porque la factura está en estado PAGADA. Si lo desea, actualice primero el estado de la factura y vuelva a intentarlo',
				type: 'error',
				confirmButtonText: 'Aceptar'
			});
		} else {
			let datos = new FormData();
			datos.append("buscar_albaranes_up", "X");
			if($("#factura_id_up").length > 0) {
				datos.append("factura_id", $("#factura_id_up").val());
			}

			fetch("<?php echo SERVERURL; ?>ajax/facturaAjax.php", {
				method: 'POST',
				body: datos
			})
			.then(respuesta => respuesta.text())
			.then(respuesta => {
				let tabla_albaranes = document.querySelector('#tabla_albaranes');
				tabla_albaranes.innerHTML = respuesta;
				$('#ModalAgregarAlbaranes').modal('show');
			});
		}
	}

	/****************** agregar albaranes ******************/
	function agregar_albaranes() {
		// Se comprueba que se haya seleccionado algún albarán
		let lista_albaranes = "";
		$("#ModalAgregarAlbaranes #tabla_albaranes table tbody tr input:checkbox:checked").each(function() {
			lista_albaranes += (lista_albaranes != "") ? "#" : "";
			lista_albaranes += $(this).attr("id");
		});
		if(lista_albaranes != "") {
			Swal.fire ({
				title: '¿Quiere seleccionar estos albaranes?',
				text: 'Se va/n a agregar este/os albarán/es para realizar una factura',
				type: 'question',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Sí, agregar',
				cancelButtonText: 'No, cancelar'
			}).then((result) => {
				if(result.value) {
					let datos = new FormData();
					datos.append("id_lista_albaranes", lista_albaranes);
					if($("#factura_id_up").length > 0) {
						datos.append("factura_id", $("#factura_id_up").val());
					}
					datos.append("num_factura", $("#factura_num_factura").val());
					datos.append("fecha_factura", $("#factura_fecha").val());
					datos.append("estado_factura", $("#factura_estado").val());
					datos.append("banco_id_factura", $("#factura_banco_id").val());
					datos.append("observaciones_factura", $("#factura_observaciones").val());

					fetch("<?php echo SERVERURL; ?>ajax/facturaAjax.php", {
						method: 'POST',
						body: datos
					})
					.then(respuesta => respuesta.json())
					.then(respuesta => {
						return alertas_ajax(respuesta);
					});
				}
			})
		} else {
			Swal.fire({
				title: 'Ocurrió un error',
				text: 'Debe seleccionar algún albarán para añadir a la factura',
				type: 'error',
				confirmButtonText: 'Aceptar'
			});
		}
	}

	/****************** chequear sel_todos_albaranes ******************/
	function chequear_sel_todos_albaranes() {
		let total_albaranes = 0;
		$("#ModalAgregarAlbaranes #tabla_albaranes .check_todos").prop("checked", true);
		$("#ModalAgregarAlbaranes #tabla_albaranes .ck").each(function() {
			if($(this).prop("checked") == false) {
				$("#ModalAgregarAlbaranes #tabla_albaranes .check_todos").prop("checked", false);
			} else {
				total_albaranes += parseFloat($("#ModalAgregarAlbaranes #imp_"+$(this).attr("id")).val());
			}
		});
		$("#ModalAgregarAlbaranes #total_albaranes").html(total_albaranes.toLocaleString('es-ES', {style: 'currency', currency: 'EUR' }));
	}
	
	/****************** click_sel_todos  ******************/
	function click_sel_todos() {
		let total_albaranes = 0;
		if($("#ModalAgregarAlbaranes #tabla_albaranes .check_todos").prop("checked") == true) {
			$("#ModalAgregarAlbaranes #tabla_albaranes .ck").prop("checked", true);
			$("#ModalAgregarAlbaranes #tabla_albaranes .ck").each(function() {
				total_albaranes += parseFloat($("#ModalAgregarAlbaranes #imp_"+$(this).attr("id")).val());
			});
		} else {
			$("#ModalAgregarAlbaranes #tabla_albaranes .ck").prop("checked", false);
		}
		$("#ModalAgregarAlbaranes #total_albaranes").html(total_albaranes.toLocaleString('es-ES', {style: 'currency', currency: 'EUR' }));
	}

	/****************** mostrar_ocultar_tabla  ******************/
	function mostrar_ocultar_tabla(id) {
		if($(".tabla_mostrar_"+id).is(":visible")) {
			$(".tabla_mostrar_"+id).css("display", "none");
		} else {
			$(".tabla_mostrar_"+id).css("display", "");
		}
	}

	/****************** eliminar albaran update ******************/
	function eliminar_albaran_update(id_albaran_factura) {
		let datos = new FormData();
		if($("#factura_id_up").length > 0) {
			datos.append("id_eliminar_albaran_up", id_albaran_factura);
		} else {
			datos.append("id_eliminar_albaran", id_albaran_factura);
		}

		datos.append("num_factura", $("#factura_num_factura").val());
		datos.append("fecha_factura", $("#factura_fecha").val());
		datos.append("estado_factura", $("#factura_estado").val());
		datos.append("banco_id_factura", $("#factura_banco_id").val());
		datos.append("observaciones_factura", $("#factura_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/facturaAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

	/****************** agregar observaciones ******************/
	function agregar_observaciones() {
		$('#ModalObservaciones').modal('hide');

		let datos = new FormData();
		datos.append("id_agregar_observaciones", "X");
		datos.append("num_factura", $("#factura_num_factura").val());
		datos.append("fecha_factura", $("#factura_fecha").val());
		datos.append("estado_factura", $("#factura_estado").val());
		datos.append("banco_id_factura", $("#factura_banco_id").val());
		datos.append("observaciones_factura", $("#text_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/facturaAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}
</script>
