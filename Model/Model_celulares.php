<?php
class ModelCliente
{
/*=============================================
TABLE CLIENTES
=============================================*/
public function table_clientes($busqueda)
{
    $conn      = conexionSQL();
    $data        = array();
    if($busqueda!='' or $busqueda <> null){
        //tiene dato, por lo que añadimos cedula o nombre 
        $sqlconcat = "	where (estado='Activo' or estado='Backup') and ((SELECT top 1 [IT].nomina.Cedula   FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.[id_celular] and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) like '%".$busqueda."%' 
                or  (SELECT top 1 [IT].nomina.Nombre_trabajador  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) like '%".$busqueda."%') ";
            } else {
                $sqlconcat = '  ';
            }

            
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
   
 (SELECT top 1 id_cuenta  FROM  [IT].cuentas WHERE id_cuenta   = (
        select top 1 dpto_cuenta 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as dpto_cuenta,

		       (SELECT top 1 nombre  FROM  [IT].cuentas WHERE id_cuenta   = (
        select top 1 dpto_cuenta 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as departamento,
         (SELECT top 1 area  FROM  [IT].areas WHERE id_area   = (
        select top 1 area 
        FROM [IT].[transaccional]
        where id_equipo=[IT].celulares.id_celular and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) as area,
        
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
          ( select top 1 it.lineas.linea 
        FROM [IT].[transaccional]
		inner join it.lineas on
		it.lineas.id_linea=it.transaccional.linea
        where id_equipo=[IT].celulares.[id_celular] and [IT].[transaccional].estado=1 and historico=0  and [IT].[transaccional].tipo=2
        order by it.transaccional.id_transaccion desc ) as num_linea,
                    ( select top 1 it.lineas.estado 
        FROM [IT].[transaccional]
		inner join it.lineas on
		it.lineas.id_linea=it.transaccional.linea
        where id_equipo=[IT].celulares.[id_celular] and [IT].[transaccional].estado=1 and historico=0  and [IT].[transaccional].tipo=2
        order by it.transaccional.id_transaccion desc ) as estado_linea,

          CONVERT(VARCHAR(12), fechainicio, 120) as fechainicontratox,
    CONVERT(VARCHAR(12), fechafin, 120) as fechafincontratox,
   
 IT.propietarios.propietario as nombre_propietario,
    [IT].celulares.*  ,  [IT].[celulares].pais as pais_id, p.nombre AS pais_nombre, p.icono AS pais_icono
    FROM [IT].celulares
        LEFT JOIN IT.paises_pt p ON [IT].[celulares].pais = p.id 

        	left join IT.propietarios
	on
	IT.propietarios.id_propietario = [IT].celulares.propietario
    
    $sqlconcat 
    order by  [fecha_registro] desc
";

//(DATEPART(yyyy, fecha_compra) || '-' || DATEPART(mm, fecha_compra)  || '-' ||  DATEPART(dd, fecha_compra)) as fecha_compralabel,
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        //print_r($fila);
        $contador=$contador+1;
//$fila['procgene']= $fila['procesador'] . ' ' . $fila['generacion'].'Th';
/*
$exploded = explode(' ', $fila['procesador']);
$fila['generacion']= end($exploded);
$fila['procesador']= end($exploded);

      //  $fila['Comentario']                = $this->penal($fila['Cedula']);
       /* $fila['fecha_registro']                = $this->penal2($fila['Cedula']);
        $fila['Antedentes']                = $this->penal3($fila['Cedula']);
        $fila['numconsulta']                = $this->penal4($fila['Cedula']);
       */
       $data[]   = $fila;
        
    }

    $data['totalfila']=$contador;
    //$mysqli->close();
    return $data;
}




public function consulta_marcas()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
	select *
    FROM [IT].[marcas] where estado=1 and tipo=2
    order by  marca desc
";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $contador=$contador+1;
      //  $fila['Comentario']                = $this->penal($fila['Cedula']);
       /* $fila['fecha_registro']                = $this->penal2($fila['Cedula']);
        $fila['Antedentes']                = $this->penal3($fila['Cedula']);
        $fila['numconsulta']                = $this->penal4($fila['Cedula']);
       */ $data[]   = $fila;
        
    }

    $data['totalfila']=$contador;

    return $data;
}




public function consulta_modelos($datox)
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
	select *
    FROM [IT].[modelos] where id_marca= $datox and estado=1
    order by  modelo asc
";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $contador=$contador+1;
      //  $fila['Comentario']                = $this->penal($fila['Cedula']);
       /* $fila['fecha_registro']                = $this->penal2($fila['Cedula']);
        $fila['Antedentes']                = $this->penal3($fila['Cedula']);
        $fila['numconsulta']                = $this->penal4($fila['Cedula']);
       */ $data[]   = $fila;
        
    }
    $data['totalfila']=$contador;


