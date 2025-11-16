<div class="full-box page-header">
    <h3 class="text-left">
        <i class="fas fa-database fa-fw"></i> &nbsp; CREAR/RESTAURAR COPIA DE SEGURIDAD
    </h3>
</div>
<div class="container-fluid">
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/backupAjax.php" method="POST" data-form="backup" autocomplete="off">
		<fieldset>
            <legend><i class="fas fa-database"></i> &nbsp; Realizar copia de seguridad</legend>
		  <div class="container-fluid">
			 <div class="row">
				<div class="col-12 col-lg-6">
					<div class="form-group">
						<input type="hidden" id="backup_store" name="backup_store" value="">
						<button type="submit" class="btn btn-raised btn-primary btn-sm btn-block" id="btn_store" name="btn_store"><i class="fas fa-database"></i> &nbsp; Realizar una copia de seguridad</button>
					</div>
				</div>
			 </div>
			</div>
		</fieldset>
    </form>
</div>
<div class="container-fluid">
	<form class="form-neon FormularioAjax" action="<?php echo SERVERURL; ?>ajax/backupAjax.php" method="POST" data-form="restore" autocomplete="off">
		<fieldset>
            <legend><i class="fas fa-briefcase-medical"></i> &nbsp; Restaurar copia de seguridad existente</legend>
			 <div class="row">
				<div class="col-12 col-lg-6">
					<div class="form-group">
						<input type="file" name="fichero_backup" id="fichero_backup">

					</div>
				</div>
			 </div>
			 <div class="row">
				<div class="col-12 col-lg-6">
					<div class="form-group">
						<input type="hidden" id="backup_restore" name="backup_restore" value="">
						<button type="submit" class="btn btn-raised btn-primary btn-sm btn-block" id="btn_restore" name="btn_restore" onclick=""><i class="fas fa-briefcase-medical"></i> &nbsp; Restaurar</button>
					</div>
				</div>
			 </div>
		  </div>
		</fieldset>
    </form>
</div>
