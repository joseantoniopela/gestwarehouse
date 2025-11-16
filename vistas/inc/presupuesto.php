<script>

	/****************** buscar cliente ******************/
	function buscar_cliente() {
		let input_cliente = document.querySelector('#input_cliente').value;
		input_cliente = input_cliente.trim();

		if(input_cliente != "") {
			let datos = new FormData();
			datos.append("buscar_cliente", input_cliente);

			fetch("<?php echo SERVERURL; ?>ajax/presupuestoAjax.php", {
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
		datos.append("num_presupuesto", $("#presupuesto_num_presupuesto").val());
		datos.append("fecha_presupuesto", $("#presupuesto_fecha").val());
		datos.append("observaciones_presupuesto", $("#presupuesto_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/presupuestoAjax.php", {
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
		datos.append("num_presupuesto", $("#presupuesto_num_presupuesto").val());
		datos.append("fecha_presupuesto", $("#presupuesto_fecha").val());
		datos.append("observaciones_presupuesto", $("#presupuesto_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/presupuestoAjax.php", {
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
		datos.append("id_presupuesto_eliminar_cliente_up", $("#presupuesto_id_up").val());
		datos.append("num_presupuesto", $("#presupuesto_num_presupuesto").val());
		datos.append("fecha_presupuesto", $("#presupuesto_fecha").val());
		datos.append("observaciones_presupuesto", $("#presupuesto_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/presupuestoAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

	/****************** buscar producto ******************/
	function buscar_producto() {
		let input_producto = document.querySelector('#input_producto').value;
		input_producto = input_producto.trim();

		if(input_producto != "") {
			let datos = new FormData();
			datos.append("buscar_producto", input_producto);

			fetch("<?php echo SERVERURL; ?>ajax/presupuestoAjax.php", {
				method: 'POST',
				body: datos
			})
			.then(respuesta => respuesta.text())
			.then(respuesta => {
				let tabla_productos = document.querySelector('#tabla_productos');
				tabla_productos.innerHTML = respuesta;
			});
		} else {
			Swal.fire({
				title: 'Ocurrió un error',
				text: 'Debe introducir el Código o Nombre del producto',
				type: 'error',
				confirmButtonText: 'Aceptar'
			});
		}
	}

	/****************** modales de producto ******************/
	function modal_agregar_producto(id, precio, iva) {
		$('#ModalProducto').modal('hide');
		$('#ModalAgregarProducto').modal('show');
		$('#ModalAgregarProducto #id_agregar_producto').val(id);
		$('#ModalAgregarProducto #detalle_precio').val(precio);
		$('#ModalAgregarProducto #detalle_iva').val(iva);
		$('#ModalAgregarProducto #detalle_cantidad').focus();
	}

	function modal_buscar_producto(id) {
		$('#ModalAgregarProducto').modal('hide');
		$('#ModalProducto').modal('show');
	}

	/****************** agregar producto ******************/
	function agregar_producto() {
		$('#ModalAgregarProducto').modal('hide');

		let datos = new FormData();
		datos.append("id_agregar_producto", $('#ModalAgregarProducto #id_agregar_producto').val());
		datos.append("detalle_cantidad", $('#ModalAgregarProducto #detalle_cantidad').val());
		datos.append("detalle_precio", $('#ModalAgregarProducto #detalle_precio').val());
		datos.append("detalle_iva", $('#ModalAgregarProducto #detalle_iva').val());

		datos.append("num_presupuesto", $("#presupuesto_num_presupuesto").val());
		datos.append("fecha_presupuesto", $("#presupuesto_fecha").val());
		datos.append("observaciones_presupuesto", $("#presupuesto_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/presupuestoAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

	/****************** eliminar producto ******************/
	function eliminar_producto(id_presupuesto_producto) {
		let datos = new FormData();
		datos.append("id_eliminar_producto", id_presupuesto_producto);

		datos.append("num_presupuesto", $("#presupuesto_num_presupuesto").val());
		datos.append("fecha_presupuesto", $("#presupuesto_fecha").val());
		datos.append("observaciones_presupuesto", $("#presupuesto_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/presupuestoAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

	/****************** eliminar producto update ******************/
	function eliminar_producto_update(id_presupuesto_producto) {
		let datos = new FormData();
		datos.append("id_factura_eliminar_producto_up", $("#presupuesto_factura_id_up").val());
		datos.append("id_eliminar_producto_up", id_presupuesto_producto);

		datos.append("num_presupuesto", $("#presupuesto_num_presupuesto").val());
		datos.append("fecha_presupuesto", $("#presupuesto_fecha").val());
		datos.append("observaciones_presupuesto", $("#presupuesto_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/presupuestoAjax.php", {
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
		datos.append("num_presupuesto", $("#presupuesto_num_presupuesto").val());
		datos.append("fecha_presupuesto", $("#presupuesto_fecha").val());
		datos.append("observaciones_presupuesto", $("#text_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/presupuestoAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

</script>
