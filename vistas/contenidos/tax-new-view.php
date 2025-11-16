<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-ticket-alt fa-fw"></i> &nbsp; NUEVO IMPUESTO
	</h3>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a class="active" href="<?php echo SERVERURL; ?>tax-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO IMPUESTO</a>
		</li>
		<li>
			<a href="<?php echo SERVERURL; ?>tax-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE IMPUESTOS</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/impuestoAjax.php" method="POST" data-form="save" autocomplete="off">
		<fieldset>
			<legend><i class="fas fa-ticket-alt"></i> &nbsp; Información del impuesto</legend>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="impuesto_impuesto" class="bmd-label-floating">Tipo</label>
							<input type="text" pattern="(([0-9,]{1,2})+(,[0-9]{2})?)" class="form-control" name="impuesto_impuesto_reg" id="impuesto_impuesto" maxlength="5" value="0,00" required="">
						</div>
					</div>
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="impuesto_descripcion" class="bmd-label-floating">Descripción</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="impuesto_descripcion_reg" id="impuesto_descripcion" maxlength="100">
						</div>
					</div>
				</div>
			</div>
		</fieldset>
		<br><br><br>
		<p class="text-center" style="margin-top: 40px;">
			<button type="reset" class="btn btn-raised btn-secondary btn-sm"><i class="fas fa-paint-roller"></i> &nbsp; LIMPIAR</button>
			&nbsp; &nbsp;
			<button type="submit" class="btn btn-raised btn-info btn-sm"><i class="fas fa-save"></i> &nbsp; GUARDAR</button>
		</p>
	</form>
</div>