<script>

	/****************** cambiar ejercicio activo ******************/
	function cambiar_ejercicio_activo(ejercicio, ejercicio_encryption) {
		let datos = new FormData();
		datos.append("ejercicio_id_up", ejercicio_encryption);
		datos.append("ejercicio_ejercicio_up", ejercicio);
		datos.append("ejercicio_activo_up", ($('#check_'+ejercicio).attr('checked')) ? '0' : '1');

		fetch("<?php echo SERVERURL; ?>ajax/ejercicioAjax.php", {
			method: 'POST',
			body: datos
		})
		.then(respuesta => respuesta.json())
		.then(respuesta => {
			return alertas_ajax(respuesta);
		});
	}

</script>
