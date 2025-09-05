<?php
class ModelCliente
{
/*=============================================
TABLE CLIENTES
=============================================*/
public function table_clientes()
{
    $conn      = conexionSQL();
    $data        = array();
    //(DATEPART(dd, FecAlta) || '-' || DATEPART(mm, FecAlta)  || '-' ||  DATEPART(yyyy, FecAlta)) as FecAlt,
    
    $sql         = " 
  SELECT 
      CONVERT(VARCHAR(12), FecAlta, 120) as FecAlt,
	*
FROM (
    SELECT *,
           ROW_NUMBER() OVER (PARTITION BY [Cedula] ORDER BY [fecha_registro] DESC) AS rn
    FROM  [IT].[nomina]
) AS subquery
WHERE rn = 1
    order by  [Nombre_trabajador] asc
";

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
    FROM [IT].[marcas] where estado=1 and tipo=4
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
    select N_Pers, Nombre_trabajador, Cedula from [IT].nomina
    group by  N_Pers, Nombre_trabajador, Cedula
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



public function cargar_propietarios()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
  SELECT TOP (1000) [id_propietario]
      ,[propietario]
      ,[tipo]
      ,[estado]
  FROM [IT].[propietarios] where estado=1 and (tipo=0 or tipo=4) order by id_propietario asc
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

    
$sqlx = $data['datoaenviar'];
  
/*$paramsx = array(date('Y-m-d H:i:s'),$data['fecha'],$data['ceco'],$data['marca'],$data['modelo'],
    $data['serie'],$data['macwifi'],$data['numip'],$data['empresaprop'],$data['tipoimpresion'],$data['valor'],
   'Activo',$data['txt_user']);
    */
//$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
$stmtx = sqlsrv_prepare($conn, $sqlx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");

}
}


public function registrar2($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

    $dato1=NULL;
    if($data['division']=='LOGIRAN'){
        $dato1 = 258;
    }
    if($data['division']=='TRANSPENAC'){
        $dato1 = 271;
    }

$arregloceco = explode("|",$data["ceco"]);
$arreglofinal=str_replace("_"," ",$arregloceco[1]);
                   
    $sqlx = "INSERT INTO [IT].[nomina]
           ([fecha_registro]
          ,[FecAlta]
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
           ,[id_user])
VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)";

$paramsx = array(date('Y-m-d H:i:s'),$data['fecha'],$data['npers'],$dato1,$data['division'],
    $data['subdivision'],$data['posicion'],$data['des_posicion'],$arregloceco[0],$arreglofinal,$data['nombre'],$data['cedula'],
   $data['txt_user']);
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);

if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");

}
}


public function editar($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

    
    $dato1=300;
    if($data['division']=='LOGIRAN'){
        $dato1 = 258;
    }
    if($data['division']=='TRANSPENAC'){
        $dato1 = 271;
    }
$arregloceco = explode("|",$data["ceco"]);
$arreglofinal=str_replace("_"," ",$arregloceco[1]);

$sqlx = "update [IT].[nomina] set
 [fecha_edicion]= (?) 
, FecAlta= (?)  
,[Soc]= (?)  
,[Division_de_personal]= (?)  
,[Subdivision_de_personal]= (?)  
,[Posicion]= (?)  
,[Descripcion_Posicion]= (?)  
,[CeCoste]= (?)  
,[Centro_coste]= (?)  
,[Nombre_trabajador]= (?)  
,[Cedula]= (?)  
,[estado]= (?)  
,id_user= (?)  
WHERE [id_nomina]= (?) ";

    $paramsx = array(date('Y-m-d H:i:s'),$data['fecha'],$dato1,$data['division'],$data['subdivision'],$data['posicion'],$data['des_posicion'],
    $arregloceco[0],$arreglofinal,
    $data['nombre'],$data['cedula'],$data["estado"],$data['txt_user'],$data['idequipo']);
    //print_r($paramsx);
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {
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