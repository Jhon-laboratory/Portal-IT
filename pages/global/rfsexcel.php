<?php
//header('Content-Type: application/vnd.ms-excel;charset=utf-8');

header('Content-Type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename= Rfs.xls");

//EXCEL DE AFILIADOS X SEMANA, HACIENDA, SECTOR, EMPLEADO
include '../../Conexion/conexion_mysqli.php';
?>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>

<table  border="1">
  <tr>
  <th>#</th>
  <th>Fecha Compra</th>
  <th>Fecha Entrega</th>
  <th>Empresa</th>
  <th>Ciudad</th>
 <th>Área</th>
  <th>Departamento</th>
  <th>Responsable</th>
  <th>Cargo de Responsable</th>
  <th>CECO</th>
  <th>CECO Compra</th>
  <th>Cédula</th>
  <th>Marca</th>
  <th>Modelo</th>
  <th>Serie</th>
  <th>Distancia</th>
  <th>Estado</th>
  <th>Número RF</th>
  <th>IP</th>
  <th>MAC</th>
  <th>Supervisor</th>
  <th>País</th>
  </tr>

<?php
 //SELECT CON NUEVOS CAMPOS QUE SE DESEA
//$sql_1 = "SET sql_mode='NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'";
//$result_1 = mysqli_query($db_link, $sql_1);


$conn      = conexionSQL();
    $sql         = "
        select (DATEPART(dd, fecha_registro) || '-' || DATEPART(mm, fecha_registro)  || '-' ||  DATEPART(yyyy, fecha_registro)) as fechax,
    (DATEPART(dd, fecha_compra) || '-' || DATEPART(mm, fecha_compra)  || '-' ||  DATEPART(yyyy, fecha_compra)) as fecha_comprax,
    CONVERT(VARCHAR(12), fecha_compra, 120) as fecha_compralabel,
    (SELECT top 1 [IT].nomina.Cedula   FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as numnomina,
        ( select top 1 firma 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0  and tiene_firma=1   and tipo=3
        order by it.transaccional.id_transaccion desc ) as firma,
          (SELECT top 1 [IT].nomina.Nombre_trabajador   FROM  [IT].nomina WHERE Cedula    = (
        select top 1 [supervisor_num] 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as sup_nomina,
        (SELECT top 1 id_cuenta  FROM  [IT].cuentas WHERE id_cuenta   = (
        select top 1 dpto_cuenta 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as dpto_cuenta,

		       (SELECT top 1 nombre  FROM  [IT].cuentas WHERE id_cuenta   = (
        select top 1 dpto_cuenta 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as departamento,
         (SELECT top 1 area  FROM  [IT].areas WHERE id_area   = (
        select top 1 area 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as area,
        
         (SELECT top 1 id_area  FROM  [IT].areas WHERE id_area   = (
        select top 1 area 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as id_area,

		 (SELECT top 1 [IT].nomina.Nombre_trabajador  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as responsable,

		
		 (SELECT top 1 [IT].nomina.Division_de_personal  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as empresa,
				
		 (SELECT top 1 [IT].nomina.Subdivision_de_personal  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as ciudad,
		
		 (SELECT top 1 [IT].nomina.Descripcion_Posicion  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as cargo_responsable,

		 (SELECT top 1 [IT].nomina.CeCoste  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as ceco_responsable,

        (	select (select top 1 (DATEPART(dd, fecha_registro) || '-' || DATEPART(mm, fecha_registro)  || '-' ||  DATEPART(yyyy, fecha_registro))  FROM [IT].[transaccional]
        where id_equipo=it.rfs.id_rf  and estado=1  and tipo=3
        order by it.transaccional.id_transaccion desc )) as fecha_pdf,


    [IT].rfs.* , IT.propietarios.propietario as nombre_propietario, it.marcas.marca as nombre_marca, it.modelos.modelo as nombre_modelo
     ,  p.nombre AS pais_nombre
    FROM [IT].rfs 
        LEFT JOIN IT.paises_pt p ON [IT].[rfs].pais = p.id
	left join IT.propietarios
	on
	IT.propietarios.id_propietario = [IT].rfs.[id_rf] 
	left join IT.marcas on
	it.marcas.id_marca = it.rfs.marca
	left join IT.modelos on
	it.modelos.id_modelo = it.rfs.modelo

    order by  [fecha_registro] desc
     ";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
      //  $data[]   = $fila;
      $contador=$contador+1;
      echo '<tr>
      <td>'.$contador.'</td>
      <td>'.$fila['fecha_compralabel'].'</td>
      <td>'.$fila['fecha_pdf'].'</td>
        <td>'.$fila['empresa'].'</td>
        <td>'.$fila['ciudad'].'</td>
        <td>'.$fila['area'].'</td>
        <td>'.$fila['departamento'].'</td>
        <td>'.$fila['responsable'].'</td>
        <td>'.$fila['cargo_responsable'].'</td>
        <td>'.$fila['ceco_responsable'].'</td>
        <td>'.$fila['ceco'].'</td>
        <td>'.$fila['numnomina'].'</td>
        <td>'.$fila['nombre_marca'].'</td>
        <td>'.$fila['nombre_modelo'].'</td>
        <td>'.$fila['serie'].'</td>
        <td>'.$fila['distancia'].'</td>
        <td>'.$fila['estado'].'</td>
        <td>'.$fila['numero_rf'].'</td>
        <td>'.$fila['ip'].'</td>
        <td>'.$fila['macwifi'].'</td>
        <td>'.$fila['sup_nomina'].'</td>
        <td>'.$fila['pais_nombre'].'</td>
        </tr>';
            }
    
echo '</table>';



 ?>


    