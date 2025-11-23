<?php

require_once project_path(DIR_CONTROLLERS . 'ejercicioControlador.php');
$ins_ejercicio = new ejercicioControlador();
$lista_ejercicios = $ins_ejercicio->datos_ejercicio_controlador('contar', 0)->fetchAll();

require_once project_path(DIR_CONTROLLERS . 'presupuesto2Controlador.php');
$ins_presupuesto = new presupuesto2Controlador();

$modulo_activo = $ins_presupuesto->modulo_activo($pagina[0]);
require_once project_path(DIR_CONFIG . 'paramsSearchList.php');

// Por defecto, se marca el ejercicio activo para las búsquedas
if($ejercicio_busqueda == "") {
	$ejercicio_busqueda = $ins_ejercicio->ejercicio_activo_controlador();
}

// Se limpian algunos campos que puedan existir en la sesión de presupuestos anteriores
unset($_SESSION['datos_presupuesto2']);
unset($_SESSION['datos_cliente']);
unset($_SESSION['datos_productos']);
unset($_SESSION['cliente_eliminado']);
unset($_SESSION['producto_eliminado']);

?>

<div class="full-box page-header">
    <h3 class="text-left">
        <i class="fas fa-clipboard fa-fw"></i> &nbsp; LISTA DE PRESUPUESTOS 2
    </h3>
</div>

<div class="container-fluid">
    <ul class="full-box list-unstyled page-nav-tabs">
        <li>
            <a href="<?php echo SERVERURL; ?>budget2-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; NUEVO PRESUPUESTO 2</a>
        </li>
        <li>
            <a class="active" href="<?php echo SERVERURL; ?>budget2-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE PRESUPUESTOS 2</a>
        </li>
    </ul>
</div>

<div class="container-fluid box-busqueda">
	<div class="row">
		<div class="col-2 col-sm-4 col-md-4 col-lg-6 col-xl-2">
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
		<div class="col-10 col-sm-8 col-md-8 col-lg-6 col-xl-4">
			<div class="form-group">
				<label for="inputSearch" class="bmd-label-floating">Busque por presupuesto, cliente, ...</label>
				<input type="text" class="form-control field-search" name="busqueda_inicial" id="inputSearch" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ().,#ºª\-\/\s]{1,100}" maxlength="100" value="<?php echo $criterio_busqueda; ?>">
			</div>
		</div>
		<div class="col-5 col-lg-4 col-xl-2">
			<div class="form-group">
				<label for="busqueda_inicio_presupuesto" >Fecha inicial</label>
				<input type="date" class="form-control field-search" name="busqueda_inicio_presupuesto" id="busqueda_inicio_presupuesto" maxlength="8" value="<?php echo $fecha_inicio; ?>">
			</div>
		</div>
		<div class="col-5 col-lg-4 col-xl-2">
			<div class="form-group">
				<label for="busqueda_final_presupuesto" >Fecha final</label>
				<input type="date" class="form-control field-search" name="busqueda_final_presupuesto" id="busqueda_final_presupuesto" maxlength="8" value="<?php echo $fecha_fin; ?>">
			</div>
		</div>
		<div class="col-2 col-lg-4 col-xl-2">
			<div class="form-group">
				<label for="iconSearch">&nbsp;</label>
				<button type="button" id="iconSearch" class="form-control btn" onclick="javascript: lanzar_busqueda('<?php echo SERVERURL.$pagina[0]; ?>', '<?php echo $num_pagina; ?>', '<?php echo $campo_orden; ?>', '<?php echo $criterio_orden; ?>')"><i class="fa-solid fa-search"></i> </button>
			</div>
		</div>
	</div>
</div>

<div class="container-fluid">
<?php
	echo $ins_presupuesto->paginador_presupuesto2_controlador($num_pagina, REG_PAGINAS, $_SESSION['privilegio_gw'], $pagina[0], $campo_orden, $criterio_orden, $criterio_busqueda, $fecha_inicio, $fecha_fin, $ejercicio_busqueda);
?>
</div>
<?php include_once project_path(DIR_INCLUDES . 'search-list-fields.php'); ?>
