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
									<h2><i class="fa fa-file"></i>&nbsp;N&oacute;mina</h2>
									<div class="clearfix"></div>
								</div>
								<div class="x_content">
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
												<a type="button" class="btn btn-primary btn-sm"
												href="plantilla.xlsx"  style="margin-right: 10px; white-space: nowrap;">
													<i class="fa fa-download" style="margin-right: 5px;"></i> Descargar
													Plantilla
</a>
												<button type="button" class="btn btn-secondary btn-sm" id="btn-importar"
													style="margin-right: 10px; white-space: nowrap;" data-toggle="modal"
													data-target="#importarModal">
													<i class="fa fa-upload" style="margin-right: 5px;"></i> Importar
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
												<table id="table_clientes"
													class="table table-striped table-bordered table-responsive"
													style="width: 100%; table-layout: fixed;">
													<thead>
														<tr>
															<th style="width: 5%;">#</th>
															<th style="width: 7%;">N° Pers.</th>
															<th style="width: 10%;">División</th>
															<th style="width: 7%;">Ciudad</th>
															<th style="width: 7%;">Posición</th>
															<th style="width: 12%;">Cargo</th>
															<th style="width: 12%;">CCosto</th>
															<th style="width: 10%;">Descripción CC</th>
															<th style="width: 10%;">Nombre</th>
															<th style="width: 10%;">Cédula</th>
															<th style="width: 7%;">Estado</th>
															<th style="width: 7%;">Acciones</th>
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
  <script src="./js/nomina.js"></script>

			<!-- Modal para nuevo registro -->
			<div class="modal fade" id="nuevoRegistroModal" tabindex="-1" role="dialog"
				aria-labelledby="nuevoRegistroModalLabel" aria-hidden="true">
				<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="nuevoRegistroModalLabel"><i class="fa fa-plus"></i> Nueva
								Nómina</h5>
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
											<label for="fecha-compra">Fecha de Alta<span
													style="color: red;">*</span></label>
											<input type="date" class="form-control has-feedback-left" id="fecha_lap"
												placeholder="dd/mm/aaaa" aria-describedby="inputSuccess2Status"
												value="<?php echo  date('Y-m-d');?>" />
											<span id="inputSuccess2Status" class="sr-only">(success)</span>
										</div>
										<div class="form-group">
											<label for="cedula">Cédula<span style="color: red;">*</span></label>
											<input type="text" id="cedula" class="form-control"
												placeholder="Ingrese la c&eacute;dula" required>
										</div>
										<div class="form-group">
											<label for="nombres">Nombres<span style="color: red;">*</span></label>
											<input type="text" id="nombre" class="form-control"
												placeholder="Ingrese el nombre" required>
										</div>
										<div class="form-group">
											<label for="division">División<span
													style="color: red;">*</span></label>
											<select id="division" class="form-control" required>
											<option>LOGIRAN</option>
											<option>TRANSPENAC</option>
											<option>RANSA</option>
											</select>
										</div>
										<input type="hidden" name="id_equipo_lap" id="id_equipo_lap">
										<div class="form-group">
											<label for="area">Subdivisión<span
													style="color: red;">*</span></label>
											<select id="subdivision" class="form-control">
											<option>Guayaquil</option>
                      <option>Quito</option>
                      <option>Machala</option>
                      <option>Manta</option>
                      <option>Milagro</option>
                      <option>Babahoyo</option>
                      <option>SANTA CRUZ</option>
                      <option>LA PAZ</option>
                      <option>COCHABAMBA</option>
											</select>
										</div>
									</div>

									<!-- Segunda columna -->
									<div class="col-md-6">
										<div class="form-group">
											<label for="posicion">Posición</label>
											<input type="text" id="posicion" class="form-control"
												placeholder="Ingrese el número de posición">
										</div>
										<div class="form-group">
											<label for="desc">Descripción de Posición</label>
											<input type="text" id="des_posicion" class="form-control"
												placeholder="Ingrese posición">
										</div>
										<div class="form-group">
											<label for="ceco">CECO</label>
											<select id="ceco_lap" class="form-control select2"> 
											</select>
										</div>
										<div class="form-group">
											<label for="estado">Estado</label>
											<select id="estado" class="form-control" >
											<option>Activo</option>
											<option>Cese</option>
											</select>
										</div>
										<div class="form-group">
											<label for="n_per">N° Pers</label>
											<input type="text" id="npers" class="form-control"
												placeholder="Ingrese número SAP">
										</div>
									</div>
								</div>
							</form>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
							<button type="button"  id="btn_save_laptop"  class="btn btn-primary">Registrar</button>
							<button type="button" id="btn_editar_laptop"  style="color:white;background-color:#009A3F;display:none"  class="btn btn-outline-info btn-block btn-flat">Editar</button>

						</div>
					</div>
				</div>
			</div>



			<!-- Modal para Importar -->
			<div class="modal fade" id="importarModal" tabindex="-1" role="dialog" aria-labelledby="importarModalLabel"
				aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="importarModalLabel"><i class="fa fa-upload"></i> Importar
								Registros</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>

						<div class="modal-body">
						<form  style="display: none"  name="frmExcelImport" id="frmExcelImport" >
							<div class="contenedor-cargar" style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; background-color: #f9f9f9; margin-top: 15px;">
								<div class="form-group">
									<label for="input-cargar" style="margin-right: 10px; font-weight: bold;">Cargue el script</label>
									<input type="text" id="datoaenviar" class="form-control" placeholder="">
								</div>
							
								<button type="button" class="btn btn-success btn-sm"  id="submit" onclick="cargando();"  style="margin-bottom: 10px;">
									<i class="fa fa-check" style="margin-right: 5px;"></i> Cargar
								</button>
								<button type="button" style="display:none" id="importando"  class="mb-xs mt-xs mr-xs btn btn-info" 
								>Cargando...</button>

							</div>
							</form>
							<form   id="exceladj" action="" method="post"  enctype="multipart/form-data">

							<div class="contenedor-importar" style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; background-color: #f9f9f9; margin-top: 15px;">
								<div class="form-group">
									<label for="archivo-excel" style="margin-right: 10px; font-weight: bold;">Elija Archivo Excel</label>
									<input type="file"  name="file" required="" id="file"  accept=".xlsx" style="display: inline-block;">
								</div>
							
								<button type="submit" id="submit" onclick="cargando()" name="import" class="btn btn-primary btn-sm"   >
									<i class="fa fa-upload" style="margin-right: 5px;"></i> Importar Registros (.xlsx)
								</button>
								<button type="button" style="display:none" id="importando"  class="mb-xs mt-xs mr-xs btn btn-info" 
								>Cargando...</button>
							</div>
							</form>

						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
						</div>
					</div>
				</div>
			</div>



			

			<?php

