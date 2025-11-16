<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-boxes fa-fw"></i> &nbsp; NUEVA FAMILIA
	</h3>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a class="active" href="<?php echo SERVERURL; ?>family-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVA FAMILIA</a>
		</li>
		<li>
			<a href="<?php echo SERVERURL; ?>family-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE FAMILIAS</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/familiaAjax.php" method="POST" data-form="save" autocomplete="off">
		<?php include_once 'buttons-operations-save.php'; ?>
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="form-group">
						<label for="familia_familia" class="bmd-label-floating">Familia</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="familia_familia_reg" id="familia_familia" maxlength="100" required="">
					</div>
				</div>
				<div class="col-12">
					<div class="form-group">
						<label for="familia_descripcion" class="bmd-label-floating">Descripción</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="familia_descripcion_reg" id="familia_descripcion" maxlength="100">
					</div>
				</div>
			</div>
		</div>
	</form>
</div>