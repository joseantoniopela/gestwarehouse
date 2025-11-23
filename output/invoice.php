<?php


$peticionAjax=true;

require_once dirname(__DIR__) . '/config/DIRS.php';
require_once project_path(DIR_CONFIG . 'APP.php');

$id = (isset($_GET['id'])) ? $_GET['id'] : 0;

// Instancia al controlador factura
require_once project_path(DIR_CONTROLLERS . 'facturaControlador.php');
$ins_factura = new facturaControlador();

$datos_factura = $ins_factura->datos_factura_controlador("unico", $id);

if($datos_factura->rowCount() == 1) {
	$datos_factura = $datos_factura->fetch();

	// Instancia al controlador de empresa
	require_once project_path(DIR_CONTROLLERS . 'empresaControlador.php');
	$ins_empresa = new empresaControlador();
	
	$datos_empresa = $ins_empresa->datos_empresa_controlador();
	$datos_empresa = $datos_empresa->fetch();

	// Instancia al controlador de cliente
	require_once project_path(DIR_CONTROLLERS . 'clienteControlador.php');
	$ins_cliente = new clienteControlador();
	
	$datos_cliente = $ins_cliente->datos_cliente_controlador("unico", mainModel::encryption($datos_factura['cliente_id']));
	$datos_cliente = $datos_cliente->fetch();

	// Instancia al controlador de banco
	if($datos_factura['banco_id'] != '0') {
		require_once project_path(DIR_CONTROLLERS . 'bancoControlador.php');
		$ins_banco = new bancoControlador();

		$datos_banco = $ins_banco->datos_banco_controlador("unico", mainModel::encryption($datos_factura['banco_id']));
		$datos_banco = $datos_banco->fetch();
	} elseif ($datos_cliente['cuenta'] != '') {
		$datos_banco = ['banco' => 'RECIBO DOMICILIADO EN LA CUENTA:',
			'iban' => $datos_cliente['cuenta']];
	} else {
		$datos_banco = ['banco' => '',
			'iban' => ''];
	}

	require "fpdf_extend.php";

	$pdf = new PDF_Extend('P','mm','A4');
	$pdf->SetAutoPageBreak(true, 30);
	$pdf->AliasNbPages();
	$pdf->SetMargins(25,25,25);
	$pdf->AddPage();

	$pdf->setModelo('factura');
	$pdf->cabecera_factura($datos_empresa, $datos_factura);

	$pdf->datos_cliente_factura($datos_cliente);

	// Se obtiene cada albarán asociado a la factura
	$detalle_factura = $ins_factura->datos_factura_controlador("detalle", $id);
	
	// Se controla el numero de albaranes a procesar
	$pdf->set_AlbaranesPendientes($detalle_factura->rowCount());

	require_once project_path(DIR_CONTROLLERS . 'albaranControlador.php');
	$ins_albaran = new albaranControlador();

	$baseImponible = 0.0;
	$IVA = 0.0;
	
	// DETALLE DE LA FACTURA
	$posY = 85;
	$pdf->detalle_cabecera_albaran_factura();

	$posY += 8;
	$altoFila = 5;
	foreach($detalle_factura as $regDetalleFactura) {
		$datos_albaran = $ins_albaran->datos_albaran_controlador("unico", mainModel::encryption($regDetalleFactura['albaran_id']));
		$datos_albaran = $datos_albaran->fetch();

		$pdf->detalle_datos_albaran_factura($datos_albaran);
		
		// Se muestre el detalle del albarán
		$detalle_albaran = $ins_albaran->datos_albaran_controlador("detalle", mainModel::encryption($regDetalleFactura['albaran_id']));
	
		// Se controla el numero de productos a procesar
		$pdf->set_ProductosPendientes($detalle_albaran->rowCount());

		foreach($detalle_albaran as $regDetalleAlbaran) {
			$pdf->detalle_datos_albaran_detalle_factura($regDetalleAlbaran);

			$subtotal = $regDetalleAlbaran['cantidad']*$regDetalleAlbaran['precio'];
			$baseImponible += $subtotal;
			$IVA += ($subtotal*($regDetalleAlbaran['iva']/100));
		}
		
		$pdf->detalle_datos_albaran_linea_fin_factura();
	}

	$posY_fin_observaciones = 0;
	$posY_fin_totales = 0;
	// OBSERVACIONES DE LA FACTURA
	$posY_fin_observaciones += $pdf->observaciones_factura($datos_factura['observaciones']);

	// TOTALES DE LA FACTURA
	$posY_fin_totales = $pdf->totales_factura($baseImponible, $IVA);

	// FORMA DE PAGO DE LA FACTURA
	$pdf->forma_pago_factura(max($posY_fin_observaciones, $posY_fin_totales), $datos_banco);

	$pdf->Output("I", "F".$datos_factura['ejercicio']."-".$datos_factura['num_factura'].".pdf", true);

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
			<p class="lead text-center">No se ha encontrado la factura seleccionada</p>
		</div>
	</div>
	<?php include "../".DIR_INCLUDES."ScriptFooter.php"; ?>
</body>
</html>
<?php } ?>
