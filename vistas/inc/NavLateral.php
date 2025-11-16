<section class="full-box nav-lateral">
	<div class="full-box nav-lateral-bg show-nav-lateral"></div>
	<div class="full-box nav-lateral-content">
		<figure class="full-box nav-lateral-avatar">
			<i class="fas fa-times-circle show-nav-lateral"></i>
			<img src="<?php echo SERVERURL.DIR_VIEWS; ?>assets/avatar/Avatar.png" class="img-fluid" alt="Avatar">
			<figcaption class="roboto-medium text-center">
				<?php echo $_SESSION['nombre_gw']." ".$_SESSION['apellidos_gw']; ?> <br><small class="roboto-condensed-light"><?php echo $_SESSION['usuario_gw']; ?></small>
			</figcaption>
		</figure>
		<div class="full-box nav-lateral-bar"></div>
		<nav class="full-box nav-lateral-menu">
			<ul>
				<li>
					<a href="<?php echo SERVERURL; ?>home/"><i class="fas fa-house fa-fw"></i> &nbsp; Inicio</a>
				</li>

				<li>
					<a href="<?php echo SERVERURL; ?>invoice-list/"><i class="fas fa-file-invoice fa-fw"></i> &nbsp; Facturas</a>
				</li>

				<li>
					<a href="<?php echo SERVERURL; ?>delivery-list/"><i class="fas fa-clipboard fa-fw"></i> &nbsp; Albaranes</a>
				</li>

				<li>
					<a href="<?php echo SERVERURL; ?>budget-list/"><i class="fas fa-file-lines fa-fw"></i> &nbsp; Presupuestos</a>
				</li>

				<li>
					<a href="<?php echo SERVERURL; ?>budget2-list/"><i class="fas fa-file-lines fa-fw"></i> &nbsp; Presupuestos 2</a>
				</li>

				<li>
					<a href="<?php echo SERVERURL; ?>client-list/"><i class="fas fa-users fa-fw"></i> &nbsp; Clientes</a>
				</li>

				<li>
					<a href="#" class="nav-btn-submenu"><i class="fas fa-warehouse fa-fw"></i> &nbsp; Almacén <i class="fas fa-chevron-down"></i></a>
					<ul>
						<li>
							<a href="<?php echo SERVERURL; ?>stock-list/"><i class="fas fa-cubes-stacked fa-fw"></i> &nbsp; Control de stock</a>
						</li>

						<li>
							<a href="<?php echo SERVERURL; ?>product-list/"><i class="fas fa-pallet fa-fw"></i> &nbsp; Productos</a>
						</li>

						<li>
							<a href="<?php echo SERVERURL; ?>family-list/"><i class="fas fa-boxes fa-fw"></i> &nbsp; Familias</a>
						</li>

						<li>
							<a href="<?php echo SERVERURL; ?>supplier-list/"><i class="fas fa-truck fa-fw"></i> &nbsp; Proveedores</a>
						</li>
					</ul>
				</li>

				<?php if($_SESSION['privilegio_gw'] == 1 || $_SESSION['privilegio_gw'] == 2) { ?>
				<li>
					<a href="#" class="nav-btn-submenu"><i class="fas  fa-cogs fa-fw"></i> &nbsp; Configuración <i class="fas fa-chevron-down"></i></a>
					<ul>
						<li>
							<a href="<?php echo SERVERURL; ?>year-list/"><i class="fas fa-layer-group fa-fw"></i> &nbsp; Ejercicios</a>
						</li>
<!--
						<li>
							<a href="<?php echo SERVERURL; ?>tax-list/"><i class="fas fa-ticket-alt fa-fw"></i> &nbsp; Impuestos</i></a>
						</li>
-->
						<li>
							<a href="<?php echo SERVERURL; ?>bank-list/"><i class="fas fa-building-columns fa-fw"></i> &nbsp; Formas de pago</i></a>
						</li>

						<?php if($_SESSION['privilegio_gw'] == 1) { ?>
						<li>
							<a href="<?php echo SERVERURL; ?>user-list/"><i class="fas  fa-user-secret fa-fw"></i> &nbsp; Usuarios</i></a>
						</li>
						<?php } ?>

						<li>
							<a href="<?php echo SERVERURL; ?>company/"><i class="fas fa-store-alt fa-fw"></i> &nbsp; Empresa</a>
						</li>

						<?php if($_SESSION['privilegio_gw'] == 1) { ?>
						<li>
							<a href="<?php echo SERVERURL; ?>backup/"><i class="fas  fa-database fa-fw"></i> &nbsp; Copia de seguridad</i></a>
						</li>
						<?php } ?>

					</ul>
				</li>
				<?php } ?>
			</ul>
		</nav>
	</div>
</section>