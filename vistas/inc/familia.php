<script>

	/****************** ver productos familia ******************/
	function ver_productos_familia() {
		let datos = new FormData();
		datos.append("producto_familia_id", $('#familia_id_up').val());

		fetch("<?php echo SERVERURL; ?>ajax/familiaAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.text())
		.then(respuesta => {
			//let tabla_productos = $('#lista_productos');
			//tabla_productos.innerHTML = respuesta;
			$('#lista_productos').html(respuesta);
		});
	}

</script>
