<div class="full-box page-header">
	<h3 class="text-left"> <i class="fas fa-building-columns fa-fw"></i> &nbsp; NUEVA FORMA DE PAGO </h3>
</div>
<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li> <a class="active" href="<?php echo SERVERURL; ?>bank-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVA FORMA DE PAGO</a> </li>
		<li> <a href="<?php echo SERVERURL; ?>bank-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE FORMAS DE PAGO</a> </li>
	</ul>
</div>
<div class="container-fluid">
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/bancoAjax.php" method="POST" data-form="save" autocomplete="off">
		<?php include_once 'buttons-operations-save.php'; ?>
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="form-group">
						<label for="banco_banco" class="bmd-label-floating">Forma de pago</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="banco_banco_reg" id="banco_banco" maxlength="100" required="">
					</div>
				</div>
				<div class="col-12">
					<div class="form-group">
						<label for="banco_iban" class="bmd-label-floating">IBAN</label>
						<input type="text" class="form-control" name="banco_iban_reg" id="banco_iban" maxlength="24" >
					</div>
				</div>
			</div>
		</div>
	</form>
</div>
