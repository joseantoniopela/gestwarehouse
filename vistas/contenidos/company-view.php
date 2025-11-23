<div class="full-box page-header">
    <h3 class="text-left">
        <i class="fas fa-building fa-fw"></i> &nbsp; INFORMACÓN DE LA EMPRESA
    </h3>
</div>
<?php
	require_once project_path(DIR_CONTROLLERS . 'empresaControlador.php');
	$ins_empresa = new empresaControlador();

	$datos_empresa = $ins_empresa->datos_empresa_controlador();

	if($datos_empresa->rowCount() == 0) {
?>
<div class="container-fluid">
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/empresaAjax.php" method="POST" data-form="save" autocomplete="off">
		<?php include_once 'buttons-operations-save.php'; ?>
		<fieldset>
            <legend><i class="fas fa-building"></i> &nbsp; Información de la empresa</legend>
            <div class="container-fluid">
                <div class="row">
					<div class="col-12 col-lg-2">
						<div class="form-group">
							<label for="empresa_cif" class="bmd-label-floating">CIF</label>
							<input type="text" pattern="([a-z]|[A-Z]|[0-9])([-]{0,1})([0-9]{7})([0-9]{7}|[-]{0,1})([a-z]|[A-Z]|[0-9])" class="form-control" name="empresa_cif_reg" id="empresa_cif" maxlength="10" required="">
						</div>
					</div>

					<div class="col-12 col-lg-5">
                        <div class="form-group">
                            <label for="empresa_nombre" class="bmd-label-floating">Nombre de la empresa</label>
                            <input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="empresa_nombre_reg" id="empresa_nombre" maxlength="100" required="">
                        </div>
                    </div>

					<div class="col-12 col-lg-5">
                        <div class="form-group">
                            <label for="empresa_razon_social" class="bmd-label-floating">Razón social de la empresa</label>
                            <input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="empresa_razon_social_reg" id="empresa_razon_social" maxlength="100" required="">
                        </div>
                    </div>

					<div class="col-12 col-lg-6">
                        <div class="form-group">
                            <label for="empresa_direccion1" class="bmd-label-floating">Dirección de la empresa</label>
                            <input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="empresa_direccion1_reg" id="empresa_direccion1" maxlength="100">
                        </div>
                    </div>

					<div class="col-12 col-lg-6">
                        <div class="form-group">
                            <label for="empresa_direccion2" class="bmd-label-floating">Dirección adicional de la empresa</label>
                            <input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="empresa_direccion2_reg" id="empresa_direccion2" maxlength="100">
                        </div>
                    </div>

 					<div class="col-12 col-lg-6">
						<div class="form-group">
							<label for="empresa_poblacion" class="bmd-label-floating">Población</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="empresa_poblacion_reg" id="empresa_poblacion" maxlength="100">
						</div>
					</div>
					
					<div class="col-12 col-lg-4">
						<div class="form-group">
							<label for="empresa_provincia" class="bmd-label-floating">Provincia</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}" class="form-control" name="empresa_provincia_reg" id="empresa_provincia" maxlength="50">
						</div>
					</div>
					
					<div class="col-12 col-lg-2">
						<div class="form-group">
							<label for="empresa_cod_postal" class="bmd-label-floating">C.P.</label>
							<input type="text" pattern="[0-9]{5}" class="form-control" name="empresa_cod_postal_reg" id="empresa_cod_postal" maxlength="5">
						</div>
					</div>

					<div class="col-12 col-lg-4">
						<div class="form-group">
							<label for="empresa_telefono" class="bmd-label-floating">Teléfono 1</label>
							<input type="text" pattern="[0-9()+]{9,12}" class="form-control" name="empresa_telefono1_reg" id="empresa_telefono1" maxlength="12">
						</div>
					</div>
					
					<div class="col-12 col-lg-4">
						<div class="form-group">
							<label for="empresa_movil" class="bmd-label-floating">Teléfono 2</label>
							<input type="text" pattern="[0-9()+]{9,12}" class="form-control" name="empresa_telefono2_reg" id="empresa_telefono2" maxlength="12">
						</div>
					</div>
					
					<div class="col-12 col-lg-4">
						<div class="form-group">
							<label for="empresa_fax" class="bmd-label-floating">Fax</label>
							<input type="text" pattern="[0-9()+]{9,12}" class="form-control" name="empresa_fax_reg" id="empresa_fax" maxlength="12">
						</div>
					</div>
					<div class="col-12 col-lg-6">
						<div class="form-group">
							<label for="empresa_email" class="bmd-label-floating">E-mail</label>
							<input type="text" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" class="form-control" name="empresa_email_reg" id="empresa_email" maxlength="100">
						</div>
					</div>
					<div class="col-12 col-lg-6">
						<div class="form-group">
							<label for="empresa_web" class="bmd-label-floating">Web</label>
							<input type="text" class="form-control" name="empresa_web_reg" id="empresa_web" maxlength="100">
						</div>
					</div>
                </div>
            </div>
        </fieldset>
    </form>
