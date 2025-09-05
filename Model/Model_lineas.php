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
        $consulta=" plan_linea, it.lineas.linea, id_linea, operadora, addon ";
        $sqljoin = "  inner join it.transaccional on
            it.transaccional.linea= it.lineas.id_linea ";
	
            $sqlgroup="group by plan_linea, it.lineas.linea, id_linea, operadora, addon ";

        $sqlconcat = "and ( it.transaccional.responsable_num like '%".$busqueda."%'  and it.transaccional.estado=1 and it.transaccional.historico=0 and it.transaccional.tipo=2)
                or  (SELECT top 1 [IT].nomina.Nombre_trabajador  FROM  [IT].nomina WHERE Cedula    = (
        select top 1 responsable_num 
        FROM [IT].[transaccional]
        where linea=it.transaccional.linea and estado=1 and historico=0 and tipo=2
        order by it.transaccional.fecha_registro desc ) ) like '%".$busqueda."%' ";
            } else {
                $sqlconcat = '  ';
                $sqljoin = '';
                $sqlgroup = '';
                $consulta = " * ";
            }
          
    $sql         = " 

    		 select $consulta 
     ,  [IT].[lineas].pais as pais_id, p.nombre AS pais_nombre, p.icono AS pais_icono

    FROM [IT].[lineas] 
        LEFT JOIN IT.paises_pt p ON [IT].[lineas].pais = p.id 
   
        $sqljoin 
	where [IT].[lineas].estado ='Activo'
       $sqlconcat 
      $sqlgroup
    order by  [IT].[lineas].linea asc

";

//echo $sql;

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

$sqlx = " INSERT INTO [IT].[lineas]
           ([fecha_registro]
           ,[plan_linea]
           ,[linea]
           ,[fecha_compra]
           ,[ceco]
           ,[empresa]
           ,[ciudad]
           ,[estado]
,pais
,operadora
,addon
           ,[id_user])
      VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
    $paramsx = array(date('Y-m-d H:i:s'),$data['plan'],$data['linea'],$data['fecha_lap']
    ,$data['ceco_lap'],$data['empresa'],$data['ciudad'],'Activo',$data['pais'],$data['operadora'],$data['addon'],$data['txt_user']);
    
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

$sqlx = " UPDATE  [IT].[lineas]
SET
[fecha_edicion]=(?)
,[plan_linea]= (?) 
,[linea]= (?) 
 ,[fecha_compra]= (?)  
,[ceco]= (?)  
,[empresa]= (?)  
,[ciudad]= (?)  
,[estado]= (?)  
,id_user= (?)  
,[pais]= (?)
,[operadora]= (?)
,[addon]= (?)
WHERE [id_linea]= (?) ";
    $paramsx = array(date('Y-m-d H:i:s'),$data['plan'],$data['linea'],$data['fecha_lap']
    ,$data['ceco_lap'],$data['empresa'],$data['ciudad'],$data['estado'],$data['txt_user'],
    $data['pais'],$data['operadora'],$data['addon'],$data['idlinea']);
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