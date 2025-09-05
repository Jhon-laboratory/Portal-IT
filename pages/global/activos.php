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
						<div class="col-md-12 col-sm-12 ">
							<div class="x_panel">
								<div class="x_title">
									<h2><i class="fa fa-cube"></i>Activos - Laptops, Celulares, Impresoras, RFs,
										Líneas Celulares, Licencias</h2>
									<div class="clearfix"></div>
								</div>
								<div class="x_content">
									<form id="search-form" data-parsley-validate
										class="form-horizontal form-label-left">
										<div class="item form-group">
											<label for="search-input"
												class="col-form-label col-md-4 col-sm-4 label-align"
												style="text-align: left;">
												Ingrese Cédula o Nombre para su búsqueda:
											</label>
											<div class="col-md-7 col-sm-7" style="display: flex; align-items: center;">
												<input type="text" id="busqueda" class="form-control"
													placeholder="" />
												<button type="button"  onclick="llamardata()"  class="btn btn-primary btn-sm"
													style="margin-left: 10px;">
													<i class="fa fa-search"></i>
												</button>
											</div>
										</div>
									</form>
								</div>
								<div class="x_content">
									<form id="search-form" data-parsley-validate
										class="form-horizontal form-label-left">
									</form>
								</div>
								<div class="x_content">
									<div class="x_panel">
										<div class="x_title">
											<h3><i class="fa fa-laptop"></i> Laptops</h3>
											<div class="clearfix"></div>
										</div>
										<div class="x_content">
											<div class="table-responsive">
												<table id="table_clientes" class="table table-striped table-bordered">
													<thead>
														<tr>
															<th>#</th>
															<th>Serie</th>
															<th>Hostname</th>
															<th>Área</th>
															<th>Departamento</th>
															<th><i class="fa fa-tasks"></i></th>
														</tr>
													</thead>
													<tbody>
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<br>
									<div class="x_panel">
										<div class="x_title">
											<h3><i class="fa fa-mobile"></i> Celulares</h3>
											<div class="clearfix"></div>
										</div>
										<div class="x_content">
											<div class="table-responsive">
												<table id="table_clientes_2" class="table table-striped table-bordered">
													<thead>
														<tr>
															<th>#</th>
															<th>Serie</th>
															<th>IMEI</th>
															<th>Marca</th>
															<th>Modelo</th>
															<th><i class="fa fa-tasks"></i></th>
														</tr>
													</thead>
													<tbody>
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<br>
									<div class="x_panel">
										<div class="x_title">
											<h3><i class="fa fa-print"></i> Impresoras</h3>
											<div class="clearfix"></div>
										</div>
										<div class="x_content">
											<div class="table-responsive">
												<table id="table_clientes_3" class="table table-striped table-bordered">
													<thead>
														<tr>
															<th>#</th>
															<th>Serie</th>
															<th>Propietario</th>
															<th>Área</th>
															<th>Departamento</th>
															<th><i class="fa fa-tasks"></i></th>
														</tr>
													</thead>
													<tbody>
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<br>
									<div class="x_panel">
										<div class="x_title">
											<h3><i class="fa fa-wifi"></i> RFs</h3>
											<div class="clearfix"></div>
										</div>
										<div class="x_content">
											<div class="table-responsive">
												<table id="table_clientes_4" class="table table-striped table-bordered">
													<thead>
														<tr>
															<th>#</th>
															<th>Serie</th>
															<th># RF</th>
															<th>&Aacute;rea</th>
															<th>Departamento</th>
															<th><i class="fa fa-tasks"></i></th>
														</tr>
													</thead>
													<tbody>
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<br>
									<div class="x_panel">
										<div class="x_title">
											<h3><i class="fa fa-phone"></i> Líneas Celulares</h3>
											<div class="clearfix"></div>
										</div>
										<div class="x_content">
											<div class="table-responsive">
												<table id="table_clientes_5" class="table table-striped table-bordered">
													<thead>
														<tr>
															<th>#</th>
															<th>Línea</th>
															<th>Plan</th>
															<th><i class="fa fa-tasks"></i></th>
														</tr>
													</thead>
													<tbody>
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<br>
									<div class="x_panel">
										<div class="x_title">
											<h3><i class="fa fa-key"></i> Licencias</h3>
											<div class="clearfix"></div>
										</div>
										<div class="x_content">
											<div class="table-responsive">
												<table id="table_clientes_6" class="table table-striped table-bordered">
													<thead>
														<tr>
															<th>#</th>
															<th>Tipo</th>
															<th>Usuario</th>
															<th><i class="fa fa-tasks"></i></th>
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
				<!-- /page content -->


				<!-- footer content -->
				
				<?php 
			include 'footer2h.php';
			?>
<script src="../funciones.js"></script>
  <script src="./js/activos.js"></script>

</body>

</html>