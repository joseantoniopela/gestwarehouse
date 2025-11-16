<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-layer-group fa-fw"></i> &nbsp; NUEVO EJERCICIO
	</h3>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a class="active" href="<?php echo SERVERURL; ?>year-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO EJERCICIO</a>
		</li>
		<li>
			<a href="<?php echo SERVERURL; ?>year-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE EJERCICIOS</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/ejercicioAjax.php" method="POST" data-form="save" autocomplete="off">
		<?php include_once 'buttons-operations-save.php'; ?>
		<div class="container-fluid">
			<div class="row">
				<div class="col-12 col-md-6">
					<div class="form-group">
						<label for="ejercicio_ejercicio" class="bmd-label-floating">Ejercicio</label>
						<input type="text" pattern="[0-9]{4}" class="form-control" name="ejercicio_ejercicio_reg" id="ejercicio_ejercicio" maxlength="4" required="">
					</div>
				</div>
				<div class="col-12 col-md-6">
					<div class="form-group">
						<label for="ejercicio_activo" class="bmd-label-floating">Activo</label>
						<select class="form-control" name="ejercicio_activo_reg" id="ejercicio_activo" required="">
							<option value="1">Sí</option>
							<option value="0">No</option>
						</select>
					</div>
				</div>
			</div>
		</div>
	</form>
</div>