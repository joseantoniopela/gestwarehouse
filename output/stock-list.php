<?php


$peticionAjax=true;

require_once dirname(__DIR__) . '/config/DIRS.php';
require_once project_path(DIR_CONFIG . 'APP.php');

$id = (isset($_GET['id'])) ? $_GET['id'] : 0;
// Instancia al controlador producto
require_once project_path(DIR_CONTROLLERS . 'productoControlador.php');
$ins_producto = new productoControlador();

$listado_productos = $ins_producto->listado_stock_producto_controlador($id);

if(count($listado_productos) > 0) {
	require "fpdf_extend.php";

	$pdf = new PDF_Extend('P','mm','A4');
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,25,25);
	$pdf->AddPage();

	$pdf->setModelo('listado_stock');
	$pdf->cabecera_listado_stock();
	
	// DETALLE DE LA FACTURA
	$pdf->detalle_cabecera_listado_stock();

	$fill = false;
	foreach($listado_productos as $regProducto) {
		$pdf->detalle_datos_listado_stock_productos($fill, $regProducto);
		$fill = !$fill;
	}

	$pdf->Output("I", "stock".date('Y-m-d').".pdf", true);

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
			<p class="lead text-center">No se ha encontrado la producto seleccionada</p>
		</div>
	</div>
	<?php include "../".DIR_INCLUDES."ScriptFooter.php"; ?>
</body>
</html>
<?php } ?>
