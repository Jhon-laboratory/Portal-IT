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
        $sqlconcat = "	where (it.rfs.estado='Activo' or it.rfs.estado='Backup') and ( (SELECT top 1 [IT].nomina.Cedula   FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) like '%".$busqueda."%' 
                or  (SELECT top 1 [IT].nomina.Nombre_trabajador  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) like '%".$busqueda."%' )";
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
        where id_equipo=[IT].rfs.[id_rf] and estado=1 and historico=0 and tipo=3
        order by it.transaccional.fecha_registro desc ) ) as numnomina,
        ( select top 1 firma 
        FROM [IT].[transaccional]
        where id_equipo=[IT].rfs.[id_rf] and estado=1  and tiene_firma=1   and tipo=3
        order by it.transaccional.id_transaccion desc ) as firma,
          (SELECT top 1 [IT].nomina.Cedula   FROM  [IT].nomina WHERE Cedula    = (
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
    CONVERT(VARCHAR(12), fechainicio, 120) as fechainicontratox,
    CONVERT(VARCHAR(12), fechafin, 120) as fechafincontratox,
    [IT].rfs.* , IT.propietarios.propietario as nombre_propietario
     ,  [IT].[rfs].pais as pais_id, p.nombre AS pais_nombre, p.icono AS pais_icono
    FROM [IT].rfs 
        LEFT JOIN IT.paises_pt p ON [IT].[rfs].pais = p.id 
	left join IT.propietarios
	on
	IT.propietarios.id_propietario = [IT].rfs.[id_rf] 
     $sqlconcat 
    order by  [fecha_registro] desc
";

//(DATEPART(yyyy, fecha_compra) || '-' || DATEPART(mm, fecha_compra)  || '-' ||  DATEPART(dd, fecha_compra)) as fecha_compralabel,
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $contador=$contador+1;
       // $fila['numconsulta']                = $this->penal4($fila['Cedula']);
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
    FROM [IT].[marcas] where estado=1 and tipo=3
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



public function cargar_cuentas()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select id_cuenta
      ,[nombre]
  FROM [IT].[cuentas] order by [nombre] asc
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





public function cargar_propietarios()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
  SELECT TOP (1000) [id_propietario]
      ,[propietario]
      ,[tipo]
      ,[estado]
  FROM [IT].[propietarios] where estado=1 and (tipo=0 or tipo=3) order by id_propietario asc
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





public function cargar_areas()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
  SELECT *
  FROM IT.areas  where estado=1 order by area asc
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

    
$sqlx = "INSERT INTO [IT].[rfs]
           ([fecha_registro]
           ,[fecha_compra]
           ,[ceco]
           ,[marca]
           ,[modelo]
           ,[serie]
           ,[macwifi]
           ,[ip]
           ,[propietario]
           ,[distancia]
           ,[numero_rf]
           ,[costo_compra]
           ,[estado]
           ,[id_user]
              ,[contrato]
           ,[fechainicio]
           ,[fechafin]
,pais
, motivocambio, observaciones
   )
VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['fecha'],$data['ceco'],$data['marca'],$data['modelo'],
    $data['serie'],$data['macwifi'],$data['numip'],$data['empresaprop'],$data['distancia'],$data['numrf'],$data['valor'],
   'Activo',$data['txt_user'],$data['contratorenting'],$data['fecha_iniciocontrato'],$data['fecha_fincontrato'],$data['pais']
,$data['motivocambio'],$data['observaciones']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {

    $sql         = " 
    select id_rf from [IT].[rfs] where serie='".$data['serie']."' 
";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $id_laptop  = $fila['id_rf'];
        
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
,firma
,tiene_firma
,[historico]
  ,[supervisor_num]
      ,[dpto_cuenta]
      ,[area])
VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),3,$id_laptop,$data['responsable_lap'],1,$data['txt_user'],$data["canvasdata"],$datox,0,$data["txt_supervisor"],$data["dptocuenta"],$data['area']);
    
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

$sqlx = "update [IT].[rfs] set
 [fecha_edicion]= (?) 
, fecha_compra= (?)  
,[costo_compra]= (?)  
,[ceco]= (?)  
,[marca]= (?)  
,[modelo]= (?)  
,[serie]= (?)  
,[macwifi]= (?)  
,[ip]= (?)  
,[propietario]= (?)  
,[distancia]= (?)  
,[numero_rf]= (?)  
,[estado]= (?)  
,id_user= (?)  
,[contrato]= (?)  
,[fechainicio]= (?)  
,[fechafin]= (?)  
,[pais]= (?)

,[motivocambio]= (?)
,[observaciones]= (?)
WHERE [id_rf]= (?) ";
    $paramsx = array(date('Y-m-d H:i:s'),$data['fecha'],$data['valor'],$data['ceco'],$data['marca'],$data['modelo'],
    $data['serie'],$data['macwifi'],$data['numip'],$data['empresaprop'],$data['distancia'],$data['numrf'],$data["estado"],
    $data['txt_user'],$data['contratorenting'],$data['fecha_iniciocontrato'],$data['fecha_fincontrato'],$data['pais']
    ,$data['motivocambio'],$data['observaciones'],$data['idequipo']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {
    //SE ACTUALIZÓ, CARGAMOS EL RESPONSABLE


        
    if ($data["canvasdata"]!='Sin Firma'){
        $datox = 1;
    } else {
        $datox=0;
    }

//ACTUALIZAMOS TODO LO ANTERIOR A HISTORICO=1
    $sqla = "UPDATE [IT].[transaccional] set fecha_historico=(?), id_user_historico=(?), [historico]=1 
WHERE [id_equipo]= (?) and tipo=3  ";
    $paramsa = array(date('Y-m-d H:i:s'),$data['txt_user'],$data['idequipo']);
    
$stmta = sqlsrv_prepare($conn, $sqla, $paramsa);
if (sqlsrv_execute( $stmta ) === false) {
} else {
}


$sqlx = "INSERT INTO [IT].[transaccional]
([fecha_registro]
,[tipo]
,[id_equipo]
,responsable_num
,[estado]
,[id_user]
,firma
,tiene_firma
,[historico]
  ,[supervisor_num]
      ,[dpto_cuenta]
      ,[area])
VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),3,$data['idequipo'],$data['responsable_lap'],1,$data['txt_user'],$data["canvasdata"],$datox,0,$data["txt_supervisor"],$data["dptocuenta"],$data['area']);
    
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

}
?>