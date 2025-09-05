<?php
//header('Content-Type: application/vnd.ms-excel;charset=utf-8');

header('Content-Type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename= Lineas.xls");

//EXCEL DE AFILIADOS X SEMANA, HACIENDA, SECTOR, EMPLEADO
include '../../Conexion/conexion_mysqli.php';
?>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>

<table  border="1">
  <tr>
  <th>#</th>
  <th>Línea</th>
  <th>Plan</th>
    <th>Estado</th>
  <th>País</th>
  </tr>

<?php
 //SELECT CON NUEVOS CAMPOS QUE SE DESEA
//$sql_1 = "SET sql_mode='NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'";
//$result_1 = mysqli_query($db_link, $sql_1);


$conn      = conexionSQL();
    $sql         = "
       select  plan_linea, it.lineas.linea, id_linea, estado
     ,  p.nombre AS pais_nombre
      FROM [IT].[lineas] 
        LEFT JOIN IT.paises_pt p ON [IT].[lineas].pais = p.id
	  	where linea is not null and linea <>''
		    order by  [IT].[lineas].linea asc
     ";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
      //  $data[]   = $fila;
      $contador=$contador+1;
      echo '<tr>
      <td>'.$contador.'</td>
      <td>'.$fila['linea'].'</td>
        <td>'.$fila['plan_linea'].'</td>
        <td>'.$fila['estado'].'</td>
        <td>'.$fila['pais_nombre'].'</td>
        </tr>';
            }
    
echo '</table>';



 ?>


    