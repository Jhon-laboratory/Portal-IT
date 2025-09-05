<!DOCTYPE html>
<html lang="en">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<!-- Meta, title, CSS, favicons, etc. -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Portal de IT</title>

	<!-- Bootstrap -->
	<link href="../../vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
	<!-- Font Awesome -->
	<link href="../../vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<!-- NProgress -->
	<link href="../../vendors/nprogress/nprogress.css" rel="stylesheet">
	<!-- iCheck -->
	<link href="../../vendors/iCheck/skins/flat/green.css" rel="stylesheet">
	<!-- bootstrap-wysiwyg -->
	<link href="../../vendors/google-code-prettify/bin/prettify.min.css" rel="stylesheet">
	<!-- Select2 -->
	<link href="../../vendors/select2/dist/css/select2.min.css" rel="stylesheet">
	<!-- Switchery -->
	<link href="../../vendors/switchery/dist/switchery.min.css" rel="stylesheet">
	<!-- starrr -->
	<link href="../../vendors/starrr/dist/starrr.css" rel="stylesheet">
	<!-- bootstrap-progressbar -->
	<link href="../../vendors/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
	<!-- JQVMap -->
	<link href="../../vendors/jqvmap/dist/jqvmap.min.css" rel="stylesheet" />
	<!-- bootstrap-daterangepicker -->
	<link href="../../vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
	<!-- Datatables -->

	<link href="../../vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
	<link href="../../vendors/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
	<link href="../../vendors/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
	<link href="../../vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
	<link href="../../vendors/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">

	<!-- Custom Theme Style -->
	<link href="../../build/css/custom.min.css" rel="stylesheet">

</head>

