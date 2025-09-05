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
									<h2><i class="fa fa-print"></i>&nbsp;Impresoras</h2>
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
												<a type="button" class="btn btn-primary btn-sm" href="impresorasexcel.php"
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
															<th style="width: 12%;">Empresa</th>
															<th style="width: 8%;">Serial</th>
															<th style="width: 8%;">MAC Ethernet</th>
															<th style="width: 8%;">IP</th>
															<th style="width: 8%;">Estado</th>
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
			
					<!-- footer content -->
					<?php 
			include 'footer2h.php';
			?>
<script src="../funciones.js"></script>
  <script src="./js/impresoras.js"></script>
<script src="js/manual.js"></script>

			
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
											value="<?php echo  date('Y-m-d');?>"	placeholder="dd/mm/aaaa" aria-describedby="inputSuccess2Status" />
										</div>
										<div class="form-group">
											<label for="costo-compra">Costo Compra<span
													style="color: red;">*</span></label>
											<input type="text" id="valor_lap" class="form-control"
												placeholder="Ingrese el valor $" required>
												<input type="hidden" id="id_equipo_lap" value="">
										</div>
										<div class="form-group">
											<label for="ceco">CECO<span style="color: red;">*</span></label>
											<select id="ceco_lap" class="form-control select2" required>
											</select>
										</div>
										<div class="form-group">
											<label for="marca">Marca<span style="color: red;">*</span></label>
											<select id="txt_marcalap" onchange="cargarmodelo(this.value)" class="form-control" required> 
											</select>
										</div>
										<div class="form-group">
											<label for="modelo">Modelo<span style="color: red;">*</span></label>
											<select id="txt_modelolap" class="form-control" required> 
											</select>
										</div>
										<div class="form-group">
											<label for="serie">Serie<span style="color: red;">*</span></label>
											<input type="text" id="serie_lap" class="form-control"
												placeholder="Ingrese SERIAL NUMBER" required>
										</div>




										<div class="form-group">
											<label for="area">Área</label>
											<select id="txt_area" class="form-control"> 
											</select>
										</div>
										<div class="form-group">
											<label for="departamento">Departamento | Cuenta</label>
											<select id="dptocuenta" class="form-control select2">
											
											</select>
										</div>


										<div class="form-group">
											<label for="area">Sede</label>
											<select  id="sede" name="sede"  class="form-control">
												<option value="">--Seleccione una opción--</option>
												<option>ILLAMPU</option>
												<option>ILLIMANI</option>
												<option>TOBOROCHI</option>
												<option>TUNARI</option>
											</select>
										</div>

										<div class="form-group">
											<label for="area">Característica</label>
											<select  id="caracters" name="caracters"  class="form-control">
												<option value="">--Seleccione una opción--</option>
												<option>Multifuncional</option>
												<option>Impresión</option>
											</select>
										</div>
									</div>

									<!-- Segunda columna -->
									<div class="col-md-6">
										<div class="form-group">
											<label for="mac-ethernet">MAC Ethernet<span style="color: red;">*</span></label>
											<input type="text" id="macwifi_lap" class="form-control"
												placeholder="Ingrese el # MAC" required>
										</div>
										<div class="form-group">
											<label for="tipo_imp">Tipo de Impresión</label>
											<select id="tipoimpresion" class="form-control">
											<option>ETIQUETA</option>
            <option>LASER</option>
            <option>TINTA</option>
											</select>
										</div>
										<div class="form-group">
											<label for="ip">IP<span style="color: red;">*</span></label>
											<input type="text" id="numip" class="form-control"
												placeholder="Ingrese la dirección IP" required>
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
											<label for="supervisor">Estado</label>
											<select id="estado" class="form-control" disabled>
											<option>Activo</option>
<option>Backup</option>
<option>Baja</option>
<option>Robado</option>
<option>Vendido</option>
											</select>
										</div>
										<div class="form-group">
											<label for="responsable">Responsable</label>
											<select id="txt_responsable_lap" class="form-control select2">
												 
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

										<div class="form-group">
											<label for="area">Tipo de conexión</label>
											<select  id="tipocon" name="tipocon"  class="form-control">
												<option value="">--Seleccione una opción--</option>
												<option>USB</option>
												<option>WIFI</option>
												<option>ETHERNET</option>
												<option>PORTABLE</option>
											</select>
										</div>

										

									</div>
								</div>

								<!-- Firma -->		
								 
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
											<textarea type="text" rows="6" id="observaciones" class="form-control"></textarea>
										</div>
									</div>



							</form>

							
							<div class="form-group">
							<div class="form-group" id="addimagenultima">
							</div>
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
	
						<script>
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
