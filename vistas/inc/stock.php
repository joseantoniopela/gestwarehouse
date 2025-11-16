<script>

	/****************** buscar proveedor ******************/
	function buscar_proveedor() {
		let input_proveedor = document.querySelector('#input_proveedor').value;
		input_proveedor = input_proveedor.trim();

		if(input_proveedor != "") {
			let datos = new FormData();
			datos.append("buscar_proveedor", input_proveedor);

			fetch("<?php echo SERVERURL; ?>ajax/stockAjax.php", {
				method: 'POST',
				body: datos
			})
			.then(respuesta => respuesta.text())
			.then(respuesta => {
				let tabla_proveedores = document.querySelector('#tabla_proveedores');
				tabla_proveedores.innerHTML = respuesta;
			});
		} else {
			Swal.fire({
				title: 'Ocurrió un error',
				text: 'Debe introducir el CIF, Contacto o Nombre',
				type: 'error',
				confirmButtonText: 'Aceptar'
			});
		}
	}

	/****************** agregar proveedor ******************/
	function agregar_proveedor(id) {
		$('#ModalProveedor').modal('hide');
		
		let datos = new FormData();
		datos.append("id_agregar_proveedor", id);
		datos.append("fecha_stock", $("#stock_fecha").val());
		datos.append("observaciones_stock", $("#stock_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/stockAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

	/****************** eliminar proveedor ******************/
	function eliminar_proveedor() {
		let datos = new FormData();
		datos.append("id_eliminar_proveedor", "X");
		datos.append("fecha_stock", $("#stock_fecha").val());
		datos.append("observaciones_stock", $("#stock_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/stockAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

	/****************** eliminar proveedor update ******************/
	function eliminar_proveedor_update() {
		let datos = new FormData();
		datos.append("id_eliminar_proveedor_up", "X");
		datos.append("id_stock_eliminar_proveedor_up", $("#stock_id_up").val());
		datos.append("fecha_stock", $("#stock_fecha").val());
		datos.append("observaciones_stock", $("#stock_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/stockAjax.php", {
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

			fetch("<?php echo SERVERURL; ?>ajax/stockAjax.php", {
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
	function modal_agregar_producto(id) {
		$('#ModalProducto').modal('hide');
		$('#ModalAgregarProducto').modal('show');
		$('#ModalAgregarProducto #id_agregar_producto').val(id);
	}

	function modal_buscar_producto(id) {
		$('#ModalAgregarProducto').modal('hide');
		$('#ModalProducto').modal('show');
	}

	/****************** agregar stock ******************/
	function agregar_stock() {
		$('#ModalAgregarProducto').modal('hide');

		let datos = new FormData();
		datos.append("id_agregar_producto", $('#ModalAgregarProducto #id_agregar_producto').val());
		datos.append("detalle_cantidad", $('#ModalAgregarProducto #detalle_cantidad').val());

		datos.append("fecha_stock", $("#stock_fecha").val());
		datos.append("observaciones_stock", $("#stock_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/stockAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

	/****************** eliminar producto ******************/
	function eliminar_producto(id_stock_producto) {
		let datos = new FormData();
		datos.append("id_eliminar_producto", id_stock_producto);

		datos.append("fecha_stock", $("#stock_fecha").val());
		datos.append("observaciones_stock", $("#stock_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/stockAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

	/****************** eliminar producto update ******************/
	function eliminar_producto_update(id_stock_producto) {
		let datos = new FormData();
		datos.append("id_eliminar_producto_up", id_stock_producto);

		datos.append("fecha_stock", $("#stock_fecha").val());
		datos.append("observaciones_stock", $("#stock_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/stockAjax.php", {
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
		datos.append("fecha_stock", $("#stock_fecha").val());
		datos.append("observaciones_stock", $("#text_observaciones").val());

		fetch("<?php echo SERVERURL; ?>ajax/stockAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}
</script>