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
									<h2>Solicitudes por Autorizar
									</h2>
									<div class="clearfix"></div>
								</div>
								<div class="x_content">

							
									<div class="row">
										<div class="col-sm-12">
											<div class="card-box table-responsive">
												<table id="table_clientes" class="table table-striped table-bordered"
													style="width:100%">
													<thead>
														<tr>
														<th>ID Solicitud</th>
														<th>Fecha Creación</th>
														<th>Nombre Solicitante</th>
        <th>Título</th>
        <th>Descripción</th>
        <th>Prioridad</th>
        <th>Justificación</th>
        <th>Nombre Aprobador</th>
        <th>Estado</th>
        <th>Etapa</th>
        <th>Valor</th>
        <th>Proveedor</th>
        <th>Cotización</th>
        <th>Acciones</th>
														</tr>
													</thead>
													<tbody>
													<?php
								$url = 'https://ranecu.com/api-mysql/api-mysql.php/consulta/get?xb=1xransa';
								$content = file_get_contents($url);
								/*eval('?>' . $content); // Ten cuidado con eval, es riesgoso
								*/
								$dataArray = json_decode($content, true);

	$etapa='Por Autorizar';							
foreach ($dataArray as $row) {
	if($row['estado_sol']=='Espera de OC' or $row['estado_sol']=='Pendiente GG'){
		$row['estado_sol']='Aprobada';
	}
	$adjunto = str_replace('../','https://ranecu.com/caronet/',$row['adjunto']);
	
    echo '<tr>';
    echo '<td>' . htmlspecialchars($row['id_sol']) . '</td>';
    echo '<td>' . htmlspecialchars($row['fech_crea_sol']) . '</td>';
    echo '<td>' . htmlspecialchars($row['solicitante']) . '</td>';
    echo '<td>' . htmlspecialchars($row['title_sol']) . '</td>';
    echo '<td>' . htmlspecialchars($row['descr_sol']) . '</td>';
    echo '<td>' . htmlspecialchars($row['priori_sol']) . '</td>';
    echo '<td>' . htmlspecialchars($row['justi_sol']) . '</td>';
    echo '<td>' . htmlspecialchars($row['aprobador']) . '</td>';
    echo '<td>' . htmlspecialchars($row['estado_sol']) . '</td>';
    echo '<td>' . htmlspecialchars($etapa) . '</td>';
    echo '<td>' . htmlspecialchars($row['valor'] ?? 'N/A') . '</td>'; // Manejo de null
    echo '<td>' . htmlspecialchars($row['proveedor'] ?? 'N/A') . '</td>'; // Manejo de null
    echo '<td><a href="' . htmlspecialchars($adjunto) . '" target="_blank"> Ver adjunto</a></td>';
	$urlaenviar='https://ranecu.com/api-mysql/api-mysql.php/consulta/put?xb=1xransa&id_sol='.$row['id_sol'];
	$urlaenviar2='https://ranecu.com/api-mysql/api-mysql.php/consulta/post?xb=1xransa&id_sol='.$row['id_sol'];
    echo '<td>
		<div class="input-group w-100">
									<span class="input-group-btn d-flex flex-wrap justify-content-end w-100">
										<a  onclick="refreshPage() " type="button" href="'.$urlaenviar.'" target="_blank"
											class="btn btn-secondary btn-sm px-3 py-2 fs-7 ms-2 rounded-pill"
											style="font-size: 11px !important; min-width: 120px; background-color: #009A3F; color: white;">
											<i class="fa fa-check"></i> Aprobar</a>

										<a  onclick="refreshPage() " type="button" href="'.$urlaenviar2.'" target="_blank"
											class="btn btn-default btn-sm px-3 py-2 fs-7 ms-2 rounded-pill"
											style="font-size: 11px !important; min-width: 120px; background-color: #F39200; color: white;">
											<i class="fa fa-ban"></i> Rechazar</a>
									</span>
								</div></td>';
    echo '</tr>';
}
								?>
														<!-- Agrega más filas según sea necesario -->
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
				<!-- /page content -->

				<?php 
			include 'footerh.php';
			?>

		<script>
			document.getElementById('menu_toggle').addEventListener('click', function () {
				var logo = document.querySelector('.site_title img');
				if (logo.classList.contains('small-logo')) {
					logo.classList.remove('small-logo');
				} else {
					logo.classList.add('small-logo');
				}
			});


			
			const table = $('#table_clientes').DataTable({
    dom: 'Bfrtip',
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
    "order": [[0, 'desc']],
    scrollY: '800px', // Ajusta la altura de la tabla
    scrollCollapse: true, // Permite que la tabla colapse si hay menos filas
});


function refreshPage() {
            setTimeout(function() {
                location.reload(); // Refresca la página
            }, 5000); // 5000 milisegundos = 5 segundos
        }


		</script>
		<!-- Modal para cambiar contraseña -->
		 <?php include 'modales.php'; ?>
</body>

</html>



<script src="../funciones.js"></script>
  <script src="./js/solicitudes_autorizar.js"></script>