</div>
<?php
	} elseif($datos_empresa->rowCount() == 1 && ($_SESSION['privilegio_gw'] == 1 || $_SESSION['privilegio_gw'] == 2)) {
		$campos = $datos_empresa->fetch();
?>
<div class="container-fluid">
    <form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/empresaAjax.php" method="POST" data-form="update" autocomplete="off">
		<?php include_once 'buttons-operations-update.php'; ?>
		<input type="hidden" name="empresa_id_up" value="<?php echo $campos['id']; ?>">
		<fieldset>
            <legend><i class="fas fa-building"></i> &nbsp;Actualizar Información de la empresa</legend>
            <div class="container-fluid">
                <div class="row">
					<div class="col-12 col-lg-2">
						<div class="form-group">
							<label for="empresa_cif" class="bmd-label-floating">CIF</label>
							<input type="text" pattern="([a-z]|[A-Z]|[0-9])([-]{0,1})([0-9]{7})([0-9]{7}|[-]{0,1})([a-z]|[A-Z]|[0-9])" class="form-control" name="empresa_cif_up" id="empresa_cif" maxlength="10" required="" value="<?php echo $campos['cif']; ?>">
						</div>
					</div>

					<div class="col-12 col-lg-5">
                        <div class="form-group">
                            <label for="empresa_nombre" class="bmd-label-floating">Nombre de la empresa</label>
                            <input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="empresa_nombre_up" id="empresa_nombre" maxlength="100" required="" value="<?php echo $campos['nombre']; ?>">
                        </div>
                    </div>

					<div class="col-12 col-lg-5">
                        <div class="form-group">
                            <label for="empresa_razon_social" class="bmd-label-floating">Razón social de la empresa</label>
                            <input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="empresa_razon_social_up" id="empresa_razon_social" maxlength="100" required="" value="<?php echo $campos['razon_social']; ?>">
                        </div>
                    </div>

					<div class="col-12 col-lg-6">
                        <div class="form-group">
                            <label for="empresa_direccion1" class="bmd-label-floating">Dirección de la empresa</label>
                            <input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="empresa_direccion1_up" id="empresa_direccion1" maxlength="100" value="<?php echo $campos['direccion1']; ?>">
                        </div>
                    </div>

					<div class="col-12 col-lg-6">
                        <div class="form-group">
                            <label for="empresa_direccion2" class="bmd-label-floating">Dirección adicional de la empresa</label>
                            <input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="empresa_direccion2_up" id="empresa_direccion2" maxlength="100" value="<?php echo $campos['direccion2']; ?>">
                        </div>
                    </div>

 					<div class="col-12 col-lg-6">
						<div class="form-group">
							<label for="empresa_poblacion" class="bmd-label-floating">Población</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" class="form-control" name="empresa_poblacion_up" id="empresa_poblacion" maxlength="100" value="<?php echo $campos['poblacion']; ?>">
						</div>
					</div>
					
					<div class="col-12 col-lg-4">
						<div class="form-group">
							<label for="empresa_provincia" class="bmd-label-floating">Provincia</label>
							<input type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,50}" class="form-control" name="empresa_provincia_up" id="empresa_provincia" maxlength="50" value="<?php echo $campos['provincia']; ?>">
						</div>
					</div>
					
					<div class="col-12 col-lg-2">
						<div class="form-group">
							<label for="empresa_cod_postal" class="bmd-label-floating">C.P.</label>
							<input type="text" pattern="[0-9]{5}" class="form-control" name="empresa_cod_postal_up" id="empresa_cod_postal" maxlength="5" value="<?php echo $campos['cod_postal']; ?>">
						</div>
					</div>

					<div class="col-12 col-lg-4">
						<div class="form-group">
							<label for="empresa_telefono" class="bmd-label-floating">Teléfono 1</label>
							<input type="text" pattern="[0-9()+]{9,12}" class="form-control" name="empresa_telefono1_up" id="empresa_telefono1" maxlength="12" value="<?php echo $campos['telefono1']; ?>">
						</div>
					</div>
					
					<div class="col-12 col-lg-4">
						<div class="form-group">
							<label for="empresa_movil" class="bmd-label-floating">Teléfono 2</label>
							<input type="text" pattern="[0-9()+]{9,12}" class="form-control" name="empresa_telefono2_up" id="empresa_telefono2" maxlength="12" value="<?php echo $campos['telefono2']; ?>">
						</div>
					</div>
					
					<div class="col-12 col-lg-4">
						<div class="form-group">
							<label for="empresa_fax" class="bmd-label-floating">Fax</label>
							<input type="text" pattern="[0-9()+]{9,12}" class="form-control" name="empresa_fax_up" id="empresa_fax" maxlength="12" value="<?php echo $campos['fax']; ?>">
						</div>
					</div>
					<div class="col-12 col-lg-6">
						<div class="form-group">
							<label for="empresa_email" class="bmd-label-floating">E-mail</label>
							<input type="text" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" class="form-control" name="empresa_email_up" id="empresa_email" maxlength="100" value="<?php echo $campos['email']; ?>">
						</div>
					</div>
					<div class="col-12 col-lg-6">
						<div class="form-group">
							<label for="empresa_web" class="bmd-label-floating">Web</label>
							<input type="text" class="form-control" name="empresa_web_up" id="empresa_web" maxlength="100" value="<?php echo $campos['web']; ?>">
						</div>
					</div>
                </div>
            </div>
        </fieldset>
    </form>
</div>
<?php
	} else {
?>
<div class="alert alert-danger text-center" role="alert">
    <p><i class="fas fa-exclamation-triangle fa-5x"></i></p>
    <h4 class="alert-heading">¡Ocurrió un error inesperado!</h4>
    <p class="mb-0">Lo sentimos, no podemos mostrar la información solicitada debido a un error.</p>
</div>
<?php
	}
?>
