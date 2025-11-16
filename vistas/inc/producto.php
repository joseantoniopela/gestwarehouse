<script>

	/****************** stock detalle producto ******************/
	function stock_detalle_producto(id_producto) {
		if(id_producto != "") {
			let datos = new FormData();
			datos.append("producto_id_stock", id_producto);

			fetch("<?php echo SERVERURL; ?>ajax/productoAjax.php", {
				method: 'POST',
				body: datos
			})
			.then(respuesta => respuesta.text())
			.then(respuesta => {
				let tabla_detalle_stock = document.querySelector('#tabla_detalle_stock');
				tabla_detalle_stock.innerHTML = respuesta;
				$('#ModalStockDetalle').modal('show');
			});
		} else {
			$('#ModalStockDetalle').modal('hide');
			Swal.fire({
				title: 'Ocurrió un error',
				text: '',
				type: 'error',
				confirmButtonText: 'Aceptar'
			});
		}
	}


</script>