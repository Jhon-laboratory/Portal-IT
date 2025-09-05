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
        $sqlconcat = "	and ( (SELECT top 1 [IT].nomina.Nombre_trabajador  FROM  [IT].nomina WHERE [IT].nomina.Cedula    = it.licencias.cedula )
         like '%".$busqueda."%' 
                or  (SELECT top 1 [IT].nomina.Cedula  FROM  [IT].nomina WHERE [IT].nomina.Cedula    = it.licencias.cedula ) like '%".$busqueda."%' ) ";
            } else {
                $sqlconcat = '  ';
            }


    $sql         = " 
   select it.licencias.*, 
    (SELECT top 1 [IT].nomina.Nombre_trabajador  FROM  [IT].nomina WHERE [IT].nomina.Cedula    = it.licencias.cedula ) as responsable
     ,  [IT].[licencias].pais as pais_id, p.nombre AS pais_nombre, p.icono AS pais_icono
    FROM [IT].[licencias] 
        LEFT JOIN IT.paises_pt p ON [IT].[licencias].pais = p.id 
    where [IT].[licencias].estado=1   $sqlconcat 
    order by  id_licencia desc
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
   select it.licencias.*, 
    (SELECT top 1 [IT].nomina.Nombre_trabajador  FROM  [IT].nomina WHERE Cedula    = it.licencias.cedula ) as responsable,
    FROM [IT].[licencias] where estado=1
    order by  id_licencia desc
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

$sqlx = " INSERT INTO [IT].[licencias] 
           (fecha_registro
           ,[estado]
      ,[almacen]
      ,[tipo]
      ,[usuario]
      ,cedula
           ,[id_usuario]
,pais
     )
      VALUES(?,?,?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['txt_estado'],$data['almacen'],$data['tipo'],$data['usuariores'],
    $data['cedula'],$data['txt_user'],$data['pais']);
    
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

$sqlx = " UPDATE  [IT].[licencias] 
SET
 [fecha_modificacion]= (?) 
 ,[estado]= (?)  
,[almacen]= (?)  
,[tipo]= (?)  
,[usuario]= (?)  
,[cedula]= (?)  
,id_usuario= (?)  
,[pais]= (?)
WHERE [id_licencia]= (?) ";
$paramsx = array(date('Y-m-d H:i:s'),$data['txt_estado'],$data['almacen'],$data['tipo'],
$data['usuariores'],$data['cedula'],$data['txt_user'],$data['pais'],$data['idlicencia']);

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



}
?>