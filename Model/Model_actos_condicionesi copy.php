<?php
class ModelCliente
{
/*=============================================
TABLE CLIENTES
=============================================*/
public function table_estanteriaracks($busqueda,$busqueda2)
{
    $conn      = conexionSQL();
    $data        = array();

@session_start();
$subarea = $_SESSION["subarea"];
 $area = $_SESSION["area"];
 $sqlconcat = '  ';

        if($_SESSION["gb_perfil"]==12){//ANALISTA COMPRAS
      //Compras , veo todo , 0 filtro de area
}

if($_SESSION["gb_perfil"]==13){//Aprobador
    $sqlconcat =   $sqlconcat ."	and f.subarea =$subarea ";
}

if($_SESSION["gb_perfil"]==14){//Autorizador
    $sqlconcat =   $sqlconcat ."	and f.area =$area ";

}

if($_SESSION["gb_perfil"]==15){//Gerencia
}

if($_SESSION["gb_perfil"]==16){//Contabilidad
    $sqlconcat =   $sqlconcat ."	and fd.estado>2 ";

}

    if($busqueda!='' or $busqueda <> null){
        $sqlconcat =   $sqlconcat ."	and fd.estado=$busqueda ";
     }
     
    if($busqueda2!='' or $busqueda2 <> null){
        $sqlconcat =   $sqlconcat . "	and f.area =$busqueda2 ";

     }

     else {
     }

$sql         = " 
	select    CONVERT(VARCHAR(12), f.fecha, 120) as fecha_label
      ,id_factura_detalle
      , prioridad, a.area, s.subarea, monto_total, comentarios, f.id_user, f.fecha_registro, e.estado,
      orden_compra , factura , proveedor , color
  FROM DPL.admin.factura_detalle fd 
  inner join admin.factura f on
  f.id_factura = fd.id_factura 
  inner join admin.areas a  on
  a.id_area  = f.area 
  inner join admin.subareas s on
  s.id_subarea = f.subarea 
  inner join admin.estados e  on
  e.id_estado  = fd.estado 
  where id_factura_detalle>=0  
    $sqlconcat 
    order by  fd.id_factura_detalle desc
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


public function table_facturassri($busqueda,$busqueda2)
{
    $conn      = conexionSQL();
    $data        = array();

@session_start();
$subarea = $_SESSION["subarea"];
 $area = $_SESSION["area"];
 $sqlconcat = '  ';

        if($_SESSION["gb_perfil"]==12){//ANALISTA COMPRAS
      //Compras , veo todo , 0 filtro de area
}
/*
if($_SESSION["gb_perfil"]==13){//Aprobador
    $sqlconcat =   $sqlconcat ."	and f.subarea =$subarea ";
}

if($_SESSION["gb_perfil"]==14){//Autorizador
    $sqlconcat =   $sqlconcat ."	and f.area =$area ";

}

if($_SESSION["gb_perfil"]==15){//Gerencia
}

if($_SESSION["gb_perfil"]==16){//Contabilidad
}*/

    if($busqueda!='' or $busqueda <> null){
        $sqlconcat =   $sqlconcat ."	and fd.estado=$busqueda ";
     }
     
    if($busqueda2!='' or $busqueda2 <> null){
        $sqlconcat =   $sqlconcat . "	and f.area =$busqueda2 ";

     }

     else {
     }

     $sqlconcat = '';
$sql         = " 
	select   *
  FROM DPL.facturassri.facturacabecera fd 
  where id>0  
    $sqlconcat 
    order by  id desc
";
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



public function cargar_cecos($dato)
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select *
         from [admin].cecos
         where ceco like '%$dato%' or descripcion like '%$dato%'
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



public function cargar_rucs($dato)
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select *
         from [portal_compras].proveedores
         where ruc like '%$dato%' or razon_social like '%$dato%'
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





public function cargar_ccontable($dato)
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select *
         from [admin].cuentas_contables
         where numcuenta like '%$dato%' or  descripcion like '%$dato%'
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



public function validar_ruc($dato)
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select *
         from [admin].factura_detalle
         where num_autorizacion = '$dato'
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




public function registrar($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();
       
date_default_timezone_set('America/Guayaquil');
$fechaadd = date('Y-m-d-h-i-s');
$fecha=date('Y-m-d H:i:s');

$sqlx = "
INSERT INTO DPL.admin.factura
(fecha_registro,
prioridad, fecha, area, subarea, monto_total, comentarios, id_user,  estado, gerencia)
VALUES(?,?,?,?,?,?,?,?,?,?) ;";
    $paramsx = array($fecha,$data['prioridad'],$data['fechafact'], $data['area'], $data['subarea'],$data['montototal'],$data['comentarios'],$data['txt_user'],1,$data['requieregg']);
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
   $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
    
} else {
    // se guardó, por lo que enviamos detalle de facturas
    
    //OBTENEMOS ID
$id_factura=0;
$sql         = " 
    SELECT top 1 id_factura
    FROM  DPL.admin.factura where  CAST(prioridad AS VARCHAR(MAX)) ='".$data['prioridad']."' and id_user='".$data['txt_user']."' 
      and   CAST(comentarios AS VARCHAR(MAX))='".$data['comentarios']."'  order by id_factura desc
  ";

  //echo $sql;
      $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
      while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
 $id_factura= $fila['id_factura'];
      }

    //guardamos detalle de lo demás..
    $x=0;
    $x=count($data['rsocial']);


    
    for ($i=0; $i <($x); $i++) { 
        # code...
        $valortotal ='';
        if ($data['rsocial'][$i] != '') {

            ////COMENTAMOS EL ARCHIVO PORQUE NO EXISTE DE ESTA FACTURA, TODO ESTA EN SQLTEMP.

            /*
$valortotal='';
$z=0;
$z=count($data['file-upload'.$i]);

for ($y=0; $y <($z)-1; $y++) { 
    # code...

    if (isset($_FILES['file-upload'.$i]["type"][$y])) {
   

    if ($_FILES["file-upload".$i]["type"][$y] != "") {
    if (move_uploaded_file($_FILES["file-upload".$i]["tmp_name"][$y], "../docs/".$fechaadd.$_FILES['file-upload'.$i]['name'][$y])) {
        //more code here...
        $valortotal =   $valortotal  . "docs/".$fechaadd.$_FILES['file-upload'.$i]['name'][$y] .'|*';
    } else {
        $valortotal = 0;
    }
    
} else {
}

} else {
// Maneja el caso en que no se haya subido ningún archivo
//echo "No se han subido archivos.";
}
}*/


    ////BUSCAMOS LOS DE ESTA FACTURA, EN TABLA TEMP
    
    $valortotal='';
    $sql         = " 
        SELECT *
        FROM  DPL.admin.temp_archivos where  num='".$i."' 
      ";
    
      //echo $sql;
          $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
          while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
     $valortotal= $valortotal. $fila['ruta'].'|*';
          }
    

$sqlx = "
INSERT INTO DPL.admin.factura_detalle
( fecha_registro, id_factura, razon_social, orden_compra, ruc, proveedor, factura, total, concepto,archivos,num_autorizacion)
VALUES(?,?,?,?,?,?,?,?,?,?,?) ;";
    $paramsx = array($fecha,$id_factura,$data['rsocial'][$i],$data['numoc'][$i]
    ,$data['ruc'][$i],$data['proveedor'][$i],$data['numfact'][$i]
    ,$data['totalfact'][$i],$data['concepto'][$i],$valortotal,$data['numauto'][$i]);
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
   $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {

    /////BORRAMOS LO TEMP DE ESA ITERACION
    

$sqlx = "
DELETE from DPL.admin.temp_archivos where num=?;";
    $paramsx = array($i);
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
} else {
}


///obtenemos ID FACT DETALLE
$id_facturadetalle=0;
$sql         = " 
    SELECT top 1 id_factura_detalle
    FROM  DPL.admin.factura_detalle where  id_factura=$id_factura  order by id_factura_detalle desc
  ";

  /*
   CAST(orden_compra AS VARCHAR(MAX)) ='".$data['numoc'][$i]."' and  CAST(ruc AS VARCHAR(MAX))='".$data['ruc'][$i]."' 
    and  CAST(factura AS VARCHAR(MAX))='".$data['factura'][$i]."' and
    */

  //echo $sql;
      $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
      while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
 $id_facturadetalle= $fila['id_factura_detalle'];
      }

    ///SE GUARDÓ EL DETALLE, POR LO QUE OBTENGO EL ID-> PROCEDO A GUARDAR EL CECO
    
$z=0;
$z=count($_REQUEST['ceco'.$i]);

for ($y=0; $y <($z); $y++) { 
    # code...

    if (isset($_REQUEST['ceco'.$i][$y])) {
   

        $sqlx = "
        INSERT INTO DPL.admin.factura_cecos
(ceco, porcentaje, id_factura_detalle)
        VALUES(?,?,?) ;";
            $paramsx = array($_REQUEST['ceco'.$i][$y],$_REQUEST['cecoporc'.$i][$y],$id_facturadetalle);
        $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
           $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }
        
        

} else {
// Maneja el caso en que no se haya subido ningún archivo
//echo "No se han subido archivos.";
}
}


}
        }

}
$Global->salir_json(1,"");

}
}





