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
</style>

<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="clearfix"></div>
        <div class="row">
            <div class="container mt-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Registrar Manual</h4>
                    </div>
                    <div class="card-body">
                        <form id="formManual" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="titulo">Nombre del Manual</label>
                                <input type="text" class="form-control" name="titulo" id="titulo" required>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="tipo_manual">Tipo de Manual</label>
                                    <select class="form-control" name="tipo_manual" id="tipo_manual" required>
                                        <option value="">Seleccione...</option>
                                        <option value="1">Usuario</option>
                                        <option value="2">Técnico</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="tipo_usuario">Tipo de Usuario</label>
                                    <select class="form-control" name="tipo_usuario" id="tipo_usuario" required>
                                        <option value="">Seleccione...</option>
                                        <option value="0">Usuario base</option>
                                        <option value="1">Usuario técnico</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="categoria">Categoría</label>
                                    <select class="form-control" name="categoria" id="categoria" required>
                                        <option value="">Seleccione...</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="subcategoria">Subcategoría</label>
                                    <select class="form-control" name="subcategoria" id="subcategoria" required>
                                        <option value="">Seleccione...</option>
                                    </select>
                                </div>
                            </div>
							<br>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <div class="p-2 border border-success rounded" style="background-color: #e6ffe6;">
                                        <label><b>País</b></label>
                                        <div id="paises-select" class="d-flex align-items-center">
                                            <input type="hidden" name="pais" id="pais" value="">
                                            </div>
                                        <small class="form-text text-muted">Seleccione el país correspondiente al manual.</small>
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="archivo">Archivo PDF</label>
                                    <input type="file" class="form-control-file" name="archivo" id="archivo" accept="application/pdf" required>
                                    <small class="form-text text-muted">Solo se permiten archivos PDF de máximo 2 MB.</small>
                                </div>
                            </div>
                            <button type="button" class="btn btn-info" id="btnPrevisualizar" style="display:none;">
                                <i class="fa fa-eye"></i> Previsualizar PDF
                            </button><br>
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save"></i> Guardar Manual
                            </button>
                        </form>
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

	<!-- Modal Previsualizar PDF -->
	<div class="modal fade" id="modalPrevisualizar" tabindex="-1" role="dialog" aria-labelledby="modalPrevisualizarLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modalPrevisualizarLabel">Previsualización PDF</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body" id="previsualizacionBody" style="height:500px;">
				</div>
			</div>
		</div>
	</div>
	<!-- Modal Éxito -->
	<div class="modal fade" id="modalExito" tabindex="-1" role="dialog" aria-labelledby="modalExitoLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header bg-success text-white">
					<h5 class="modal-title" id="modalExitoLabel"><i class="fa fa-check-circle"></i> Éxito</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body" id="mensajeExito">
					<!-- Mensaje de éxito -->
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-success" id="btnCerrarExito" data-dismiss="modal">Aceptar</button>
				</div>
			</div>
		</div>
	</div>

	<!-- Modal Error -->
	<div class="modal fade" id="modalError" tabindex="-1" role="dialog" aria-labelledby="modalErrorLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header bg-danger text-white">
					<h5 class="modal-title" id="modalErrorLabel"><i class="fa fa-times-circle"></i> Error</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body" id="mensajeError">
					<!-- Mensaje de error -->
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
				</div>
			</div>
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