    return $data;
}



public function cargar_nomina()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select Cedula , Nombre_trabajador, Cedula from [IT].nomina
    group by  Cedula , Nombre_trabajador, Cedula
    order by  Nombre_trabajador asc
";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $contador=$contador+1;
      //  $fila['Comentario']                = $this->penal($fila['Cedula']);
       /* $fila['fecha_registro']                = $this->penal2($fila['Cedula']);
        $fila['Antedentes']                = $this->penal3($fila['Cedula']);
        $fila['numconsulta']                = $this->penal4($fila['Cedula']);
       */ $data[]   = $fila;
        
    }

    $data['totalfila']=$contador;

    return $data;
}


public function cargar_cecos()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select CeCoste, Centro_coste, 
    CASE SUBSTRING(CeCoste,1,3)
         WHEN 258 THEN 'LOGIRAN'
         ELSE 'TRANSPENAC'
    END as Empresa
         from [IT].nomina
         where CeCoste <>''
    group by CeCoste, Centro_coste
";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $contador=$contador+1;
      //  $fila['Comentario']                = $this->penal($fila['Cedula']);
       /* $fila['fecha_registro']                = $this->penal2($fila['Cedula']);
        $fila['Antedentes']                = $this->penal3($fila['Cedula']);
        $fila['numconsulta']                = $this->penal4($fila['Cedula']);
       */ $data[]   = $fila;
        
    }

    $data['totalfila']=$contador;

    return $data;
}



public function cargar_lineas()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select [id_linea]
      ,[plan_linea]
      ,[linea]
  FROM [IT].[lineas] order by linea asc
";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $contador=$contador+1;
     $data[]   = $fila;
        
    }

    $data['totalfila']=$contador;

    return $data;
}



public function registrar($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

	/*$data["afiliado"]   	= $_POST['afiliado'];
	$data["fecha"]   		= $_POST['fecha'];
	$data["empresa"]   		= $_POST['empresa'];
	//$data["tablamayordomo"]   	= $_POST['tablamayordomo'];
	$data["paciente"]   	= $_POST['paciente'];
	$data["diagnostico"]   	= $_POST['diagnostico'];
	$data["valorreclamo"]   	= $_POST['valorreclamo'];
	$data["valorimg"]   	= $_POST['valorimg'];
	/*
	if($data["tablamayordomo"]==1){
		$data["nombrepaciente"] = $this->afiliadonombre($data['paciente']);
	}
	if($data["tablamayordomo"]==2){
		$data["nombrepaciente"]  = $this->dependientenombre($data['paciente']);
	}

	*/
                        
$sqlx = "INSERT INTO [IT].[celulares]
           ([fecha_registro]
           ,[fecha_compra]
           ,[ceco]
           ,[imei]
           ,[marca]
           ,[modelo]
           ,[serie]
           ,[macwifi]
           ,[ram]
           ,[almacenamiento]
           ,[costo_compra]
           ,[estado]
,pais
  , propietario, contrato, fechainicio, fechafin, motivocambio, observaciones
           ,[id_user])
VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['fecha'],$data['ceco'], $data['imei'],$data['marca'],$data['modelo'],
    $data['serie'],$data['macwifi'],$data['txt_ramlaptop'],$data['txt_almlap'],$data['valor'],'Activo',$data['pais'],
    $data['empresaprop'],$data['contratorenting'],$data['fecha_iniciocontrato'],$data['fecha_fincontrato'],$data['motivocambio'],$data['observaciones'],
    $data['txt_user']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {

    $sql         = " 
    select id_celular from [IT].[celulares] where serie='".$data['serie']."' 
";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $id_laptop  = $fila['id_celular'];
        
    }

if ($data["canvasdata"]!='Sin Firma'){
    $datox = 1;
} else {
    $datox=0;
}
                          
$sqlx = "INSERT INTO [IT].[transaccional]
([fecha_registro]
,[tipo]
,[id_equipo]
,responsable_num
,[estado]
,[linea]
,[id_user]
,firma
,tiene_firma
,[historico]
 ,[dpto_cuenta]
      ,[area])
VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),2,$id_laptop,$data['responsable_lap'],1,$data['linea'],
    $data['txt_user'], $data["canvasdata"],$datox,0,$data["dptocuenta"],$data['area']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {

    $Global->salir_json(1,"");

}

}
}





