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
									<h2><i class="fa fa-laptop"></i>&nbsp;Laptops</h2>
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
												<button type="button" class="btn btn-success btn-sm" id="nuevoregistro"
													style="margin-right: 10px; white-space: nowrap;" data-toggle="modal"
													data-target="#nuevoRegistroModal">
													<i class="fa fa-plus" style="margin-right: 5px;"></i> Nuevo Registro
												</button>
												<a type="button" class="btn btn-primary btn-sm" href="laptopsexcel.php"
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
															<th style="width: 8%;">País</th>
															<th style="width: 8%;">Estado</th>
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
			

		

			<!-- Modal para nuevo registro -->
			<div class="modal fade" id="nuevoRegistroModal" role="dialog"
				aria-labelledby="nuevoRegistroModalLabel" aria-hidden="true">
				<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title"  id="addtitulo"><i class="fa fa-plus"></i> Nuevo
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
											<input type="date" class="form-control has-feedback-left" 
											id="fecha_lap" name="fecha"  value="<?php echo  date('Y-m-d');?>" 
												placeholder="dd/mm/aaaa" aria-describedby="inputSuccess2Status" />
										</div>
										<div class="form-group">
											<label for="costo-compra">Costo Compra<span
													style="color: red;">*</span></label>
											<input type="text"  id="valor_lap"  class="form-control"
												placeholder="Ingrese el valor $" required>
										</div>
										<div class="form-group">
											<label for="ceco">CECO<span style="color: red;">*</span></label>
											<select  id="ceco_lap" name="ceco_lap" class="form-control select2" required>
											</select>
										</div>

										<div class="form-group">
											<label for="ceco">Procesador<span style="color: red;">*</span></label>
											<select  id="txt_procesadorlaptop" name="txt_procesadorlaptop" class="form-control" required>
											<option>NA</option>
											<option>Core I3</option>
            <option>Core I5</option>
            <option>Core I7</option>
            <option>Core I9</option>
            <option>Dual Core</option>
            <option>INTEL PENTIUM B950</option>
            <option>Pentium G440</option>
            <option>Pentium G630</option>
            <option>Pentium R</option>
		</select>
										</div>

										<div class="form-group">
											<label for="marca">Marca<span style="color: red;">*</span></label>
											<select  id="txt_marcalap" onchange="cargarmodelo(this.value)"  class="form-control" required>
												<option value="" disabled selected>Seleccione...</option>
												<option value="1">Marca 1</option>
												<option value="2">Marca 2</option>
											</select>
										</div>
										<div class="form-group">
											<label for="modelo">Modelo<span style="color: red;">*</span></label>
											<select  id="txt_modelolap"  class="form-control" required>
											</select>
										</div>
										<div class="form-group">
											<label for="serie">Serie<span style="color: red;">*</span></label>
											<input type="text"  id="serie_lap"   class="form-control"
												placeholder="Ingrese SERIAL NUMBER" required>
										</div>
										<div class="form-group">
											<label for="hostname">Hostname<span style="color: red;">*</span></label>
											<input type="text" id="hostname" class="form-control"
												placeholder="Ingrese el Hostname" required>
										</div>
										<div class="form-group">
											<label for="sistema-operativo">Sistema Operativo</label>
											<select id="solaptop" class="form-control">
											<option>Windows 11</option>
											<option>Windows 10</option>
											<option>Windows 7 32 Bits</option>
											<option>Windows 7 64 Bits</option>
											</select>
										</div>
										<div class="form-group">
											<label for="area">Área</label>
											<select  id="txt_area" name="txt_area"  class="form-control">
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

										<input type="hidden" class="form-control" id="id_equipo_lap"  />

									</div>

									<!-- Segunda columna -->
									<div class="col-md-6">
										<div class="form-group">
											<label for="mac-wifi">MAC Wifi<span style="color: red;">*</span></label>
											<input type="text"  id="macwifi_lap"  class="form-control"
												placeholder="Ingrese el # MAC" required>
										</div>
										<div class="form-group">
											<label for="mac-ethernet">MAC Ethernet<span style="color: red;">&nbsp;Solo
													Laptops*</span></label>
											<input type="text"  id="maceth_lap"  class="form-control"
												placeholder="Ingrese el # MAC" required>
										</div>
										<div class="form-group">
											<label for="ram">RAM</label>
											<select id="txt_ramlaptop" class="form-control">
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
											<label for="ram">Generación</label>
											<select id="txt_genelap" class="form-control">
											<option>0</option>
											<option>1</option>
        <option>2</option>
        <option>3</option>
        <option>4</option>
        <option>5</option>
        <option>6</option>
        <option>7</option>
        <option>8</option>
        <option>9</option>
        <option>10</option>
        <option>11</option>
            <option>12</option>
            <option>13</option>
            <option>14</option>
		</select>
										</div>
										<div class="form-group">
											<label for="almacenamiento">Almacenamiento</label>
											<select id="txt_almlap" class="form-control">
											<option>1GB</option>
											<option>240GB</option>
            <option>324GB</option>
            <option>480GB</option>
            <option>500GB</option>
            <option>700GB</option>
            <option>800GB</option>
            <option>1TB</option>
            <option>1,5TB</option>
            <option>2TB</option>
            <option>3TB</option>
            <option>7TB</option>
            <option>500TB</option>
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
											<select id="estado" class="form-control" readonly>
											<option>Activo</option>
<option>Backup</option>
<option>Baja</option>
<option>Robado</option>
<option>Vendido</option>		
<option>Activo/BackLevel</option>		
									</select>
										</div>


										<div class="form-group">
											<label for="departamento">Departamento | Cuenta</label>
											<select  id="dptocuenta" name="dptocuenta" class="form-control select2">
											</select>
										</div>
										<div class="form-group">
											<label for="tipo-equipo">Tipo de Equipo</label>
											<select id="tipoequipo" class="form-control">
												<option>Laptop</option>
												<option>Desktop</option>
												<option>All in One</option>
											</select>
										</div>
										<div class="form-group">
											<label for="m-office">M.Office</label>
											<select id="office" class="form-control">
												<option>Licenciado</option>
												<option>Crackeado</option>
											</select>
										</div>
										<div class="form-group">
											<label for="correo-lic">Correo Lic.</label>
											<input type="text" id="correolic" class="form-control"
												placeholder="Ingrese el correo">
										</div>

										<div class="form-group">
											<label for="correo-lic">Windows</label>
											<select id="windows" class="form-control">
												<option>Licenciado</option>
												<option>Crackeado</option>
											</select>
										</div>

									</div>
								</div>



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

							<div class="form-group">
							<div class="form-group" id="addimagenultima">
							</div>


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
	
			<?php 
			include 'footer2h.php';
			?>

<script src="../funciones.js"></script>
  <script src="./js/laptops.js"></script>
<script>
	const USER_TYPE = <?php echo json_encode($_SESSION['tipo_usuario']); ?>;
</script>
<script src="js/manual.js"></script>
  
			<script>
$(document).ready(function () {
					// Inicializar Select2
					$('.select2').select2({
						width: '100%', // Asegura que los select2 tengan el mismo ancho que los inputs
				        dropdownParent: $('#nuevoRegistroModal .modal-body') 
	});
				});
				
				/*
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
			*/
			</script>
</body>

</html>

  
<script src="../../firma/script.js"></script>


<script>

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
                var paisTitle = $(this).find("td:nth-child(14) img").attr("title"); // Obtener el atributo title del país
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
