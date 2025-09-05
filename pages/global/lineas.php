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
									<h2><i class="fa fa-phone"></i>Líneas Celulares</h2>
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
													  <div class="form-group col-md-12">
                                    <div class="p-2 border border-success rounded" style="background-color: #e6ffe6;">
                                        <label><b>País</b></label>
                                        <div id="paises-select" class="d-flex align-items-center">
                                            <input type="hidden" name="pais" id="pais" value="">
                                            </div>
                                        <small class="form-text text-muted">Seleccione el país correspondiente siempre.</small>
                                    </div>
                                </div>
                             
								
								<div class="form-group row">
															<label for="area"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Fecha de Compra<span
																	style="color: red;">*</span></label>
															<div class="col-md-9 col-sm-9">
																<input type="date" value="<?php echo  date('Y-m-d');?>"
																	class="form-control has-feedback-left"
																	id="fecha_lap" placeholder="dd/mm/aaaa"
																	aria-describedby="inputSuccess2Status" />
																<span
																	class="fa fa-calendar-o form-control-feedback left"
																	aria-hidden="true"></span>
																<span id="inputSuccess2Status"
																	class="sr-only">(success)</span>
															</div>
														</div>
														<div class="form-group row">
															<label for="area"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Línea<span
																	style="color: red;">*</span></label>
															<div class="col-md-9 col-sm-9">
																<input type="text" id="linea" class="form-control"
																	placeholder="" required />
															</div>
														</div>
														<div class="form-group row">
															<label for="plan"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Plan</label>
															<div class="col-md-9 col-sm-9">
																<select id="plan" class="form-control" required>
                        <option >EMPRESA SIN LIMITE 15</option>
                        <option >EMPRESA SIN LIMITE 25</option>
                        <option >EMPRESA SIN LIMITE 35</option>
                        <option >BOLSA CORPORACIONES LTE FF0</option>
                        <option >BOLSA CORPORACIONES LTE FF25</option>
                        <option >BOLSA CORPORACIONES LTE FF50</option>
						

																</select>
															</div>
														</div>
														<div class="form-group row">
															<label for="ceco"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">CECO</label>
															<div class="col-md-9 col-sm-9">
																<select id="ceco_lap" class="form-control select2" required>
																	
																</select>
															</div>
														</div>
														<div class="form-group row">
															<label for="empresa"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Empresa</label>
															<div class="col-md-9 col-sm-9">
																<select id="empresa" class="form-control" required>
																<option>LOGIRAN</option>
																<option>TRANSPENAC</option>
																<option>RANSA</option>
																</select>
															</div>
														</div>
														<div class="form-group row">
															<label for="ciudad"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Ciudad</label>
															<div class="col-md-9 col-sm-9">
																<select id="ciudad" class="form-control" required>
																<option >Guayaquil</option>
<option >Quito</option>
<option >Manta</option>
<option >Machala</option>
<option >Milagro</option>
<option >Babahoyo</option>
<option >La Paz</option>
<option >Santa Cruz</option>
<option >Cochabamba</option>
																</select>
															</div>
														</div>
														<div class="form-group row">
															<label for="estado"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Estado</label>
															<div class="col-md-9 col-sm-9">
																<select id="txt_estado" class="form-control" required>															
																	<option>Activo</option>
																	<option>Baja</option>
																</select>
															</div>
														</div>

															<div class="form-group row">
															<label for="estado"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">Operadora</label>
															<div class="col-md-9 col-sm-9">
																<input type="text" id="operadora" class="form-control" required>															
															</div>
														</div>
															<div class="form-group row">
															<label for="estado"
																class="col-form-label col-md-3 col-sm-3 label-align"
																style="text-align: left">ADDON </label>
															<div class="col-md-9 col-sm-9">
																<input type="text" id="addon" class="form-control" required>															
															</div>
														</div>

														<div class="form-group row" >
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
													<h2>Consulta</h2>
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
							
							<div class="card-box table-responsive">
														<div class="col-md-5 col-sm-5"
															style="display: flex; justify-content: flex-start; align-items: center;">
															<a type="button" class="btn btn-primary btn-sm"  href="lineasexcel.php" 
																style="margin-right: 10px; white-space: nowrap;">
																<i class="fa fa-download"
																	style="margin-right: 5px;"></i> Descargar Data
</a>
														</div>
														<table id="table_clientes"
															class="table table-striped table-bordered"
															style="width:100%">
															<thead>
																<tr>
																	<th class="text-center align-middle">#</th>
																	<th class="text-center align-middle">Línea</th>
																	<th class="text-center align-middle">Plan</th>
																	<th class="text-center align-middle">CECO</th>
																	<th class="text-center align-middle">Empresa</th>
																	<th class="text-center align-middle">Ciudad</th>
																	<th class="text-center align-middle">Estado</th>
																	<th class="text-center align-middle">Operadora</th>
																	<th class="text-center align-middle">ADDON</th>
																	<th class="text-center align-middle">País</th>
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
  <script src="./js/lineas.js"></script>
<script src="js/manual.js"></script>

		<script>
			$(document).ready(function () {
				$('#ceco').select2({
					placeholder: "Busca o selecciona una opción",
					allowClear: true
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
                var paisTitle = $(this).find("td:nth-child(8) img").attr("title"); // Obtener el atributo title del país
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