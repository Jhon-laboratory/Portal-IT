<?php   
ob_start();
@session_start();
ini_set('memory_limit', '-1');
date_default_timezone_set('America/Guayaquil');
$dato=$_GET['dato'];


include('../../Conexion/conexion_mysqli.php');
$conn      = conexionSQL();



$sql         = " 
				select (select top 1 (DATEPART(dd, fecha_registro) || '-' || DATEPART(mm, fecha_registro)  || '-' ||  DATEPART(yyyy, fecha_registro))  FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.[id_celular] and estado=1  and tipo=2
        order by it.transaccional.id_transaccion desc ) as fecha_pdf,
        cabecera, descripcion as cargo, correo, nombre, cargojefe, correojefe, nombrejefe
    FROM [IT].celulares  
    inner join it.configuraciones on 
    configuraciones.pais =celulares.pais 
  where it.celulares.id_celular=".$dato." ";
$resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
$dato1=$fila['fecha_pdf'];



$cabecera=$fila['cabecera'];
$cargo=$fila['cargo'];
$correo=$fila['correo'];
$nombre=$fila['nombre'];

$cargojefe=$fila['cargojefe'];
$correojefe=$fila['correojefe'];
$nombrejefe=$fila['nombrejefe'];
}
?>

<page backtop="0mm" backbottom="0mm" backleft="5mm" backright="5mm" > <!--EL BACKLEFT SE CAMBIA A 01 O EL VALOR INFERIOR A 10, QUE ES EL POR DEFECTO -->

<!--
<page  backtop="5mm" backbottom="-5mm" backleft="-5mm" backright="-5mm"   > 
style="background-color: #111844;"    
EL BACKLEFT SE CAMBIA A 01 O EL VALOR INFERIOR A 10, QUE ES EL POR DEFECTO 

  border: 1px solid black;
  border-collapse: collapse;

  -->
<style>
table, th, td {
  text-align: center;
  border: 1px solid;
  border-collapse: collapse;
}

th, td{
  padding-left: 15px;
  padding-right: 20px;
}
</style>
<div >

<BR>

<p style="text-align: right;"><?php echo $cabecera ?></p>

<table id='complex' style='width: 100%;margin:auto; border: none !important '>
		<tr>
                    <td style="padding: 5px;border: none "><br><img src="../../img/logo.png"></td>
<td style="padding: 5px; width: 279px;border: none ">
				<h4 style="color: green;">
					<b>ACTA DE ENTREGA/RECEPCIÓN</b>
          <br>
					<b>CAMBIO DE RESPONSABLE</b>
          <br>
          <b>CELULARES</b>
				</h4>
			</td>
		
		</tr>
	</table>

</div>


<p style="text-align: right;" ><?php echo $dato1; ?></p>
<p>Por medio de la presente se realiza la entrega de lo(s) siguiente(s):</p>