public function editar($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();

    $iduser = $data['txt_user'];
    $iduserauto = $data['txt_user'];
    $idusercont = $data['txt_user'];
/*
    $sqlx = "update [admin].[factura] set
    [fecha_edicion]= (?) 
    ,[estado]= (?)  
    ,id_user_edit= (?)  
    WHERE [id_factura]= (?) ";
       $paramsx = array(date('Y-m-d H:i:s'),$data['estado'][0],$iduser,$data['facturaid']);
       
        $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
            if (sqlsrv_execute( $stmtx ) === false) {
               $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
            } else {
            }
            */
            
///para el archivo en caso que sea enviado


$valortotal='N/A';
$z=0;
$i='';
$z=count($data['file-upload'.$i]);
$fechaadd = date('Y-m-d-h-i-s');

for ($y=0; $y <($z)-1; $y++) { 
    # code...

    if (isset($_FILES['file-upload'.$i]["type"][$y])) {
   /*
        ///vaciamos bbdd cecos
        $sqlx = "
       delete from DPL.admin.factura_cecos
where id_factura_detalle = ? ;";
            $paramsx = array($data['factura'][0]);
        $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
          // $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }
        
        
/*
        ///
        $valortotal='';

    if ($_FILES["file-upload".$i]["type"][$y] != "") {
    if (move_uploaded_file($_FILES["file-upload".$i]["tmp_name"][$y], "../docs/".$fechaadd.$_FILES['file-upload'.$i]['name'][$y])) {
        //more code here...
        $valortotal =   $valortotal  . "docs/".$fechaadd.$_FILES['file-upload'.$i]['name'][$y] .'|*';


        ///si se movio archivo de ceco, leerlo

        
require_once('../pages/vendor/php-excel-reader/excel_reader2.php');
require_once('../pages/vendor/SpreadsheetReader.php');
$allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
  
  if(in_array($_FILES["file-upload".$i]["type"][$y],$allowedFileType)){

    

    $targetPath = "../docs/".$fechaadd.$_FILES['file-upload'.$i]['name'][$y];
    //move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);
    
    $Reader = new SpreadsheetReader($targetPath);
    $sheetCount = count($Reader->sheets());
    for($i=0;$i<$sheetCount;$i++)
    {
        $Reader->ChangeSheet($i);
        
        foreach ($Reader as $Row)
        {
       //     RUC O CI	NOMBRE/RS	FECHA(año-mes-dia)	VENTA $	#FACT

          $ceco = "";
          if(isset($Row[0])) {
             $ceco = $Row[0];
          }
           $porcentaje = "";      
            if(isset($Row[1])) {
                $porcentaje = $Row[1];
            }

            if ($ceco=='CECO' or $ceco=='ceco'){
            } else {

                
        $sqlx = "
        INSERT INTO DPL.admin.factura_cecos
(ceco, porcentaje, id_factura_detalle)
        VALUES(?,?,?) ;";
            $paramsx = array($ceco,$porcentaje,$data['factura'][0]);
        $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
           $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }
        
        

   }
  } //FIN PARA ACTUALIZAR


          }
//dos } comentados
     
//echo "<script>location.href='?opc=estadistica'</script>";  


        }/// fin foreach


    } else {
        $valortotal = 0;
    }
    
} else {
}

*/
} else {
// Maneja el caso en que no se haya subido ningún archivo
//echo "No se han subido archivos.";
}
}


$z=0;
$z=count($_REQUEST['factura']);

for ($y=0; $y <($z); $y++) { 
    # code...
    $datoadd='';
        if(isset($data["ccontable"])) {
$datoadd=",[cuenta_contable]= '".$data['ccontable']."'  ";
        }

        if(isset($data["contabletipo"])) {
$datoadd= $datoadd . ",[tipo_gasto]= '".$data['contabletipo']."'  ";
            
        }
$sqlx = "update [admin].[factura_detalle] set
[fecha_edicion]= (?) 
,observaciones=(?)
,[estado]= (?)  
,[ceco_archivo]= (?)  
$datoadd
,id_user_aprueba= (?)  
,id_user_autoriza= (?)  
,id_user_contable= (?)  
WHERE [id_factura_detalle]= (?) ";
   $paramsx = array(date('Y-m-d H:i:s'),$data['observaciones'][$y],$data['estado'][$y],$valortotal,$iduser,$iduserauto,$idusercont,$data['factura'][$y]);
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
           $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }
    
}