public function editar($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

                   

$sqlx = "update [IT].[celulares] set
 [fecha_edicion]= (?) 
, fecha_compra= (?)  
,[costo_compra]= (?)  
,[ceco]= (?)  
,[marca]= (?)  
,[modelo]= (?)  
,[serie]= (?)  
,[macwifi]= (?)  
,[ram]= (?)  
,[almacenamiento]= (?)  
,[estado]= (?)  
,[imei]= (?)  
,id_user= (?)  
,[pais]= (?)
,[propietario]= (?)
,[contrato]= (?)
,[fechainicio]= (?)
,[fechafin]= (?)
,[motivocambio]= (?)
,[observaciones]= (?)
WHERE [id_celular]= (?) ";
    $paramsx = array(date('Y-m-d H:i:s'),$data['fecha'],$data['valor'],$data['ceco'],$data['marca'],$data['modelo'],
    $data['serie'],$data['macwifi'],$data['txt_ramlaptop'],$data['txt_almlap'],$data["estado"],
    $data["imei"],$data['txt_user'],$data['pais'],
    $data['empresaprop'],$data['contratorenting'],$data['fecha_iniciocontrato'],$data['fecha_fincontrato'],$data['motivocambio'],$data['observaciones'],
    $data['idequipo']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {
    //SE ACTUALIZÓ, CARGAMOS EL RESPONSABLE
//ACTUALIZAMOS TODO LO ANTERIOR A HISTORICO=1
$sqla = "UPDATE [IT].[transaccional] set fecha_historico=(?), id_user_historico=(?), [historico]=1 
WHERE [id_equipo]= (?) and tipo=2  ";
    $paramsa = array(date('Y-m-d H:i:s'),$data['txt_user'],$data['idequipo']);
    
$stmta = sqlsrv_prepare($conn, $sqla, $paramsa);
if (sqlsrv_execute( $stmta ) === false) {
} else {
}


        
    if ($data["canvasdata"]!='Sin Firma'){
        $datox = 1;
    } else {
        $datox=0;
    }

$sqlx = "INSERT INTO [IT].[transaccional]
([fecha_registro]
,[tipo]
,[id_equipo]
,responsable_num
,[estado]
,[id_user]
,[linea]
,firma
,tiene_firma
,[historico]
 ,[dpto_cuenta]
      ,[area])
VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),2,$data['idequipo'],$data['responsable_lap'],1,$data['txt_user'],
    $data['linea'],$data["canvasdata"],$datox,0,$data["dptocuenta"],$data['area']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}

    $Global->salir_json(1,"");

}


//EJEMPLO SQL
  
/* Set up the parameterized query. */  
/*
$tsql = "UPDATE Sales.SalesOrderDetail   
         SET OrderQty = (?)   
         WHERE SalesOrderDetailID = (?)";  
  
$params = array(5, 10);  
  
if (sqlsrv_query($conn, $tsql, $params)) {  
    echo "Statement executed.\n";  
} else {  
    echo "Error in statement execution.\n";  
    die(print_r(sqlsrv_errors(), true));  
}  
  
sqlsrv_close($conn);  
/* Free connection resources. */  


}





public function cargar_propietarios()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
  SELECT TOP (1000) [id_propietario]
      ,[propietario]
      ,[tipo]
      ,[estado]
  FROM [IT].[propietarios] where estado=1 and  (tipo=0 or tipo=2) order by id_propietario asc
";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $contador=$contador+1;
     $data[]   = $fila;
        
    }

    $data['totalfila']=$contador;

    return $data;
}

}
?>