<?php
$sql         = " 
		select (DATEPART(dd, fecha_registro) || '-' || DATEPART(mm, fecha_registro)  || '-' ||  DATEPART(yyyy, fecha_registro)) as fechax,
    (DATEPART(dd, fecha_compra) || '-' || DATEPART(mm, fecha_compra)  || '-' ||  DATEPART(yyyy, fecha_compra)) as fecha_comprax,
    CONVERT(VARCHAR(12), fecha_compra, 120) as fecha_compralabel,
    (SELECT top 1 [IT].nomina.Cedula   FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.[id_celular] and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as numnomina,
        ( select top 1 firma 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.[id_celular] and estado=1 and tiene_firma=1 and tipo=2
        order by it.transaccional.id_transaccion desc ) as firma,
         ( select top 1 linea 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.[id_celular] and estado=1 and historico=0  and tipo=2
        order by it.transaccional.id_transaccion desc ) as linea,
   
UPPER( (SELECT top 1 id_cuenta  FROM  [IT].cuentas WHERE id_cuenta   = (
        select top 1 dpto_cuenta 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) )) as dpto_cuenta,

		       (SELECT top 1 nombre  FROM  [IT].cuentas WHERE id_cuenta   = (
        select top 1 dpto_cuenta 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as departamento,
        UPPER( (SELECT top 1 area  FROM  [IT].areas WHERE id_area   = (
        select top 1 area 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) )) as area,
        
         (SELECT top 1 id_area  FROM  [IT].areas WHERE id_area   = (
        select top 1 area 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as id_area,

		 (SELECT top 1 [IT].nomina.Nombre_trabajador  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as responsable,

      
         (SELECT top 1 [IT].nomina.Division_de_personal  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as empresa,
				
		 (SELECT top 1 [IT].nomina.Subdivision_de_personal  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as ciudad,
		
		 (SELECT top 1 [IT].nomina.Descripcion_Posicion  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as cargo_responsable,

		 (SELECT top 1 [IT].nomina.CeCoste  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as ceco_responsable,


          ( select top 1 it.lineas.linea 
        FROM [IT].[transaccional]
		inner join it.lineas on
		it.lineas.id_linea=it.transaccional.linea
        where id_equipo=[IT].celulares.[id_celular] and [IT].[transaccional].estado=1 and historico=0  and [IT].[transaccional].tipo=2
        order by it.transaccional.id_transaccion desc ) as nombre_linea,

         (SELECT top 1 [IT].nomina.Subdivision_de_personal  FROM  [IT].nomina WHERE Cedula   = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as Subdivision_de_personal,
		 (SELECT top 1 [IT].nomina.Descripcion_Posicion  FROM  [IT].nomina WHERE Cedula   = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as Descripcion_Posicion,
( select top 1 [IT].transaccional.id_user  
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) as id_user_entrega,
        
    [IT].celulares.*,
UPPER(IT.celulares.serie) as serie, UPPER(it.marcas.marca) as nombre_marca, UPPER(it.modelos.modelo) as nombre_modelo
    FROM [IT].celulares
    left join IT.marcas on
	it.marcas.id_marca = it.celulares.marca
	left join IT.modelos on
	it.modelos.id_modelo = it.celulares.modelo
  where it.celulares.id_celular=".$dato."
    order by  it.celulares.[fecha_registro] desc
";

/*//QUERY DE NOMBRE LINEA PERO NO FUNCIONA
			 (SELECT top 1 [IT].lineas.linea  FROM  [IT].lineas WHERE [IT].lineas.id_linea  = (
        select top 1 IT.transaccional.linea 
        FROM [IT].[transaccional]
        where [IT].[transaccional].id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as nombre_linea,

*/

//(DATEPART(yyyy, fecha_compra) || '-' || DATEPART(mm, fecha_compra)  || '-' ||  DATEPART(dd, fecha_compra)) as fecha_compralabel,
//$resultado   = $mysqli->query($sql);

$resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
    
$contador=0;
while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
?>


<table >
                              <tr>
                              <th style="width:10px">Cédula</th>
                              <th >Responsable</th>
                              <th>Cargo Responsable</th>
                              </tr>

<tr>
<td><?php echo $fila['numnomina'] ?></td>
<td><?php echo $fila['responsable'] ?></td>
<td><?php echo $fila['Descripcion_Posicion'] ?></td>
</tr>       
                          </table>   

                          <br>

<table >
                              <tr>
                                <th style="width:10px">Ubicación</th>
                                <th style="width:10px">Área</th>
                                <th >Departamento</th>
                                </tr>

<tr>
<td><?php echo $fila['Subdivision_de_personal'] ?></td>
<td><?php echo $fila['area'] ?></td>
<td><?php echo $fila['departamento'] ?></td>
</tr>       
                          </table>    
                          <br>
                          <table >
                              <tr>
                                <th style="width:10px">Serie</th>
                                <th style="width:10px">IMEI</th>
                                <th style="width:10px">Marca</th>
                                <th style="width:10px">Modelo</th>
                                <th style="width:10px">Línea</th>
                              </tr>
<tr>
<td><?php echo $fila['serie'] ?></td>
<td><?php echo $fila['imei'] ?></td>
<td><?php echo $fila['nombre_marca'] ?></td>
<td><?php echo $fila['nombre_modelo'] ?></td>
<td><?php echo $fila['nombre_linea'] ?></td>
</tr>
                          </table>    
                          <br>
                          <p><strong>Consideraciones</strong></p>
                          <p style="text-align: justify;">
1. El equipo, que se entregará es y será de la Empresa en todo momento, en caso de terminación de contrato de trabajo o
entrega de un nuevo equipo, me comprometo a hacer la devolución del mismo.
<br>
2. En caso de daño de la dotación o parte de ella, el trabajador debe reponer/reparar el equipo a la Empresa.
<br>
3. El responsable del Equipo asignado deberá cumplir las políticas vigentes de TI sobre la conservación de Equipos.
<br>
4. Al momento entregar el equipo aquí especificado se realizaron las pruebas de funcionamiento y se encuentra en buen
estado físico y lógico.
<br>
5. El incumplimiento por parte de los colaboradores, de cualquiera de las disposiciones impartidas en la presente, debe
ser comunicado al Gerente/Jefatura del Área del colaborador infractor con copia al <?php echo $cargojefe . ', '. $correojefe .', ', $nombrejefe. ', '. $cargo. ', '. $correo.', '.$nombre ?>, 
para que en coordinación con el Área de Gestión Humana evalúen las sanciones que se puedan aplicar según el Reglamento Interno de Trabajo.
</p>

<p><strong>Entregué Conforme</strong></p>
<table>


<?php
$idusuario=$fila['id_user_entrega'];//$_SESSION["gb_id_user"];
$sqlx         = " 
				  select * from [dbo].[gb_usuarios]
          where gb_id =$idusuario
";


//(DATEPART(yyyy, fecha_compra) || '-' || DATEPART(mm, fecha_compra)  || '-' ||  DATEPART(dd, fecha_compra)) as fecha_compralabel,
//$resultado   = $mysqli->query($sql);

$resultadox   = sqlsrv_query($conn, $sqlx);// $mysqli->query($sql);
    
while ($filax = sqlsrv_fetch_array($resultadox, SQLSRV_FETCH_ASSOC)) {
  $cedulaentrega=$filax['cedula'];
$firma=$filax['firma'];
$nombreentrega=$filax['gb_nombre'];

}
?>

<tr>
  <td style="text-align: left;">
  <img width="150" height="100" src="<?php echo $firma; ?>"> 
  </td>
</tr>


<tr>
  <td style="text-align: left;"><strong>Responsable: </strong>
  <?php echo $nombreentrega; ?>
</td>
</tr>

<tr>
  <td style="text-align: left;">
<strong>Cédula: </strong><?php echo $cedulaentrega; ?>
  </td>
</tr>
</table>

  <p><strong>Recibí Conforme</strong></p>
<table>
<tr>
  <td style="text-align: left;">
  <?php if ($fila['firma']!='' or $fila['firma']!= null){
     ?>

  <img width="150" height="100"  src="<?php echo $fila['firma']; ?>"> 
<?php

};
?>
  </td>
</tr>
<tr>
  <td style="text-align: left;"><strong>Responsable: </strong>
  <?php echo $fila['responsable']; ?>
</td>
</tr>
<tr>
  <td  style="text-align: left;">
<strong>Cédula: </strong><?php echo $fila['numnomina']; ?>
  </td>
</tr>
</table>

                          <?php
  
}
?>

</page>

<?php
        
    //Incluimos la librería
    //require_once dirname(__FILE__).'/html2pdf/vendor/autoload.php';
require_once '../vendor/autoload.php';
use Spipu\Html2Pdf\Html2Pdf;
   
    //Recogemos el contenido de la vista
  
  
    $html=ob_get_clean();
 
    //Pasamos esa vista a PDF
     
    //Le indicamos el tipo de hoja y la codificación de caracteres
    //P NORMAL , L HORIZ
    $mipdf=new HTML2PDF('P','A4','es','true','UTF-8');
 
    //Escribimos el contenido en el PDF
    $mipdf->writeHTML($html);
 
    //Generamos el PDF
    
    $mipdf->Output('Acta de entrega.pdf');
    
?>