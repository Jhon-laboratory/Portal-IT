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
    $sql         = " 
select * from 
";

//(DATEPART(yyyy, fecha_compra) || '-' || DATEPART(mm, fecha_compra)  || '-' ||  DATEPART(dd, fecha_compra)) as fecha_compralabel,
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $contador=$contador+1;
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
    FROM [IT].[marcas] where estado=1  and tipo=1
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


public function registrar_laptop($data)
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
                        
$sqlx = "INSERT INTO [IT].[laptops]
([fecha_registro]
,fecha_compra
,[costo_compra]
,[ceco]
,[marca]
,[modelo]
,[serie]
,[macwifi]
,[macethernet]
,[procesador]
,[ram]
,[almacenamiento]
,[hostname]
,[estado]
,[generacion]
,sistema_operativo
,id_user
,[tipo_equipo]
,office
,[windows]
)
VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['fecha'],$data['valor'],$data['ceco'],$data['marca'],$data['modelo'],
    $data['serie'],$data['macwifi'],$data['maceth'],$data['txt_procesadorlaptop'],$data['txt_ramlaptop'],$data['txt_almlap'],
    $data['hostname'],'Activo',$data["txt_genelap"],$data["solaptop"],$data['txt_user'],$data['tipoequipo'],$data['office'],$data['windows']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {

    $sql         = " 
    select id_laptop from [IT].[laptops] where serie='".$data['serie']."' 
";
    //$resultado   = $mysqli->query($sql);

    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $id_laptop  = $fila['id_laptop'];
        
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
,[dpto_cuenta]
      ,[area])
VALUES(?,?,?,?,?,?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),1,$id_laptop,$data['responsable_lap'],1,$data['txt_user'],$data["canvasdata"],$datox,0,$data["dptocuenta"],$data['area']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {

    $Global->salir_json(1,"");

}

}
}





public function editar_laptop($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

                   

$sqlx = "update [IT].[laptops] set [fecha_edicion]= (?) 
, fecha_compra= (?)  
,[costo_compra]= (?)  
,[ceco]= (?)  
,[marca]= (?)  
,[modelo]= (?)  
,[serie]= (?)  
,[macwifi]= (?)  
,[macethernet]= (?)  
,[procesador]= (?)  
,[ram]= (?)  
,[almacenamiento]= (?)  
,[hostname]= (?)  
,[estado]= (?)  
,[generacion]= (?)  
,sistema_operativo=(?)
,id_user= (?)  
,[tipo_equipo]= (?)
,office= (?)
,[windows]= (?)
WHERE id_laptop= (?) ";
    $paramsx = array(date('Y-m-d H:i:s'),$data['fecha'],$data['valor'],$data['ceco'],$data['marca'],$data['modelo'],
    $data['serie'],$data['macwifi'],$data['maceth'],$data['txt_procesadorlaptop'],$data['txt_ramlaptop'],$data['txt_almlap'],
    $data['hostname'],$data["estado"],$data["txt_genelap"],$data["solaptop"],$data['txt_user'],$data['tipoequipo'],$data['office'],$data['windows'],$data['idequipo']);
    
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
      ,[dpto_cuenta]
      ,[area])
VALUES(?,?,?,?,?,?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),1,$data['idequipo'],$data['responsable_lap'],1,$data['txt_user'],$data["canvasdata"],$datox,0,$data["dptocuenta"],$data['area']);
    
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