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
									<h2><i class="fa fa-tablet"></i>&nbsp;Celulares</h2>
									<div class="clearfix"></div>
								</div>
								<div class="x_content">
								
								<div class="form-group mb-2 text-center">
								<label for="filtroPaisSelect"><b>Filtrar por país:</b></label>
								<select id="filtroPaisSelect" class="form-control" style="width:auto; display:inline-block;">
									<option value="">Todos</option>
									<!-- Opciones dinámicas con banderas -->
								</select>
								<span id="filtroPaisFlag" style="vertical-align:middle; margin-left:8px;"></span>
							</div>
							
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
												<a type="button" class="btn btn-primary btn-sm" href="celularesexcel.php"
													style="margin-right: 10px; white-space: nowrap;">
													<i class="fa fa-download" style="margin-right: 5px;"></i> Descargar
													Data
</a>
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
												<table id="table_clientes"
													class="table table-striped table-bordered table-responsive"
													style="width: 100%; table-layout: fixed;">
													<thead>
														<tr>
															<th style="width: 5%;">#</th>
															<th style="width: 8%;">Fecha Registro</th>
															<th style="width: 8%;">Fecha Compra</th>
															<th style="width: 8%;">Área</th>
															<th style="width: 8%;">Departamento</th>
															<th style="width: 12%;">Responsable</th>
															<th style="width: 8%;">Serial</th>
															<th style="width: 8%;">MAC Wifi</th>
															<th style="width: 8%;">Línea</th>
															<th style="width: 8%;">Estado Línea</th>
															<th style="width: 8%;">Estado Celular</th>
															<th style="width: 8%;">País</th>
															<th style="width: 11%;">Acciones</th>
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
<script src="../funciones.js"></script>
  <script src="./js/celulares.js"></script>
<script src="js/manual.js"></script>

  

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
								  <div class="form-row">
                                <div class="form-group col-md-12">
                                    <div class="p-2 border border-success rounded" style="background-color: #e6ffe6;">
                                        <label><b>País</b></label>
                                        <div id="paises-select" class="d-flex align-items-center">
                                            <input type="hidden" name="pais" id="pais" value="">
                                            </div>
                                        <small class="form-text text-muted">Seleccione el país correspondiente siempre.</small>
                                    </div>
                                </div>
                             
                            </div>
								<div class="row">
									<!-- Primera columna -->
									<div class="col-md-6">
										<div class="form-group">
											<label for="fecha-compra">Fecha de Compra<span
													style="color: red;">*</span></label>
											<input type="date" class="form-control has-feedback-left" id="fecha_lap"
												placeholder="dd/mm/aaaa" aria-describedby="inputSuccess2Status"
												value="<?php echo  date('Y-m-d');?>"  >
										
										</div>
										<div class="form-group">
											<label for="costo-compra">Costo Compra<span
													style="color: red;">*</span></label>
											<input type="text" id="valor_lap" class="form-control" placeholder="Ingrese el valor $" required>
										</div>


										<div class="form-group">
											<label for="ceco">CECO<span style="color: red;">*</span></label>
											<select id="ceco_lap" class="form-control select2" required>
											</select>
										</div>
										<div class="form-group">
											<label for="marca">Marca<span style="color: red;">*</span></label>
											<select id="txt_marcalap" class="form-control select2"  onchange="cargarmodelo(this.value)" required>
												
											</select>
										</div>
										<div class="form-group">
											<label for="modelo">Modelo<span style="color: red;">*</span></label>
											<select id="txt_modelolap" class="form-control select2" required  >
											</select>
										</div>
										<div class="form-group">
											<label for="serie">Serie<span style="color: red;">*</span></label>
											<input type="text" id="serie_lap" class="form-control" placeholder="Ingrese SERIAL NUMBER" required>
										</div>

												
										<div class="form-group">
											<label for="area">Línea Celular</label>
											<select  id="linea" name="linea"  class="form-control select2">
											</select>
										</div>


										
										<div class="form-group">
											<label for="area">Responsable</label>
											<select  id="txt_responsable_lap" name="txt_responsable_lap"  class="form-control select2">
											</select>
										</div>

											
										<div class="form-group">
											<label for="area">Motivo de cambio</label>
											<select  id="motivocambio" name="motivocambio"  class="form-control">
												<option value="">--Seleccione una opción--</option>
												<option>Cese</option>
												<option>Daño</option>
												<option>Mejora</option>
											</select>
										</div>

										
									</div>

									<!-- Segunda columna -->
									<div class="col-md-6">
										<div class="form-group">
											<label for="mac-wifi">MAC Wifi<span style="color: red;">*</span></label>
											<input type="text" id="macwifi_lap" class="form-control" placeholder="Ingrese el # MAC" required>
										</div>
										<div class="form-group">
											<label for="imei">IMEI<span style="color: red;">*</span></label>
											<input type="text" id="imei" class="form-control" placeholder="Ingrese el IMEI" required>
										</div>
										<div class="form-group">
											<label for="ram">RAM</label>
											<select id="txt_ramlaptop" class="form-control">
											<option>2GB</option>
        <option>3GB</option>
        <option>4GB</option>
            <option>6GB</option>
            <option>8GB</option>
            <option>10GB</option>
            <option>12GB</option>
            <option>14GB</option>
            <option>16GB</option>
            <option>24GB</option>
            <option>32GB</option>
            <option>48GB</option>
											</select>
										</div>
										<div class="form-group">
											<label for="almacenamiento">Almacenamiento</label>
											<select id="txt_almlap" class="form-control">
											<option>64GB</option>
        <option>128GB</option>
        <option>256GB</option>
        <option>512GB</option>
											</select>
										</div>



											<div class="form-group">
											<label for="empresa-propietaria">Empresa Propietaria</label>
											<select id="empresaprop" class="form-control"> 
											</select>
										</div>
										<div class="form-group">
											<label for="contrato-renting">Contrato/Renting</label>
											<select id="txt_contratorenting" onchange="mostrarcontratorenting(this.value)" class="form-control">
											<option value="">--Seleccionar--</option>
       <option>No</option>
       <option>Sí</option>
											</select>
										</div>


										<div id="ocultarrenting" style="display: none;">
										<div class="form-group">
											<label for="ip">Fecha Inicio</label>
											<input type="date" id="fecha_iniciocontrato" class="form-control"
												 required>
										</div>

										<div class="form-group">
											<label for="ip">Fecha Fin</label>
											<input type="date" id="fecha_fincontrato" class="form-control"
											required>
										</div>
										</div>

										<div class="form-group">
											<label for="estado">Estado</label>
											<select class="form-control"  id="estado" name="estado"  readonly>
											<option>Activo</option>