use Shuchkin\SimpleXLSX;


ini_set('error_reporting', E_ALL);
ini_set('display_errors', true);

require_once '../vendor/simplex/SimpleXLSX.php';
require_once('../../Conexion/conexion_mysqli.php');

if (isset($_POST["import"]))
{
  
  $connx      = conexionSQL();

  $contador=0;
  
  //echo '<script>cargando()</script>';
$iduserfk = $_SESSION["gb_id_user"];
$fechahoraactual=date('Y-m-d H:i:s');
$allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];

if(in_array($_FILES["file"]["type"],$allowedFileType)){

     $targetPath = 'docs/'.$_FILES['file']['name'];
  // $targetPath = 'documentos/ab.xlsx';
      move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);
      
     // print_r($connx);
//echo $_FILES['file']['name'];
//echo 'ingreso 0 vez';

     // $Reader = new SpreadsheetReader($targetPath);
     // echo 'ingreso 1 vez';
      //$sheetCount = count($Reader->sheets());
      

      if ($xlsx = SimpleXLSX::parse($targetPath)) {
      /*  echo '<h2>Parsing Result</h2>';
        echo '<table border="1" cellpadding="3" style="border-collapse: collapse">';
*/
        $dim = $xlsx->dimension();
        $cols = $dim[0];

        foreach ($xlsx->readRows() as $k => $r) {
            //      if ($k == 0) continue; // skip first row
         //  echo '<tr>';
        // for ($i = 0; $i < $cols; $i ++) {              
           // echo '<td>' . ( isset($r[ $i ]) ? $r[ $i ] : '&nbsp;' ) . '</td>';
//RECORRIDO PARA INSERTAR EN BBDD

$a0 = "";
if(isset($r[0])) {
   $a0 = $r[0];
}
 $a1 = "";      
  if(isset($r[1])) {
    $a1 = $r[1];
  }
  $a2 = "";
  if(isset($r[2])) {
    $a2 = $r[2];
  }
  $a3 = "";
  if(isset($r[3])) {
    $a3 = $r[3];
  }

  $a4 = "";
  if(isset($r[4])) {
    $a4 = $r[4];
  }

  $a5 = "";
  if(isset($r[5])) {
    $a5 = $r[5];
  }

  $a6 = "";
  if(isset($r[6])) {
    $a6 = $r[6];
  }

  $a7 = "";
  if(isset($r[7])) {
    $a7 = $r[7];
  }

  $a8 = "";
  if(isset($r[8])) {
    $a8 = $r[8];
  }

  $a9 = "";
  if(isset($r[9])) {
    $a9 = $r[9];
  }

  $a10 = "";
  if(isset($r[10])) {
    $a10 = $r[10];
  }

  $redir = '';

  if ($a0=='NPers' or $a1=='Soc' or $a2=='Division_de_personal' ){
  } else {

    //echo 'okey';
    //guardamos data


    $sqlx = " INSERT INTO [IT].[nomina]
(fecha_registro
,[N_Pers]
,[Soc]
,[Division_de_personal]
,[Subdivision_de_personal]
,[Posicion]
,[Descripcion_Posicion]
,[CeCoste]
,[Centro_coste]
,[Nombre_trabajador]
,[Cedula]
,id_user)
          VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
        $paramsx = array(date('Y-m-d H:i:s'),$a0,$a1,$a2,$a3,$a4,$a5,$a6,$a7,$a8,$a9,$iduserfk);
        
        //print_r($paramsx);

    $stmtx = sqlsrv_prepare($connx, $sqlx, $paramsx);
    if (sqlsrv_execute( $stmtx ) === false) {
    } else {
} //fin proceso
  }

            }
          // echo '</tr>';
       // }
     // echo '</table>';
    } else {
        echo SimpleXLSX::parseError();
    }


      
      //inicia for

      /*
      for($i=0;$i<1;$i++)
      {
        echo 'ingreso 2 vez';
          $Reader->ChangeSheet($i);
          
          foreach ($Reader as $Row)
          {
            $a0 = "";
            if(isset($Row[0])) {
               $a0 = $Row[0];
            }
             $a1 = "";      
              if(isset($Row[1])) {
                $a1 = $Row[1];
              }
              $a2 = "";
              if(isset($Row[2])) {
                $a2 = $Row[2];
              }
              $a3 = "";
              if(isset($Row[3])) {
                $a3 = $Row[3];
              }

              $a4 = "";
              if(isset($Row[4])) {
                $a4 = $Row[4];
              }

              $a5 = "";
              if(isset($Row[5])) {
                $a5 = $Row[5];
              }

              $a6 = "";
              if(isset($Row[6])) {
                $a6 = $Row[6];
              }

              $a7 = "";
              if(isset($Row[7])) {
                $a7 = $Row[7];
              }

              $a8 = "";
              if(isset($Row[8])) {
                $a8 = $Row[8];
              }

              $a9 = "";
              if(isset($Row[9])) {
                $a9 = $Row[9];
              }

              $a10 = "";
              if(isset($Row[10])) {
                $a10 = $Row[10];
              }

              $redir = '';

              if ($a0=='NPers' or $a1=='Soc' or $a2=='Division_de_personal' ){
              } else {

                echo 'okey';
                //guardamos data

    
                $sqlx = " INSERT INTO [IT].[nomina]
           (fecha_registro
           ,[N_Pers]
           ,[Soc]
           ,[Division_de_personal]
           ,[Subdivision_de_personal]
           ,[Posicion]
           ,[Descripcion_Posicion]
           ,[CeCoste]
           ,[Centro_coste]
           ,[Nombre_trabajador]
           ,[Cedula]
           ,id_user)
                      VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
                    $paramsx = array(date('Y-m-d H:i:s'),$a0,$a1,$a2,$a3,$a4,$a5,$a6,$a7,$a8,$a9,$data['txt_user']);
                    
                    print_r($paramsx);

                $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
                if (sqlsrv_execute( $stmtx ) === false) {
                    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
                } else {
    } //fin proceso

                }
        
              }
            }
            //fin for
       */
        }
        
        
else
{  
      $type = "error";
      $message = "El archivo enviado es invalido. Por favor vuelva a intentarlo";
      //echo "<script>location.href='?opc=requerimientos'</script>";      
}


//echo "<script>location.href='?opc=nomina&cant=".$contador."'</script>";      

}
?>



<script>
				$(document).ready(function () {
					$('.select2').select2({
									width: '100%', // Asegura que los select2 tengan el mismo ancho que los inputs
									dropdownParent: $('#nuevoRegistroModal .modal-body') 
								});
				});
			</script>

</body>

</html>