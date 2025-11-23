<?php

$peticionAjax=true;

require_once dirname(__DIR__) . '/config/DIRS.php';
require_once project_path(DIR_CONFIG . 'APP.php');

$id = (isset($_GET['id'])) ? $_GET['id'] : 0;
// Instancia al controlador presupuesto2
require_once project_path(DIR_CONTROLLERS . 'presupuesto2Controlador.php');
$ins_presupuesto = new presupuesto2Controlador();

$datos_presupuesto = $ins_presupuesto->datos_presupuesto2_controlador("unico", $id);

if($datos_presupuesto->rowCount() == 1) {
	$datos_presupuesto = $datos_presupuesto->fetch();

	// Instancia al controlador de empresa
	require_once project_path(DIR_CONTROLLERS . 'empresaControlador.php');
	$ins_empresa = new empresaControlador();
	
	$datos_empresa = $ins_empresa->datos_empresa_controlador();
	$datos_empresa = $datos_empresa->fetch();

	// Instancia al controlador de cliente
	require_once project_path(DIR_CONTROLLERS . 'clienteControlador.php');
	$ins_cliente = new clienteControlador();
	
	$datos_cliente = $ins_cliente->datos_cliente_controlador("unico", mainModel::encryption($datos_presupuesto['cliente_id']));
	$datos_cliente = $datos_cliente->fetch();

	require "fpdf_extend.php";

	$pdf = new PDF_Extend('P','mm','A4');
	$pdf->SetAutoPageBreak(true, 30);
	$pdf->AliasNbPages();
	$pdf->SetMargins(25,25,25);
	$pdf->AddPage();

	$pdf->setModelo('presupuesto');
	$pdf->cabecera_presupuesto($datos_empresa, $datos_presupuesto);

	$pdf->datos_cliente_presupuesto($datos_cliente);

	//$baseImponible = 0.0;
	//$IVA = 0.0;
	
	// DETALLE DEL PRESUPUESTO
	$posY = 85;
	$pdf->detalle_cabecera_presupuesto();

	// Se muestre el detalle del presupuesto
	$detalle_prespuesto = $ins_presupuesto->datos_presupuesto2_controlador("detalle", mainModel::encryption($datos_presupuesto['id']));
	// Se controla el numero de productos a procesar
	$pdf->set_ProductosPendientes($detalle_prespuesto->rowCount());

	foreach($detalle_prespuesto as $regDetallePresupuesto) {
		$pdf->detalle_datos_detalle_presupuesto($regDetallePresupuesto);

		$subtotal = $regDetallePresupuesto['cantidad']*$regDetallePresupuesto['precio'];
		//$baseImponible += $subtotal;
		//$IVA += ($subtotal*($regDetallePresupuesto['iva']/100));
	}
	// TOTALES DEL PRESUPUESTO
	//$pdf->totales_presupuesto($baseImponible, $IVA);

	// OBSERVACIONES DEL PRESUPUESTO
	$pdf->observaciones_presupuesto($datos_presupuesto['observaciones']);

	$pdf->Output("I", "P".$datos_presupuesto['ejercicio']."-".$datos_presupuesto['num_presupuesto'].".pdf", true);

} else {
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<link rel="shortcut icon" href="<?php echo SERVERURL; ?>vistas/assets/icons/favicon.ico"/>
	<title><?php echo APP_NAME; ?></title>
	<?php include "../".DIR_INCLUDES."Link.php"; ?>
	<?php include "../".DIR_INCLUDES."ScriptHeader.php"; ?>
</head>
<body>
	<div class="full-box container-404">
		<div>
			<p class="text-center"><i class="fas fa-rocket fa-10x"></i></p>
			<h1 class="text-center">OCURRIÓ UN ERROR</h1>
			<p class="lead text-center">No se ha encontrado el presupuesto seleccionado</p>
		</div>
	</div>
	<?php include "../".DIR_INCLUDES."ScriptFooter.php"; ?>
</body>
</html>
<?php } ?>
