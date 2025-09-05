<?php
include('../../Conexion/conexion_mysqli.php');
include('../../Model/Model_gb_global.php');
include('../../control_session.php');
include('../menu.php');
?>
<!DOCTYPE html>
<html lang="en">

<?php 
$dato1=13;
$dato2=70;
$dato3=1;
			include 'headerh.php';
			?>
			<!-- /top navigation -->

			<!-- page content -->
			<div class="right_col" role="main">
				<div class="">
					<div class="clearfix"></div>
					<div class="row">
						<div class="col-md-12 col-sm-12">
							<div class="x_panel">
								<div class="x_title">
									<h2><i class="fa fa-user"></i>&nbsp;Usuarios</h2>
									<div class="clearfix"></div>
								</div>
								<div class="x_content">
									<div class="row">
										<!-- Contenedor para el Registro -->
										<div class="col-md-4 col-sm-12">
											<div class="x_panel">
												<div class="x_title">
													<h2>Registro</h2>
													<div class="clearfix"></div>
												</div>
												<div class="x_content">
													<form id="registro-area-form">
														<div class="form-group row">
															<label for="cedula"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Cédula<span
																	style="color: red;">*</span></label>
															<div class="col-md-9 col-sm-9">
																<input type="text" id="cedula" class="form-control"
																	placeholder="" required />
															</div>
														</div>
														<div class="form-group row">
															<label for="nombre"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Nombre<span
																	style="color: red;">*</span></label>
															<div class="col-md-9 col-sm-9">
																<input type="text" id="txt_nombre" class="form-control"
																	placeholder="" required />
															</div>
														</div>
														<div class="form-group row">
															<label for="usuario"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Usuario<span
																	style="color: red;">*</span></label>
															<div class="col-md-9 col-sm-9">
																<input type="text" id="txt_usuario" class="form-control"
																	placeholder="" required />
															</div>
														</div>
														<div class="form-group row">
															<label for="email"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Email<span
																	style="color: red;">*</span></label>
															<div class="col-md-9 col-sm-9">
																<input type="text" id="txt_email" class="form-control"
																	placeholder="" required />
															</div>
														</div>
														<div class="form-group row">
															<label for="clave"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Clave<span
																	style="color: red;">*</span></label>
															<div class="col-md-9 col-sm-9">
																<input type="password" id="txt_clave" class="form-control"
																	placeholder="" required />
															</div>
														</div>
														<div class="form-group row">
															<label for="perfil"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Perfil</label>
															<div class="col-md-9 col-sm-9">
																<select id="txt_categoria" class="form-control" required>
																<option value="6" >Usuario IT</option>
																</select>
															</div>
														</div>
														
														<div class="form-group">
									<label for="signature-pad">Firma</label>
								</div>

								<div class="form-group">
									<canvas id="canvas"
									style="border: 1px solid #ccc; "></canvas>
									<br>
									<button type="button" id="btnLimpiar" class="btn btn-danger btn-sm"
										style="margin-top: 10px;">Limpiar Firma</button>

    <button  type="button" id="btnDescargar" style="display: none;">Descargar</button>

								</div>
														
														<div class="form-group row">
															
														<div class="col-md-12 text-right"  id="create_usuario">
																<button type="button"  id="btn_save_usuario"  class="btn btn-success">
																	<i class="fa fa-save"></i> Registrar
																</button>
															</div>

															<div class="col-md-12 text-right"  id="editar_usuario" style="display: none;">
																<button type="button" id="btn_editar_usuario" class="btn btn-success">
																	<i class="fa fa-edit"></i> Editar
																</button>
															</div>

														</div>
													</form>
												</div>
											</div>
										</div>

										<!-- Contenedor para la Tabla -->
										<div class="col-md-8 col-sm-12">
											<div class="x_panel">
												<div class="x_title">
													<h2>Consulta</h2>
													<div class="clearfix"></div>
												</div>
												<div class="x_content">
													<div class="card-box table-responsive">
														<table id="table_usuario"
															class="table table-striped table-bordered"
															style="width:100%">
															<thead>
																<tr>
																	<th class="text-center align-middle">#</th>
																	<th class="text-center align-middle">Cédula</th>
																	<th class="text-center align-middle">Nombre</th>
																	<th class="text-center align-middle">Usuario</th>
																	<th class="text-center align-middle">Email</th>
																	<th class="text-center align-middle">Perfil</th>
																	<th class="text-center align-middle">Firma</th>
																	<th class="text-center align-middle"></th>
																</tr>
															</thead>
															<tbody> 
															</tbody>
														</table>
													</div>
												</div>
											</div>
										</div>
										<!-- /Contenedor para la Tabla -->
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
<script src="../funciones.js"></script>
  <script src="./js/usuarios.js"></script>

		<script>
			$(document).ready(function () {
				$('#ceco').select2({
					placeholder: "Busca o selecciona una opción",
					allowClear: true
				});
			});
		</script>
</body>

</html>
<script src="../../firma/script.js"></script>
