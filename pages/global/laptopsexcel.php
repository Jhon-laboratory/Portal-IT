<?php
//header('Content-Type: application/vnd.ms-excel;charset=utf-8');

header('Content-Type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename= LaptopsDesktops.xls");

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
  <th>Cargo Responsable</th>
  <th>CECO</th>
  <th>CECO Compra</th>
  <th>Cédula</th>
  <th>Tipo</th>
  <th>Procesador</th>
  <th>RAM</th>
  <th>Disco</th>
  <th>Marca</th>
  <th>Modelo</th>
  <th>Serie</th>
  <th>Hostname</th>
  <th>S.O.</th>
  <th>MAC Wifi</th>
  <th>MAC Ethernet</th>
  <th>País</th>
  <th>Estado</th>
  </tr>

<?php
 //SELECT CON NUEVOS CAMPOS QUE SE DESEA
//$sql_1 = "SET sql_mode='NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'";
//$result_1 = mysqli_query($db_link, $sql_1);


$conn      = conexionSQL();
    $sql         = "
    select  CONVERT(VARCHAR(12), fecha_compra, 120) as fecha_compralabel,
    (SELECT top 1 [IT].nomina.Cedula   FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].[laptops].id_laptop and estado=1 and historico=0  and tipo=1
        order by it.transaccional.fecha_registro desc ) ) as numnomina,
        
    
 (SELECT top 1 id_cuenta  FROM  [IT].cuentas WHERE id_cuenta   = (
        select top 1 dpto_cuenta 
        FROM [IT].[transaccional]
        where id_equipo=[IT].laptops.id_laptop and estado=1 and historico=0 and tipo=1
        order by it.transaccional.fecha_registro desc ) ) as dpto_cuenta,

		       (SELECT top 1 nombre  FROM  [IT].cuentas WHERE id_cuenta   = (
        select top 1 dpto_cuenta 
        FROM [IT].[transaccional]
        where id_equipo=[IT].laptops.id_laptop and estado=1 and historico=0 and tipo=1
        order by it.transaccional.fecha_registro desc ) ) as departamento,
         (SELECT top 1 area  FROM  [IT].areas WHERE id_area   = (
        select top 1 area 
        FROM [IT].[transaccional]
        where id_equipo=[IT].laptops.id_laptop and estado=1 and historico=0 and tipo=1
        order by it.transaccional.fecha_registro desc ) ) as area,
        
         (SELECT top 1 id_area  FROM  [IT].areas WHERE id_area   = (
        select top 1 area 
        FROM [IT].[transaccional]
        where id_equipo=[IT].laptops.id_laptop and estado=1 and historico=0 and tipo=1
        order by it.transaccional.fecha_registro desc ) ) as id_area,

		 (SELECT top 1 [IT].nomina.Nombre_trabajador  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].laptops.id_laptop and estado=1 and historico=0 and tipo=1
        order by it.transaccional.fecha_registro desc ) ) as responsable,

        
       
         (SELECT top 1 [IT].nomina.Division_de_personal  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].laptops.id_laptop and estado=1 and historico=0 and tipo=1
        order by it.transaccional.fecha_registro desc ) ) as empresa,
				
		 (SELECT top 1 [IT].nomina.Subdivision_de_personal  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].laptops.id_laptop and estado=1 and historico=0 and tipo=1
        order by it.transaccional.fecha_registro desc ) ) as ciudad,
		
		 (SELECT top 1 [IT].nomina.Descripcion_Posicion  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].laptops.id_laptop and estado=1 and historico=0 and tipo=1
        order by it.transaccional.fecha_registro desc ) ) as cargo_responsable,

		 (SELECT top 1 [IT].nomina.CeCoste  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].laptops.id_laptop and estado=1 and historico=0 and tipo=1
        order by it.transaccional.fecha_registro desc ) ) as ceco_responsable,

 (	select (select top 1 (DATEPART(dd, fecha_registro) || '-' || DATEPART(mm, fecha_registro)  || '-' ||  DATEPART(yyyy, fecha_registro))  FROM [IT].[transaccional]
        where id_equipo=[IT].laptops.id_laptop and estado=1  and tipo=1
        order by it.transaccional.id_transaccion desc )) as fecha_pdf,

    IT.laptops.*, 
     it.marcas.marca as nombre_marca, it.modelos.modelo as nombre_modelo 
     ,  p.nombre AS pais_nombre
    FROM [IT].[laptops]
        LEFT JOIN IT.paises_pt p ON [IT].[laptops].pais = p.id
     left join IT.marcas on
	it.marcas.id_marca = it.laptops.marca
	left join IT.modelos on
	it.modelos.id_modelo = it.laptops.modelo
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

        <td>'.$fila['tipo_equipo'].'</td>
        <td>'.$fila['procesador'].' '.$fila['generacion'].'Th</td>
        <td>'.$fila['ram'].'</td>
        <td>'.$fila['almacenamiento'].'</td>

        <td>'.$fila['nombre_marca'].'</td>
        <td>'.$fila['nombre_modelo'].'</td>
        <td>'.$fila['serie'].'</td>
        <td>'.$fila['hostname'].'</td>
        <td>'.$fila['sistema_operativo'].'</td>
        <td>'.$fila['macwifi'].'</td>
        <td>'.$fila['macethernet'].'</td>
        <td>'.$fila['pais_nombre'].'</td>
        <td>'.$fila['estado'].'</td>
        </tr>';
            }
    
echo '</table>';


 ?>


    