<option>Backup</option>
<option>Baja</option>
<option>Robado</option>
<option>Vendido</option>
											</select>
										</div>
										<div class="form-group">
											<label for="departamento">Departamento | Cuenta</label>
											<select id="dptocuenta"  name="dptocuenta" class="form-control select2">
											</select>
										</div>

										<div class="form-group">
											<label for="area">Área</label>
											<select  id="txt_area" name="txt_area"  class="form-control">
											</select>
										</div>


									
								

									</div>
								</div>
								<input type="hidden" class="form-control" id="id_equipo_lap"  />

								<!-- Firma
								<div class="form-group">
									<label for="signature-pad">Firma</label>
									<canvas id="signature-pad"
										style="border: 1px solid #ccc; width: 100%; height: 150px;"></canvas>
									<button type="button" id="clear-signature" class="btn btn-danger btn-sm"
										style="margin-top: 10px;">Limpiar Firma</button>
								</div>
 -->
									<div class="col-md-6">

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
									</div>


									
									<div class="col-md-6">
<div class="form-group">
											<label for="imei">Observaciones</label>
											<textarea type="text" rows="8" id="observaciones" class="form-control"></textarea>
										</div>
									</div>

							</form>

									<div class="col-md-6">
							
							<div class="form-group">
							<div class="form-group" id="addimagenultima">
							</div>
						</div>
						</div>

            
						<input type="file" class="form-control-file upload-input" id="archivo0" name="file-upload0[]"  multiple  onchange="enviardata(0)" >
                               <div class="preview-area0" id="preview-area0"></div>




						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
							<button type="button"  id="btn_save_laptop"  class="btn btn-primary">Registrar</button>
							<button type="button"  id="btn_editar_laptop"  
							style="color:white;background-color:#009A3F;display:none" class="btn btn-primary">Editar</button>
						
						</div>
					</div>
				</div>
			</div>
			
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
					$('.select2').select2({
						width: '100%' , // Asegura que los select2 tengan el mismo ancho que los inputs
						dropdownParent: $('#nuevoRegistroModal') 
					});
					$('#nuevoRegistroModal').on('shown.bs.modal', function () {
						const canvas = document.getElementById('signature-pad');
						const ctx = canvas.getContext('2d');
						let isDrawing = false;
						canvas.width = canvas.offsetWidth;
						canvas.height = canvas.offsetHeight;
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
						document.getElementById('clear-signature').addEventListener('click', () => {
							ctx.clearRect(0, 0, canvas.width, canvas.height);
						});
					});
				});


				$(document).ready(function () {
    // Inicializar Select2
    $('.select2').select2({
        width: '100%', // Asegura que los select2 tengan el mismo ancho que los inputs
		dropdownParent: $('#nuevoRegistroModal .modal-body') 
	});
});


$(document).ready(function() {
    $("#filtroPaisSelect").change(function() {
        var selectedValue = $(this).val(); // Obtener el valor seleccionado
        // Mostrar todas las filas primero
        $("#table_clientes tbody tr").show();

        // Si se selecciona un valor diferente de la opción por defecto
        if (selectedValue) {
            // Filtrar las filas
            $.each($("#table_clientes tbody tr"), function() {
                // Comprobar si el atributo title del elemento de la columna "País" coincide con el valor seleccionado
                var paisTitle = $(this).find("td:nth-child(12) img").attr("title"); // Obtener el atributo title del país
				//FILA 12, VA DESDE EL NUMERO 1+++
          /*   alert(paisTitle);
             alert(selectedValue);*/
			    if (paisTitle !== selectedValue) {
                    $(this).hide(); // Ocultar la fila si no coincide
                }
            });
        }
    });
});


			</script>
</body>

</html>

<script src="../../firma/script.js"></script>