if(isset($_POST['ceco'])) {
$z=count($_REQUEST['cecoid']);
    
    for ($y=0; $y <($z); $y++) { 
        # code...

    $sqlx = "update [admin].[factura_cecos] set
    [fecha_edicion]= (?) 
    ,ceco=(?)
    ,[porcentaje]= (?)  
    ,id_user_edit= (?)  
    WHERE [id_factura_cecopk]= (?) ";
       $paramsx = array(date('Y-m-d H:i:s'),$data['ceco'][$y],$data['cecoporc'][$y],$iduser,$data['cecoid'][$y]);
       
        $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
            if (sqlsrv_execute( $stmtx ) === false) {
               $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
            } else {
            }
    }
    }

$Global->salir_json(1,"");


}





public function cargar_areas()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select * from admin.areas
    order by  area asc
";
    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $contador=$contador+1;
     $data[]   = $fila;
    }

    $data['totalfila']=$contador;
    return $data;
}




public function cargar_subareas($dato)
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select * from admin.subareas where id_area =?
    order by  subarea asc
";
$paramsx = array($dato);

    $resultado   = sqlsrv_query($conn, $sql, $paramsx);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $contador=$contador+1;
     $data[]   = $fila;
    }

    $data['totalfila']=$contador;
    return $data;
}



public function cargar_estados()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select * from admin.estados
    order by  id_estado asc
";
    $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
        
$contador=0;
    while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
        $contador=$contador+1;
     $data[]   = $fila;
    }

    $data['totalfila']=$contador;
    return $data;
}









public function borrartemp($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();
/*
    $iduser = $data['txt_user'];
    $iduserauto = $data['txt_user'];
    $idusercont = $data['txt_user'];
*/
    $sqlx = "delete from [admin].[temp_archivos] 
    WHERE  CAST([ruta] AS VARCHAR(MAX))= (?) ";
       $paramsx = array($data);
       
        $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
            if (sqlsrv_execute( $stmtx ) === false) {
               $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
            } else {
            }

$Global->salir_json(1,"");


}





}
?>