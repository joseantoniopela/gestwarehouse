<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-truck fa-fw"></i> &nbsp; NUEVO PROVEEDOR
	</h3>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a class="active" href="<?php echo SERVERURL; ?>supplier-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO PROVEEDOR</a>
		</li>
		<li>
			<a href="<?php echo SERVERURL; ?>supplier-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE PROVEEDORES</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/proveedorAjax.php" method="POST" data-form="save" autocomplete="off">
		<?php include_once 'buttons-operations-save.php'; ?>
		<div class="container-fluid">
			<div class="row">
				<div class="col-12 col-xl-2 col-lg-3">
					<div class="form-group">
						<label for="proveedor_nif" class="bmd-label-floating">NIF</label>
						<input type="text" pattern="([a-z]|[A-Z]|[0-9])([-]{0,1})([0-9]{7})([0-9]{7}|[-]{0,1})([a-z]|[A-Z]|[0-9])" class="form-control" name="proveedor_nif_reg" id="proveedor_nif" maxlength="10">
					</div>
				</div>
				<div class="col-12 col-xl-3 col-lg-9">
					<div class="form-group">
						<label for="proveedor_contacto" class="bmd-label-floating">Contacto</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="proveedor_contacto_reg" id="proveedor_contacto" maxlength="100">
					</div>
				</div>
				<div class="col-12 col-xl-7 col-lg-12">
					<div class="form-group">
						<label for="proveedor_proveedor" class="bmd-label-floating">Proveedor</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="proveedor_proveedor_reg" id="proveedor_proveedor" maxlength="100" required="">
					</div>
				</div>
				<div class="col-12 col-lg-12">
					<div class="form-group">
						<label for="proveedor_domicilio" class="bmd-label-floating">Domicilio</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="proveedor_domicilio_reg" id="proveedor_domicilio" maxlength="100">
					</div>
				</div>
				<div class="col-12 col-lg-6">
					<div class="form-group">
						<label for="proveedor_poblacion" class="bmd-label-floating">Población</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="proveedor_poblacion_reg" id="proveedor_poblacion" maxlength="100">
					</div>
				</div>
				<div class="col-12 col-lg-4">
					<div class="form-group">
						<label for="proveedor_provincia" class="bmd-label-floating">Provincia</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}" class="form-control" name="proveedor_provincia_reg" id="proveedor_provincia" maxlength="50">
					</div>
				</div>
				<div class="col-12 col-lg-2">
					<div class="form-group">
						<label for="proveedor_cod_postal" class="bmd-label-floating">C.P.</label>
						<input type="text" pattern="[0-9]{1,5}" class="form-control" name="proveedor_cod_postal_reg" id="proveedor_cod_postal" maxlength="5">
					</div>
				</div>
				<div class="col-12 col-lg-4">
					<div class="form-group">
						<label for="proveedor_telefono" class="bmd-label-floating">Teléfono</label>
						<input type="text" pattern="[0-9()+]{1,12}" class="form-control" name="proveedor_telefono_reg" id="proveedor_telefono" maxlength="12">
					</div>
				</div>
				<div class="col-12 col-lg-4">
					<div class="form-group">
						<label for="proveedor_movil" class="bmd-label-floating">Móvil</label>
						<input type="text" pattern="[0-9()+]{1,12}" class="form-control" name="proveedor_movil_reg" id="proveedor_movil" maxlength="12">
					</div>
				</div>
				<div class="col-12 col-lg-4">
					<div class="form-group">
						<label for="proveedor_fax" class="bmd-label-floating">Fax</label>
						<input type="text" pattern="[0-9()+]{1,12}" class="form-control" name="proveedor_fax_reg" id="proveedor_fax" maxlength="12">
					</div>
				</div>
				<div class="col-12 col-xl-6 col-lg-12">
					<div class="form-group">
						<label for="proveedor_email" class="bmd-label-floating">E-mail</label>
						<input type="text" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" class="form-control" name="proveedor_email_reg" id="proveedor_email" maxlength="100">
					</div>
				</div>
				<div class="col-12 col-xl-6 col-lg-12">
					<div class="form-group">
						<label for="proveedor_web" class="bmd-label-floating">Web</label>
						<input type="text" class="form-control" name="proveedor_web_reg" id="proveedor_web" maxlength="100">
					</div>
				</div>
				<div class="col-12">
					<div class="form-group">
						<label for="proveedor_cuenta" class="bmd-label-floating">Cuenta</label>
						<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="proveedor_cuenta_reg" id="proveedor_cuenta" maxlength="100">
					</div>
				</div>
				<div class="col-12">
					<div class="form-group">
						<label for="proveedor_observaciones" class="bmd-label-floating">Observaciones</label>
						<input type="text" class="form-control" name="proveedor_observaciones_reg" id="proveedor_observaciones" maxlength="100">
					</div>
				</div>
			</div>
		</div>
	</form>
</div>