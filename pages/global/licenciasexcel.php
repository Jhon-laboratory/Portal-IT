<?php
//header('Content-Type: application/vnd.ms-excel;charset=utf-8');

header('Content-Type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename= Licencias.xls");

//EXCEL DE AFILIADOS X SEMANA, HACIENDA, SECTOR, EMPLEADO
include '../../Conexion/conexion_mysqli.php';
?>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>

<table  border="1">
  <tr>
    <th>#</th>
    <th>Nombre</th>
    <th>Cédula</th>
    <th>Usuario</th>
    <th>Tipo</th>
    <th>Estado</th>
  <th>País</th>
  </tr>

<?php
 //SELECT CON NUEVOS CAMPOS QUE SE DESEA
//$sql_1 = "SET sql_mode='NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'";
//$result_1 = mysqli_query($db_link, $sql_1);


$conn      = conexionSQL();
    $sql         = "   select it.licencias.*, 
    (SELECT top 1 [IT].nomina.Nombre_trabajador  FROM  [IT].nomina WHERE [IT].nomina.Cedula    = it.licencias.cedula ) as responsable
     ,  p.nombre AS pais_nombre
    FROM [IT].[licencias] where estado=1
        LEFT JOIN IT.paises_pt p ON [IT].[licencias].pais = p.id
    order by  id_licencia desc

    ";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
      //  $data[]   = $fila;
$contador=$contador+1;
if($fila['estado']==1){
  $estado = 'Activo';
}
if($fila['estado']==0){
$estado = 'Inactivo';
}
echo '<tr>
      <td>'.$contador.'</td>
       <td>'.$fila['responsable'].'</td>
       <td>'.$fila['cedula'].'</td>
        <td>'.$fila['usuario'].'</td>
        <td>'.$fila['tipo'].'</td>
        <td>'.$estado.'</td>
        <td>'.$fila['pais_nombre'].'</td>
        </tr>';
            }
    
echo '</table>';


 ?>


    