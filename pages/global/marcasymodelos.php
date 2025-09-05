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
									<h2><i class="fa fa-tags"></i>Marcas y Modelos</h2>
									<div class="clearfix"></div>
								</div>
								<div class="x_content">
									<div class="x_panel">
										<div class="x_title">
											<h2><i class="fa fa-bookmark"></i>Marcas</h2>
											<div class="clearfix"></div>
										</div>
										<div class="x_content">
											<div class="row">
												<!-- Contenedor para el Registro -->
												<div class="col-md-4 col-sm-12">
													<div class="x_panel">
														<div class="x_title">
															<h2>Registro de Marcas</h2>
															<div class="clearfix"></div>
														</div>
														<div class="x_content">
															<form id="registro-area-form">
																<div class="form-group row">
																	<label for="marca" class="col-form-label col-md-3 col-sm-3 label-align" style="text-align: left">
																		Marca<span style="color: red;">*</span>
																	</label>
																	<div class="col-md-9 col-sm-9">
																		<input type="text" id="marca_nombre" class="form-control" placeholder="" required />
																	</div>
																</div>
																<div class="form-group row">
																	<label for="tipo" class="col-form-label col-md-3 col-sm-3 label-align" style="text-align: left">
																		Tipo
																	</label>
																	<div class="col-md-9 col-sm-9">
																		<select id="tipo" class="form-control" required>
																			<option value="" disabled selected>---</option>
																			<option value="1">Laptops</option>
																			<option value="2">Celulares</option>
																			<option value="3">RFs</option>
																			<option value="4">Impresoras</option>
																		</select>
																	</div>
																</div>
																<div class="form-group row">
																	<label for="estado" class="col-form-label col-md-3 col-sm-3 label-align" style="text-align: left">
																		Estado
																	</label>
																	<div class="col-md-9 col-sm-9">
																		<input type="text" id="txt_estado" class="form-control" placeholder="" disabled   value="Activo"/>
																	</div>
																</div>
																<div class="form-group row">
																	
																<div class="col-md-12 text-right"  id="create_cliente">
																<button type="button"  id="btn_save_cliente"  class="btn btn-success">
																	<i class="fa fa-save"></i> Registrar
																</button>
															</div>

															<div class="col-md-12 text-right"  id="editar_cliente" style="display: none;">
																<button type="button" id="btn_editar_cliente" class="btn btn-success">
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
															<h2>Consulta de Marcas</h2>
															<div class="clearfix"></div>
														</div>
														<div class="x_content">
															<div class="card-box table-responsive">
																<table id="table_clientes" class="table table-striped table-bordered" style="width:100%">
																	<thead>
																		<tr>
																			<th class="text-center align-middle">#</th>
																			<th class="text-center align-middle">Marca</th>
																			<th class="text-center align-middle">Tipo de Equipos</th>
																			<th class="text-center align-middle">Estado</th>
																			<th class="text-center align-middle">Acciones</th>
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
									<div class="x_panel">
										<div class="x_title">
											<h2><i class="fa fa-ticket"></i>&nbsp;Modelos</h2>
											<div class="clearfix"></div>
										</div>
										<div class="x_content">
											<div class="row">
												<!-- Contenedor para el Registro -->
												<div class="col-md-4 col-sm-12">
													<div class="x_panel">
														<div class="x_title">
															<h2>Registro de Modelos</h2>
															<div class="clearfix"></div>
														</div>
														<div class="x_content">
															<form id="registro-area-form">
																<div class="form-group row">
																	<label for="marca" class="col-form-label col-md-3 col-sm-3 label-align" style="text-align: left">
																		Marca
																	</label>
																	<div class="col-md-9 col-sm-9">
																		<input type="text" id="marca_ver" class="form-control" placeholder="" required readonly="true" />
																	</div>
																</div>
																<div class="form-group row">
																	<label for="modelo" class="col-form-label col-md-3 col-sm-3 label-align" style="text-align: left">
																		Modelo<span style="color: red;">*</span>
																	</label>
																	<div class="col-md-9 col-sm-9">
																		<input type="text" id="txt_modelo" class="form-control"  oninput="this.value = this.value.toUpperCase()"  placeholder="" required />
																	</div>
																</div>
																<div class="form-group row">
																	
																<div class="col-md-12 text-right"  id="create_servicio">
																<button type="button"  id="btn_save_servico"  class="btn btn-success">
																	<i class="fa fa-save"></i> Registrar
																</button>
															</div>

															<div class="col-md-12 text-right"  id="editar_servico" style="display: none;">
																<button type="button" id="btn_editar_servicio" class="btn btn-success">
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
															<h2>Consulta de Modelos</h2>
															<div class="clearfix"></div>
														</div>
														<div class="x_content">
															<div class="card-box table-responsive">
																<table id="table_servicios" class="table table-striped table-bordered" style="width:100%">
																	<thead>
																		<tr>
																			<th class="text-center align-middle">#</th>
																			<th class="text-center align-middle">Modelo</th>
																			<th class="text-center align-middle">Estado</th>
																			<th class="text-center align-middle">Acciones</th>
																		</tr>
																	</thead>
																	<tbody>
																	</tbody>
																</table>
															</div>
														</div>
													</div>
												</div>
											</div>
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
			
							<!-- footer content -->
							<?php 
			include 'footer2h.php';
			?>
<script src="../funciones.js"></script>
  <script src="./js/marcamodelo.js"></script>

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