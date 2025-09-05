<?php
//header('Content-Type: application/vnd.ms-excel;charset=utf-8');

header('Content-Type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename= Data_Fact.xls");

//EXCEL DE AFILIADOS X SEMANA, HACIENDA, SECTOR, EMPLEADO
include '../../Conexion/conexion_mysqli.php';
?>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>

<table  border="1">
  <tr>
    <th>#</th>
  <th>Fecha</th>
 <th>Área</th>
  <th>Subarea</th>
  <th>Factura</th>
  <th>Proveedor</th>
  <th>Total</th>
  <th>Estado</th>
  <th>Autorizador</th>
  </tr>

<?php
 //SELECT CON NUEVOS CAMPOS QUE SE DESEA
//$sql_1 = "SET sql_mode='NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'";
//$result_1 = mysqli_query($db_link, $sql_1);


$conn      = conexionSQL();
    $sql         = "
  select    CONVERT(VARCHAR(12), fd.fecha_fact, 120) as fecha_label
      ,id_factura_detalle
      , prioridad, a.area, s.subarea, fd.total , comentarios, f.id_user, f.fecha_registro, e.estado,
      orden_compra , factura , proveedor , color, ( select gu.gb_nombre from gb_usuarios gu where gu.area = a.id_area and gu.gb_id_perfil=14) as autorizador
  FROM DPL.admin.factura_detalle fd 
  inner join admin.factura f on
  f.id_factura = fd.id_factura 
  inner join admin.areas a  on
  a.id_area  = f.area 
  left join admin.subareas s on
  s.id_subarea = f.subarea 
  inner join admin.estados e  on
  e.id_estado  = fd.estado 
  where id_factura_detalle>=0  
    order by  fd.id_factura_detalle desc

    ";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
      //  $data[]   = $fila;
$contador=$contador+1;
echo '<tr>
       <td>'.$fila['id_factura_detalle'].'</td>
       <td>'.$fila['fecha_label'].'</td>
       <td>'.$fila['area'].'</td>
        <td>'.$fila['subarea'].'</td>
        <td>'.$fila['factura'].'</td>
        <td>'.$fila['proveedor'].'</td>
        <td>'.$fila['total'].'</td>
        <td>'.$fila['estado'].'</td>
        <td>'.$fila['autorizador'].'</td>
        
        </tr>';
            }
    
echo '</table>';


 ?>


    