<body class="nav-md">
	<div class="container body">
		<div class="main_container">
			<div class="col-md-3 left_col">
				<div class="left_col scroll-view">
					<div class="navbar nav_title" style="border: 0;">
						<a href="index.html" class="site_title">
							<img src="images/ransa.png" alt="RANSA Logo" style="height: 40px;">
						</a>
					</div>

					<div class="clearfix"></div>

					<!-- menu profile quick info -->
					<div class="profile clearfix">
						<!--<div class="profile_pic">
							<img src="images/img.jpg" alt="..." class="img-circle profile_img">
						</div>-->
						<div class="profile_info">
							<span>Bienvenido,</span>
							<h2>User</h2>
						</div>
					</div>
					<!-- /menu profile quick info -->

					<br />

					<!-- sidebar menu -->
					<div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
						<div class="menu_section">
							<!--<h3>General</h3>-->
							<ul class="nav side-menu">
								<li><a><i class="fa fa-cubes"></i> Inventario <span
											class="fa fa-chevron-down"></span></a>
									<ul class="nav child_menu">
										<li><a href="celulares.html">Celulares</a>
										</li>
										<li><a href="laptops.html">Laptops</a>
										</li>
										<li><a href="rfs.html">RFs</a></li>
										<li><a href="impresoras.html">Impresoras</a>
										</li>
										<li><a href="lineas.html">L&iacute;neas</a></li>
										<li><a href="activos.html">Activos</a></li>
										<li><a href="licencias.html">Licencias</a></li>
									</ul>
								</li>
							</ul>
						</div>
						<div class="menu_section">
							<!--<h3>Live On</h3>-->
							<ul class="nav side-menu">
								<li>
									<a><i class="fa fa-users"></i>Maestros<span class="fa fa-chevron-down"></span></a>
									<ul class="nav child_menu">
										<li><a href="nomina.html">Nomina</a></li>
										<li><a href="marcas.html">Marcas/Modelos</a></li>
										<li><a href="usuarios.html">Usuarios</a>
										</li>
								</li>
							</ul>
							</li>
							</ul>
						</div>
					</div>
					<!-- /sidebar menu -->

					<!-- /menu footer buttons -->
					<div class="sidebar-footer hidden-small">
						<!-- Botón para mostrar el modal de cambiar contraseña -->
						<a data-toggle="tooltip" data-placement="top" title="Configuraci&oacute;n"
							onclick="showChangePasswordModal()">
							<span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
						</a>
						<!-- Botón para activar pantalla completa -->
						<a data-toggle="tooltip" data-placement="top" title="Pantalla Completa"
							onclick="toggleFullScreen()">
							<span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
						</a>
						<!-- Botón para ir a la página de inicio -->
						<a data-toggle="tooltip" data-placement="top" title="Ir a Inicio" href="index.html">
							<span class="glyphicon glyphicon-home" aria-hidden="true"></span>
						</a>
						<!-- Botón para cerrar sesión -->
						<a data-toggle="tooltip" data-placement="top" title="Cerrar Sesi&oacute;n" href="login.html">
							<span class="glyphicon glyphicon-off" aria-hidden="true"></span>
						</a>
					</div>
					<!-- /menu footer buttons -->
				</div>
			</div>

			<!-- top navigation -->
			<div class="top_nav">
				<div class="nav_menu">
					<div class="nav toggle">
						<a id="menu_toggle"><i class="fa fa-bars"></i></a>
					</div>
					<nav class="nav navbar-nav">
						<ul class=" navbar-right">
							<li class="nav-item dropdown open" style="padding-left: 15px;">
								<a href="javascript:;" class="user-profile dropdown-toggle" aria-haspopup="true"
									id="navbarDropdown" data-toggle="dropdown" aria-expanded="false">
									<img src="images/user.png" alt="">User
								</a>
								<div class="dropdown-menu dropdown-usermenu pull-right"
									aria-labelledby="navbarDropdown">
									<a class="dropdown-item" href="javascript:;" data-toggle="modal"
										data-target="#changePasswordModal"> Cambiar Contraseña</a> <a
										class="dropdown-item" href="login.html"><i
											class="fa fa-sign-out pull-right"></i>
										Salir</a>
								</div>
							</li>

							<li role="presentation" class="nav-item dropdown open">
								<a href="mistareas.html" class="dropdown-toggle info-number" id="navbarDropdown1">
									<i class="fa fa-bell-o"></i>
									<span class="badge bg-green" id="task-count">0</span>
								</a>
							</li>
						</ul>
					</nav>
				</div>
			</div>
			<!-- /top navigation -->

			<!-- page content -->
			<div class="right_col" role="main">
				<div class="">
					<div class="clearfix"></div>
					<div class="row">
						<div class="col-md-12 col-sm-12 ">
							<div class="x_panel">
								<div class="x_title">
									<h2><i class="fa fa-laptop"></i>&nbsp;Laptops</h2>
									<div class="clearfix"></div>
								</div>
								<div class="x_content">
									<form id="search-form" data-parsley-validate
										class="form-horizontal form-label-left">
										<div class="item form-group">
											<div class="col-md-5 col-sm-5"
												style="display: flex; justify-content: flex-start; align-items: center;">
												<button type="button" class="btn btn-success btn-sm"
													style="margin-right: 10px; white-space: nowrap;" data-toggle="modal"
													data-target="#nuevoRegistroModal">
													<i class="fa fa-plus" style="margin-right: 5px;"></i> Nuevo Registro
												</button>
												<button type="button" class="btn btn-primary btn-sm"
													style="margin-right: 10px; white-space: nowrap;">
													<i class="fa fa-download" style="margin-right: 5px;"></i> Descargar
													Data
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
									<div class="row">
										<div class="col-sm-12">
											<div class="card-box table-responsive">
												<table id="datatable-buttons"
													class="table table-striped table-bordered table-responsive"
													style="width: 100%; table-layout: fixed;">
													<thead>
														<tr>
															<th style="width: 5%;">#</th>
															<th style="width: 8%;">Fecha Registro</th>
															<th style="width: 8%;">Fecha Compra</th>
															<th style="width: 8%;">&Aacute;rea</th>
															<th style="width: 8%;">Departamento</th>
															<th style="width: 12%;">Responsable</th>
															<th style="width: 10%;">Procesador</th>
															<th style="width: 10%;">RAM</th>
															<th style="width: 10%;">Disco</th>
															<th style="width: 10%;">Hostname</th>
															<th style="width: 8%;">Serial</th>
															<th style="width: 8%;">MAC Ethernet</th>
															<th style="width: 8%;">MAC Wifi</th>
															<th style="width: 8%;">Estado</th>
															<th style="width: 11%;">Acciones</th>
														</tr>														
													</thead>
													<tbody>
														<tr>
															<td class="text-center align-middle">1</td>
															<td class="text-center align-middle">28-3-2025</td>
															<td class="text-center align-middle">28-3-2025</td>
															<td class="text-center align-middle">Negocios</td>
															<td class="text-center align-middle">NEGOCIOS</td>
															<td class="text-center align-middle">VITERI CAMPOVERDE OSCAR
																ANDRES</td>
															<td class="text-center align-middle">Core I7 - 13Th</td>
															<td class="text-center align-middle">16GB</td>
															<td class="text-center align-middle">500GB</td>
															<td class="text-center align-middle">RANGYEN0002</td>
															<td class="text-center align-middle">5CD5031Q3X</td>
															<td class="text-center align-middle"></td>
															<td class="text-center align-middle">88:F4:DA:AD:FA:2F</td>
															<td class="text-center align-middle">Activo</td>
															<td class="text-center align-middle">
																<button type="button" class="btn btn-primary btn-sm"
																	title="Modificar">
																	<i class="fa fa-edit"></i>
																</button>
																<button type="button" class="btn btn-success btn-sm"
																	title="Generar PDF">
																	<i class="fa fa-file-pdf-o"></i>
																</button>
															</td>
														</tr>
														<tr>
															<td class="text-center align-middle">2</td>
															<td class="text-center align-middle">10-2-2025</td>
															<td class="text-center align-middle">7-2-2025</td>
															<td class="text-center align-middle">Administración</td>
															<td class="text-center align-middle">ADMINISTRACIÓN</td>
															<td class="text-center align-middle">TOALA AMADOR DAYSI
																MARIA</td>
															<td class="text-center align-middle">Core I7 - 13Th</td>
															<td class="text-center align-middle">16GB</td>
															<td class="text-center align-middle">500GB</td>
															<td class="text-center align-middle">RANGYEN0001</td>
															<td class="text-center align-middle">5CD4480LFQ</td>
															<td class="text-center align-middle"></td>
															<td class="text-center align-middle">E0:8F:4C:B6:9B:99</td>
															<td class="text-center align-middle">Activo</td>
															<td class="text-center align-middle">
																<button type="button" class="btn btn-primary btn-sm"
																	title="Modificar">
																	<i class="fa fa-edit"></i>
																</button>
																<button type="button" class="btn btn-success btn-sm"
																	title="Generar PDF">
																	<i class="fa fa-file-pdf-o"></i>
																</button>
															</td>
														</tr>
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
				<footer>
					<div class="pull-right">
						Copyright © 2025 PORTAL IT RANSA. All rights reserved.
					</div>
					<div class="clearfix"></div>
				</footer>
				<!-- /footer content -->

			</div>

			<!-- jQuery -->
			<script src="../../vendors/jquery/dist/jquery.min.js"></script>
			<!-- Bootstrap -->
			<script src="../../vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
			<!-- FastClick -->
			<script src="../../vendors/fastclick/lib/fastclick.js"></script>
			<!-- NProgress -->
			<script src="../../vendors/nprogress/nprogress.js"></script>
			<!-- Chart.js -->
			<script src="../../vendors/Chart.js/dist/Chart.min.js"></script>
			<!-- gauge.js -->
			<script src="../../vendors/gauge.js/dist/gauge.min.js"></script>
			<!-- Skycons -->
			<script src="../../vendors/skycons/skycons.js"></script>
			<!-- Flot -->
			<script src="../../vendors/Flot/jquery.flot.js"></script>
			<script src="../../vendors/Flot/jquery.flot.pie.js"></script>
			<script src="../../vendors/Flot/jquery.flot.time.js"></script>
			<script src="../../vendors/Flot/jquery.flot.stack.js"></script>
			<script src="../../vendors/Flot/jquery.flot.resize.js"></script>
			<!-- Flot plugins -->
			<script src="../../vendors/flot.orderbars/js/jquery.flot.orderBars.js"></script>
			<script src="../../vendors/flot-spline/js/jquery.flot.spline.min.js"></script>
			<script src="../../vendors/flot.curvedlines/curvedLines.js"></script>
			<!-- DateJS -->
			<script src="../../vendors/DateJS/build/date.js"></script>
			<!-- JQVMap -->
			<script src="../../vendors/jqvmap/dist/jquery.vmap.js"></script>
			<script src="../../vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>
			<script src="../../vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
			<!-- bootstrap-daterangepicker -->
			<script src="../../vendors/moment/min/moment.min.js"></script>
			<script src="../../vendors/bootstrap-daterangepicker/daterangepicker.js"></script>
			<!-- bootstrap-datetimepicker -->
			<script src="../../vendors/bootstrap-datetimepicker/build/js/bootstrap-datetimepicker.min.js"></script>
			<!-- Dropzone.js -->
			<script src="../../vendors/dropzone/dist/min/dropzone.min.js"></script>
			<!-- bootstrap-progressbar -->
			<script src="../../vendors/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
			<!-- iCheck -->
			<script src="../../vendors/iCheck/icheck.min.js"></script>
			<!-- bootstrap-wysiwyg -->
			<script src="../../vendors/bootstrap-wysiwyg/js/bootstrap-wysiwyg.min.js"></script>
			<script src="../../vendors/jquery.hotkeys/jquery.hotkeys.js"></script>
			<script src="../../vendors/google-code-prettify/src/prettify.js"></script>
			<!-- jQuery Tags Input -->
			<script src="../../vendors/jquery.tagsinput/src/jquery.tagsinput.js"></script>
			<!-- Switchery -->
			<script src="../../vendors/switchery/dist/switchery.min.js"></script>
			<!-- Select2 -->
			<script src="../../vendors/select2/dist/js/select2.full.min.js"></script>
			<!-- Parsley -->
			<script src="../../vendors/parsleyjs/dist/parsley.min.js"></script>
			<!-- Autosize -->
			<script src="../../vendors/autosize/dist/autosize.min.js"></script>
			<!-- jQuery autocomplete -->
			<script src="../../vendors/devbridge-autocomplete/dist/jquery.autocomplete.min.js"></script>
			<!-- starrr -->
			<script src="../../vendors/starrr/dist/starrr.js"></script>
			<!-- Custom Theme Scripts -->
			<script src="../../build/js/custom.min.js"></script>

			<!-- Datatables -->
			<script src="../../vendors/datatables.net/js/jquery.dataTables.min.js"></script>
			<script src="../../vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
			<script src="../../vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
			<script src="../../vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
			<script src="../../vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
			<script src="../../vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
			<script src="../../vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
			<script src="../../vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
			<script src="../../vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
			<script src="../../vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
			<script src="../../vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
			<script src="../../vendors/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
			<script src="../../vendors/jszip/dist/jszip.min.js"></script>
			<script src="../../vendors/pdfmake/build/pdfmake.min.js"></script>
			<script src="../../vendors/pdfmake/build/vfs_fonts.js"></script>
			<script>
				document.getElementById('menu_toggle').addEventListener('click', function () {
					var logo = document.querySelector('.site_title img');
					if (logo.classList.contains('small-logo')) {
						logo.classList.remove('small-logo');
					} else {
						logo.classList.add('small-logo');
					}
				});
			</script>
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
			<!-- Modal para nuevo registro -->
			<div class="modal fade" id="nuevoRegistroModal" tabindex="-1" role="dialog"
				aria-labelledby="nuevoRegistroModalLabel" aria-hidden="true">
				<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="nuevoRegistroModalLabel"><i class="fa fa-plus"></i> Nuevo
								Registro</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form id="nuevo-registro-form">
								<div class="row">
									<!-- Primera columna -->
									<div class="col-md-6">
										<div class="form-group">
											<label for="fecha-compra">Fecha de Compra<span
													style="color: red;">*</span></label>
											<input type="text" class="form-control has-feedback-left" id="single_cal1"
												placeholder="dd/mm/aaaa" aria-describedby="inputSuccess2Status" />
											<span id="inputSuccess2Status" class="sr-only">(success)</span>
										</div>
										<div class="form-group">
											<label for="costo-compra">Costo Compra<span
													style="color: red;">*</span></label>
											<input type="text" id="costo-compra" class="form-control"
												placeholder="Ingrese el valor $" required>
										</div>
										<div class="form-group">
											<label for="ceco">CECO<span style="color: red;">*</span></label>
											<select id="ceco" class="form-control select2" required>
												<option value="" disabled selected>Seleccione...</option>
												<option value="1">CECO 1</option>
												<option value="2">CECO 2</option>
											</select>
										</div>
										<div class="form-group">
											<label for="marca">Marca<span style="color: red;">*</span></label>
											<select id="marca" class="form-control" required>
												<option value="" disabled selected>Seleccione...</option>
												<option value="1">Marca 1</option>
												<option value="2">Marca 2</option>
											</select>
										</div>
										<div class="form-group">
											<label for="modelo">Modelo<span style="color: red;">*</span></label>
											<select id="modelo" class="form-control" required>
												<option value="" disabled selected>Seleccione...</option>
												<option value="1">Modelo 1</option>
												<option value="2">Modelo 2</option>
											</select>
										</div>
										<div class="form-group">
											<label for="serie">Serie<span style="color: red;">*</span></label>
											<input type="text" id="serie" class="form-control"
												placeholder="Ingrese SERIAL NUMBER" required>
										</div>
										<div class="form-group">
											<label for="hostname">Hostname<span style="color: red;">*</span></label>
											<input type="text" id="hostname" class="form-control"
												placeholder="Ingrese el Hostname" required>
										</div>
										<div class="form-group">
											<label for="sistema-operativo">Sistema Operativo</label>
											<select id="sistema-operativo" class="form-control">
												<option value="" disabled selected>Seleccione...</option>
												<option value="Windows 10">Windows 10</option>
												<option value="Windows 11">Windows 11</option>
											</select>
										</div>
										<div class="form-group">
											<label for="area">Área</label>
											<select id="area" class="form-control">
												<option value="" disabled selected>Seleccione...</option>
												<option value="1">Área 1</option>
												<option value="2">Área 2</option>
											</select>
										</div>
									</div>

									<!-- Segunda columna -->
									<div class="col-md-6">
										<div class="form-group">
											<label for="mac-wifi">MAC Wifi<span style="color: red;">*</span></label>
											<input type="text" id="mac-wifi" class="form-control"
												placeholder="Ingrese el # MAC" required>
										</div>
										<div class="form-group">
											<label for="mac-ethernet">MAC Ethernet<span style="color: red;">&nbsp;Solo
													Laptops*</span></label>
											<input type="text" id="mac-ethernet" class="form-control"
												placeholder="Ingrese el # MAC" required>
										</div>
										<div class="form-group">
											<label for="ram">RAM</label>
											<select id="ram" class="form-control">
												<option value="" disabled selected>Seleccione...</option>
												<option value="4GB">4GB</option>
												<option value="8GB">8GB</option>
												<option value="16GB">16GB</option>
											</select>
										</div>
										<div class="form-group">
											<label for="almacenamiento">Almacenamiento</label>
											<select id="almacenamiento" class="form-control">
												<option value="" disabled selected>Seleccione...</option>
												<option value="128GB">128GB</option>
												<option value="256GB">256GB</option>
												<option value="512GB">512GB</option>
											</select>
										</div>
										<div class="form-group">
											<label for="estado">Estado</label>
											<select id="estado" class="form-control" disabled>
												<option value="Activo" selected>Activo</option>
											</select>
										</div>
										<div class="form-group">
											<label for="departamento">Departamento | Cuenta</label>
											<select id="departamento" class="form-control select2">
												<option value="" disabled selected>Seleccione...</option>
												<option value="1">Departamento 1</option>
												<option value="2">Departamento 2</option>
											</select>
										</div>
										<div class="form-group">
											<label for="tipo-equipo">Tipo de Equipo</label>
											<select id="tipo-equipo" class="form-control">
												<option value="" disabled selected>Seleccione...</option>
												<option value="Laptop">Laptop</option>
												<option value="Desktop">Desktop</option>
											</select>
										</div>
										<div class="form-group">
											<label for="m-office">M.Office</label>
											<select id="m-office" class="form-control">
												<option value="" disabled selected>Seleccione...</option>
												<option value="Sí">Sí</option>
												<option value="No">No</option>
											</select>
										</div>
										<div class="form-group">
											<label for="correo-lic">Correo Lic.</label>
											<input type="text" id="correo-lic" class="form-control"
												placeholder="Ingrese el correo">
										</div>
									</div>
								</div>

								<!-- Firma -->
								<div class="form-group">
									<label for="signature-pad">Firma</label>
									<canvas id="signature-pad"
										style="border: 1px solid #ccc; width: 100%; height: 150px;"></canvas>
									<button type="button" id="clear-signature" class="btn btn-danger btn-sm"
										style="margin-top: 10px;">Limpiar Firma</button>
								</div>
							</form>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
							<button type="button" class="btn btn-primary">Registrar</button>
						</div>
					</div>
				</div>
			</div>
			<script>
				document.getElementById('update-password-btn').addEventListener('click', function () {
					const newPassword = document.getElementById('new-password').value;
					const repeatPassword = document.getElementById('repeat-password').value;

					if (newPassword === repeatPassword) {
						alert('Contraseña actualizada correctamente.');
						$('#changePasswordModal').modal('hide');
					} else {
						alert('Las contraseñas no coinciden. Por favor, inténtelo de nuevo.');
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
			<script>
				$(document).ready(function () {
					if ($.fn.DataTable.isDataTable('#datatable-buttons')) {
						$('#datatable-buttons').DataTable().destroy();
					}

					$('#datatable-buttons').DataTable({
						dom: '<"top"lfB>rt<"bottom"ip><"clear">',
						buttons: [
							{
								extend: 'copy',
								text: 'Copiar',
								className: 'btn btn-sm'
							},
							{
								extend: 'csv',
								text: 'CSV',
								className: 'btn btn-sm'
							},
							{
								extend: 'excel',
								text: 'Excel',
								className: 'btn btn-sm'
							},
							{
								extend: 'pdf',
								text: 'PDF',
								className: 'btn btn-sm'
							},
							{
								extend: 'print',
								text: 'Imprimir',
								className: 'btn btn-sm'
							}
						],
						language: {
							lengthMenu: "Mostrar _MENU_ registros",
							zeroRecords: "No se encontraron resultados",
							info: "Mostrando página _PAGE_ de _PAGES_",
							infoEmpty: "No hay registros disponibles",
							infoFiltered: "(filtrado de _MAX_ registros totales)",
							search: "Buscar:",
							paginate: {
								first: "Primero",
								last: "Último",
								next: "Siguiente",
								previous: "Anterior"
							},
						},
					});
				});
			</script>
			<script>
				$(document).ready(function () {
					// Inicializar Select2
					$('.select2').select2({
						width: '100%' // Asegura que los select2 tengan el mismo ancho que los inputs
					});

					// Inicializar el área de firma cuando el modal se muestre
					$('#nuevoRegistroModal').on('shown.bs.modal', function () {
						const canvas = document.getElementById('signature-pad');
						const ctx = canvas.getContext('2d');
						let isDrawing = false;

						// Ajustar el tamaño del canvas al contenedor
						canvas.width = canvas.offsetWidth;
						canvas.height = canvas.offsetHeight;

						// Eventos para dibujar en el canvas
						canvas.addEventListener('mousedown', (e) => {
							isDrawing = true;
							ctx.beginPath();
							ctx.moveTo(e.offsetX, e.offsetY);
						});

						canvas.addEventListener('mousemove', (e) => {
							if (isDrawing) {
								ctx.lineTo(e.offsetX, e.offsetY);
								ctx.stroke();
							}
						});

						canvas.addEventListener('mouseup', () => {
							isDrawing = false;
						});

						canvas.addEventListener('mouseout', () => {
							isDrawing = false;
						});

						// Botón para limpiar la firma
						document.getElementById('clear-signature').addEventListener('click', () => {
							ctx.clearRect(0, 0, canvas.width, canvas.height);
						});
					});
				});
			</script>
</body>

</html>