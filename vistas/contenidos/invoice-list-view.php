<?php
require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
$ins_ejercicio = new ejercicioControlador();
$lista_ejercicios = $ins_ejercicio->datos_ejercicio_controlador('contar', 0)->fetchAll();

require_once project_path(DIR_CONTROLLERS . 'facturaControlador.php');
$ins_factura = new facturaControlador();

$modulo_activo = $ins_factura->modulo_activo($pagina[0]);
require_once project_path(DIR_CONFIG . 'paramsSearchList.php');

// Por defecto, se marca el ejercicio activo para las búsquedas
if($ejercicio_busqueda == "") {
	$ejercicio_busqueda = $ins_ejercicio->ejercicio_activo_controlador();
}

// Se limpian algunos campos que puedan existir en la sesión de facturas anteriores
unset($_SESSION['datos_factura']);
unset($_SESSION['datos_cliente']);
unset($_SESSION['factura_albaranes']);
unset($_SESSION['cliente_eliminado']);
unset($_SESSION['albaran_eliminado']);

?>

<div class="full-box page-header">
    <h3 class="text-left">
        <i class="fas fa-file-invoice fa-fw"></i> &nbsp; LISTA DE FACTURAS
    </h3>
</div>

<div class="container-fluid">
    <ul class="full-box list-unstyled page-nav-tabs">
        <li>
            <a href="<?php echo SERVERURL; ?>invoice-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVA FACTURA</a>
        </li>
        <li>
            <a class="active" href="<?php echo SERVERURL; ?>invoice-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE FACTURAS</a>
        </li>
    </ul>
</div>

<div class="container-fluid box-busqueda">
	<div class="row">
		<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-1">
			<div class="form-group">
				<label for="busqueda_ejercicio" class="bmd-label-floating">Ejercicio</label>
				<select class="form-control field-search" id="busqueda_ejercicio" name="busqueda_ejercicio">
					<?php
					foreach($lista_ejercicios as $regEjercicio) {
						echo '<option value="'.$regEjercicio['ejercicio'].'"'.(($regEjercicio['ejercicio'] == $ejercicio_busqueda) ? ' selected' : '').'>'.$regEjercicio['ejercicio'].(($regEjercicio['activo'] == '1') ? ' (Activo)' : '').'</option>';
					}
					?>
				</select>
			</div>
		</div>
		<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-2">
			<div class="form-group">
				<label for="busqueda_estado_factura" >Estado</label>
				<select class="form-control field-search" name="busqueda_estado_factura" id="busqueda_estado_factura">
					<option value="">Seleccione una opción</option>
					<option value="0"<?php echo ($estado_factura == '0') ? ' selected=""' : ''; ?>>Pendiente</option>
					<option value="1"<?php echo ($estado_factura == '1') ? ' selected=""' : ''; ?>>Pagada</option>
				</select>
			</div>
		</div>
		<div class="col-12 col-lg-12 col-xl-3">
			<div class="form-group">
				<label for="inputSearch" class="bmd-label-floating">Busque por factura, cliente, ...</label>
				<input type="text" class="form-control field-search" name="busqueda_inicial" id="inputSearch" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" maxlength="100" value="<?php echo $criterio_busqueda; ?>">
			</div>
		</div>
		<div class="col-12 col-sm-4 col-lg-4 col-xl-2">
			<div class="form-group">
				<label for="busqueda_inicio_factura" >Fecha inicial</label>
				<input type="date" class="form-control field-search" name="busqueda_inicio_factura" id="busqueda_inicio_factura" maxlength="8" value="<?php echo $fecha_inicio; ?>">
			</div>
		</div>
		<div class="col-12 col-sm-4 col-lg-4 col-xl-2">
			<div class="form-group">
				<label for="busqueda_final_factura" >Fecha final</label>
				<input type="date" class="form-control field-search" name="busqueda_final_factura" id="busqueda_final_factura" maxlength="8" value="<?php echo $fecha_fin; ?>">
			</div>
		</div>
		<div class="col-12 col-sm-4 col-lg-4 col-xl-2">
			<div class="form-group">
				<label for="iconSearch">&nbsp;</label>
				<button type="button" id="iconSearch" class="form-control btn" onclick="javascript: lanzar_busqueda('<?php echo SERVERURL.$pagina[0]; ?>', '<?php echo $num_pagina; ?>', '<?php echo $campo_orden; ?>', '<?php echo $criterio_orden; ?>')"><i class="fa-solid fa-search"></i> </button>
			</div>
		</div>
	</div>
</div>

<div class="container-fluid">
<?php
	echo $ins_factura->paginador_factura_controlador($num_pagina, REG_PAGINAS, $_SESSION['privilegio_gw'], $pagina[0], $campo_orden, $criterio_orden, $criterio_busqueda, $fecha_inicio, $fecha_fin, $estado_factura, $ejercicio_busqueda);
?>
</div>
<?php include_once project_path(DIR_INCLUDES . 'search-list-fields.php'); ?>
