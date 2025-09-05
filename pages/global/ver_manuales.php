<?php
include('../../Conexion/conexion_mysqli.php');
include('../../Model/Model_gb_global.php');
include('../../control_session.php');
include('../menu.php');

$tipo_usuario = isset($_SESSION["tipo_usuario"]) ? $_SESSION["tipo_usuario"] : '';
?>
<!DOCTYPE html>
<html lang="es">
<?php
$dato1 = 13;
$dato2 = 70;
$dato3 = 1;
include 'headerh.php';
?>

<style>
	#prioridad::-webkit-slider-thumb {
		transition: background 0.2s;
	}

	#prioridad::-moz-range-thumb {
		transition: background 0.2s;
	}

	#prioridad::-ms-thumb {
		transition: background 0.2s;
	}

	#prioridad.custom-prio-1::-webkit-slider-thumb {
		background: #28a745;
	}

	#prioridad.custom-prio-2::-webkit-slider-thumb {
		background: #ffc107;
	}

	#prioridad.custom-prio-3::-webkit-slider-thumb {
		background: #fd7e14;
	}

	#prioridad.custom-prio-4::-webkit-slider-thumb {
		background: #dc3545;
	}

	#prioridad.custom-prio-1 {
		accent-color: #28a745;
	}

	#prioridad.custom-prio-2 {
		accent-color: #ffc107;
	}

	#prioridad.custom-prio-3 {
		accent-color: #fd7e14;
	}

	#prioridad.custom-prio-4 {
		accent-color: #dc3545;
	}

	.switch {
		position: relative;
		display: inline-block;
		width: 40px;
		height: 22px;
	}

	.switch input {
		display: none;
	}

	.slider {
		position: absolute;
		cursor: pointer;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		background-color: #ccc;
		transition: .4s;
		border-radius: 22px;
	}

	.slider:before {
		position: absolute;
		content: "";
		height: 16px;
		width: 16px;
		left: 3px;
		bottom: 3px;
		background-color: white;
		transition: .4s;
		border-radius: 50%;
	}

	input:checked+.slider {
		background-color: #28a745;
	}

	input:checked+.slider:before {
		transform: translateX(18px);
	}
</style>
<!-- page content -->

<!-- /page content -->
<!-- page content -->
<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 ">
				<div class="x_panel">
					<div class="x_title">
						<h2><i class="fa fa-file-pdf-o"></i>&nbsp;Ver Manuales</h2>
						<div class="clearfix"></div>
					</div>

					<div class="x_content">
						<form id="search-form" data-parsley-validate
							class="form-horizontal form-label-left">
						</form>
					</div>
					<div class="x_content">
						<div class="row justify-content-center">
							<div class="form-group mb-2 text-center">
								<label for="filtroPaisSelect"><b>Filtrar por país:</b></label>
								<select id="filtroPaisSelect" class="form-control" style="width:auto; display:inline-block;">
									<option value="">Todos</option>
									<!-- Opciones dinámicas con banderas -->
								</select>
								<span id="filtroPaisFlag" style="vertical-align:middle; margin-left:8px;"></span>
							</div>
							<div class="col-sm-12">
								<div class="card-box table-responsive">
									<table id="tabla_manual" class="table table-striped table-bordered" style="width:100%">
										<thead>
											<tr>
												<th>#</th>
												<th>Nombre Manual</th>
												<th>Fecha de creación</th>
												<th>País</th>
												<th>Estado</th>
												<th>Acciones</th>
											</tr>
										</thead>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- /page content -->

	<!-- footer content -->
	<?php
	include 'footer2h.php';
	?>


	<!-- Modal para cambiar contraseña -->
	<div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog"
		aria-labelledby="changePasswordModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h3 class="modal-title" id="changePasswordModalLabel">
						<i class="fa fa-lock"></i> Actualizar Contraseña
					</h3>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form id="change-password-form">
						<div class="form-group">
							<label for="new-password">Nueva Contraseña:</label>
							<input type="password" class="form-control" id="new-password"
								placeholder="Ingrese nueva contraseña" required>
						</div>
						<div class="form-group">
							<label for="repeat-password">Repita Contraseña:</label>
							<input type="password" class="form-control" id="repeat-password"
								placeholder="Repita la nueva contraseña" required>
						</div>
					</form>
				</div>
				<div class="modal-footer d-flex justify-content-center">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-primary" id="update-password-btn">Actualizar</button>
				</div>
			</div>
		</div>
	</div>

	<!-- Modal Ver PDF -->
	<div class="modal fade" id="modalVerPDF" tabindex="-1" role="dialog" aria-labelledby="modalVerPDFLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modalVerPDFLabel">Manual</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body" id="pdfBody" style="height:500px;">
				</div>
			</div>
		</div>
	</div>

	<!-- Modal Editar/Eliminar Manual -->
	<div class="modal fade" id="modalEditarManual" tabindex="-1" role="dialog" aria-labelledby="modalEditarManualLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<form id="formEditarManual">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="modalEditarManualLabel">Editar Manual</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<input type="hidden" id="editarManualId">
						<div class="form-group">
							<label for="editarTituloManual">Nombre del Manual</label>
							<input type="text" class="form-control" id="editarTituloManual" required>
						</div>
						<div class="card border-info mb-3">
							<div class="card-body py-2">
								<div class="form-group mb-2">
									<label for="editarArchivoManual"><b>Archivo PDF</b> (opcional, solo si desea reemplazar)</label>
									<input type="file" class="form-control-file" id="editarArchivoManual" accept="application/pdf">
									<small class="form-text text-muted">Solo PDF, máximo 2 MB.</small>
								</div>
								<button type="button" class="btn btn-info btn-sm mb-2" id="btnPrevisualizarEditar" style="display:none;">
									<i class="fa fa-eye"></i> Previsualizar PDF
								</button>
								<div id="previsualizacionEditarBody" style="height:250px; display:none; border:1px solid #ddd; border-radius:4px;"></div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger" id="btnEliminarManual">Eliminar</button>
						<button type="submit" class="btn btn-primary">Guardar Cambios</button>
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
					</div>
				</div>
			</form>
		</div>
	</div>
	<script src="../funciones.js"></script>



	<script>
		document.getElementById('menu_toggle').addEventListener('click', function() {
			var logo = document.querySelector('.site_title img');
			if (logo.classList.contains('small-logo')) {
				logo.classList.remove('small-logo');
			} else {
				logo.classList.add('small-logo');
			}
		});
	</script>

	<script>
		function showChangePasswordModal() {
			$('#changePasswordModal').modal('show');
		}

		function toggleFullScreen() {
			if (!document.fullscreenElement) {
				document.documentElement.requestFullscreen();
			} else {
				if (document.exitFullscreen) {
					document.exitFullscreen();
				}
			}
		}

		function reloadPage() {
			location.reload();
		}
	</script>

	</body>

</html>

<script src="../../firma/script.js"></script>
<script>
	const USER_TYPE = <?php echo json_encode($_SESSION['tipo_usuario']); ?>;
</script>
<script src="js/manual.js"></script>