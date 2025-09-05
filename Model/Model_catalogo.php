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
    FROM admin.areas where estado=1
    order by  area asc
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





public function table_clientes1()
{
    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
   select *
    FROM admin.subareas s
    inner join admin.areas a  on 
    a.id_area  = s.id_area 
    where s.estado=1
    order by  subarea asc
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





public function table_clientes2()
{
    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
   select *
    FROM admin.cuentas_contables  where estado=1 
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
  SELECT * 
  FROM admin.areas where estado=1  order by area asc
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


    if($data['descripcion']!='') {

$sqlx = " INSERT INTO  DPL.admin.areas
(fecha, area, estado, id_user)
      VALUES(?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['descripcion'],1,$data['txt_user']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}
}
 else {
    $Global->salir_json(2,"ERROR EN EL REGISTRO");
 }


}


public function editar($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

$sqlx = " UPDATE  DPL.admin.areas
SET
area= (?)  
WHERE [id_area]= (?) ";
$paramsx = array($data['descripcion'],$data['idmarca']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}

}


/*=============================================
TABLE CLIENTES
=============================================*/
public function table_gabinetes()
{
    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
   select *
    FROM [segu].[catalogo_gabinetes] where estado=1
    order by  id_catalogo_gabinete asc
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



public function registrar_gabinete($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

    
$sqlx = " INSERT INTO  segu.catalogo_gabinetes 
           (fecha_registro
           ,[numero]
      ,[ubicacion]
           ,[id_user]
     )
      VALUES(?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['numerog'],$data['ubicacion'],$data['txt_user']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}
}




public function editar_gabinete($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

$sqlx = " UPDATE  segu.catalogo_gabinetes 
SET
fecha_edit =(?)
 ,[numero]= (?) 
,[ubicacion]= (?)  
,id_user_edit= (?)  
WHERE [id_catalogo_gabinete]= (?) ";
$paramsx = array(date('Y-m-d H:i:s'),$data['numero'],$data['ubicacion'],$data['txt_user'],$data['idcatalogo']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}

}





/*=============================================
TABLE CLIENTES
=============================================*/
public function table_cecos()
{
    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
   select *
    FROM admin.cecos where estado=1 
    order by  ceco asc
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



public function registrar_ceco($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

if($data["descripcion"]!='' && $data["area"]!='' ) {

    
$sqlx = " INSERT INTO  admin.cecos
           (fecha_registro
           ,[ceco]
      ,[descripcion]
      ,[empresa]
      ,[cd]
           ,[id_user]
     )
      VALUES(?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['ceco'],$data['descripcion'],$data['empresa'],$data['cd'],$data['txt_user']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}
} else {
    $Global->salir_json(2,"ERROR EN EL REGISTRO");
}

}


public function editar_ceco($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

$sqlx = " UPDATE  admin.cecos
SET
fecha_edit =(?)
 ,[ceco]= (?) 
,[descripcion]= (?)  
,id_user_edit= (?)  
  ,[empresa]= (?)  
      ,[cd]= (?)  
WHERE [id_ceco]= (?) ";
$paramsx = array(date('Y-m-d H:i:s'),$data['ceco'],$data['descripcion'],$data['empresa'],$data['cd'],$data['txt_user'],$data['idcatalogo']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}

}







public function registrar1($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

if($data["descripcion"]!='' && $data["area"]!='' ) {

$sqlx = " INSERT INTO  DPL.admin.subareas
(fecha, id_area, subarea, estado, id_user)
      VALUES(?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['area'],$data['descripcion'],1,$data['txt_user']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}
}
 else {
    $Global->salir_json(2,"ERROR EN EL REGISTRO");
 }


}


public function editar1($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

$sqlx = " UPDATE  DPL.admin.subareas
SET
subarea= (?)  ,
id_area= (?)  
WHERE [id_subarea]= (?) ";
$paramsx = array($data['descripcion'],$data['area'],$data['idmarca']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}

}







public function registrar2($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

$sqlx = " INSERT INTO  DPL.admin.cuentas_contables
(fecha_registro, numcuenta, descripcion, id_user)
      VALUES(?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['ncuenta'],$data['descripcion'],$data['txt_user']);
    
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}
}


public function editar2($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

$sqlx = " UPDATE  DPL.admin.cuentas_contables
SET
descripcion= (?) 
 ,numcuenta= (?)  
WHERE [id_cuenta_contable]= (?) ";
$paramsx = array($data['descripcion'],$data['ncuenta'],$data['idmarca']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}

}




public function eliminar_area($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

$sqlx = " UPDATE  DPL.admin.areas
SET
fecha_edit =(?)
,estado=0
,id_user_edit=(?)
WHERE [id_area]= (?) ";
$paramsx = array(date('Y-m-d H:i:s'),$data['txt_user'],$data['txt_id']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}

}



public function eliminar_subarea($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

$sqlx = "  UPDATE  DPL.admin.subareas
SET
fecha_edit =(?)
,estado=0
,id_user_edit=(?)
WHERE [id_subarea]= (?)   ";
$paramsx = array(date('Y-m-d H:i:s'),$data['txt_user'],$data['txt_id']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}

}



public function eliminar_ceco($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

    
$sqlx = " UPDATE  admin.cecos
SET
fecha_edit =(?)
,estado=0
,id_user_edit=(?)
WHERE [id_ceco]= (?) ";
$paramsx = array(date('Y-m-d H:i:s'),$data['txt_user'],$data['txt_id']);

$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
    //die(print_r(sqlsrv_errors(), true));  
    $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {
    $Global->salir_json(1,"");
}

}



public function eliminar_ccontable($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

    $sqlx = " UPDATE  DPL.admin.cuentas_contables
    SET
fecha_edit =(?)
,estado=0
,id_user_edit=(?)
    WHERE [id_cuenta_contable]= (?) ";
    
$paramsx = array(date('Y-m-d H:i:s'),$data['txt_user'],$data['txt_id']);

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