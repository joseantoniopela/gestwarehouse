<?php
	session_start(['name'=>APP_NAME]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<link rel="shortcut icon" href="<?php echo SERVERURL; ?>vistas/assets/icons/favicon.ico"/>
	<title><?php echo APP_NAME; ?></title>
	<?php include project_path(DIR_INCLUDES . 'Link.php'); ?>
	<?php include project_path(DIR_INCLUDES . 'ScriptHeader.php'); ?>
</head>
<body>
	<?php
		$peticionAjax=false;
		require_once project_path(DIR_CONTROLLERS . 'vistasControlador.php');
		$IV = new vistasControlador();

		$vistas=$IV->obtener_vistas_controlador();

		if($vistas=="login" || $vistas=="404") {
			require_once project_path(DIR_VIEWS_APP . $vistas . '-view.php');
		} else {
			
			$pagina = explode("/", $_GET['views']);
			
				require_once project_path(DIR_CONTROLLERS . 'loginControlador.php');
			$lc = new loginControlador();
			
			if(!isset($_SESSION['token_gw']) || !isset($_SESSION['usuario_gw']) || !isset($_SESSION['id_gw'])) {
				$lc->forzar_cierre_sesion_controlador();
				exit();
			}

			//print_r($_SESSION);
	?>
	<!-- Main container -->
	<main class="full-box main-container">
		<!-- Nav lateral -->
			<?php include project_path(DIR_INCLUDES . 'NavLateral.php'); ?>

		<!-- Page content -->
		<section class="full-box page-content">
			<?php 
				include project_path(DIR_INCLUDES . 'NavBar.php');

				include  $vistas;
			?>
		</section>
	</main>
	<?php include project_path(DIR_INCLUDES . 'ScriptFooter.php'); ?>
	<?php
				include project_path(DIR_INCLUDES . 'LogOut.php');
		}
	?>
</body>
</html>