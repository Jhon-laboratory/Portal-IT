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
   select *
    FROM [IT].[marcas] where estado=1
    order by  marca desc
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

    
$sqlx = " INSERT INTO [IT].[marcas] 
           (fecha
           ,[marca]
      ,[tipo]
      ,[estado]
           ,[id_user]
     )
      VALUES(?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['marca_nombre'],$data['tipo'],1,$data['txt_user']);
    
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

$sqlx = " UPDATE  [IT].[marcas]
SET
 [fecha]= (?) 
 ,[marca]= (?)  
,[tipo]= (?)  
,[estado]= (?)  
,id_user= (?)  
WHERE [id_marca]= (?) ";
$paramsx = array(date('Y-m-d H:i:s'),$data['marca_nombre'],$data['tipo'],1,$data['txt_user'],$data['idmarca']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {
    $Global->salir_json(1,"");

}

}





public function eliminar_equipo($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

$sqlx = " UPDATE  [IT].[marcas]
SET
[estado]= (?)  
WHERE [id_marca]= (?) ";
$paramsx = array(0,$data['id']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {
    $Global->salir_json(1,"");

}

}



public function eliminar_modelo($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

$sqlx = " UPDATE  [IT].[modelos]
SET
[estado]= (?)  
WHERE [id_modelo]= (?) ";
$paramsx = array(0,$data['id']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {
    $Global->salir_json(1,"");

}

}
public function table_modelos()
{
    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
   select *
    FROM [IT].[modelos] where estado=1
    order by  [modelo] asc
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




public function registrar_modelo($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

    
$sqlx = " INSERT INTO [IT].[modelos] 
           (fecha
           ,[id_marca]
      ,[modelo]
      ,[estado]
           ,[id_user]
     )
      VALUES(?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['idmarca'],$data['txt_modelo'],1,$data['txt_user']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}

}



public function editar_modelo($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

$sqlx = " UPDATE  [IT].[modelos]
SET
 [fecha]= (?) 
 ,[modelo]= (?)  
,[estado]= (?)  
,id_user= (?)  
WHERE [id_modelo]= (?) ";
$paramsx = array(date('Y-m-d H:i:s'),$data['txt_modelo'],1,$data['txt_user'],$data['log_id_modelo']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
  
} else {
    $Global->salir_json(1,"");

}

}



}
?>