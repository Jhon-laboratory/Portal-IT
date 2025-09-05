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
 $gb_id_user = $_SESSION["gb_id_user"];
 $sqlconcat = '  ';

        if($_SESSION["gb_perfil"]==12){//ANALISTA COMPRAS
      //Compras , veo todo , 0 filtro de area
    $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user and fd.estado in (2) ";
}

if($_SESSION["gb_perfil"]==13){//Aprobador
    $sqlconcat =   $sqlconcat ."	and f.subarea =$subarea and fd.estado=1 ";
}

if($_SESSION["gb_perfil"]==14){//Autorizador
    //$sqlconcat =   $sqlconcat ."	and f.area =$area  and (fd.estado=1 or fd.estado=3)";
    $sqlconcat =   $sqlconcat ."	and f.area =$area  and (fd.estado=1 and  f.subarea=0  or
     fd.estado=3 )";

}

if($_SESSION["gb_perfil"]==15){//Gerencia
    $sqlconcat =   $sqlconcat ."	and f.gerencia=1 and fd.estado>3 ";
}

if($_SESSION["gb_perfil"]==16){//Contabilidad
    $sqlconcat =   $sqlconcat ."	and fd.estado in (4,5) ";

}

if($_SESSION["gb_perfil"]==17){//ANALISTA COMPRAS
    //Compras , veo todo , 0 filtro de area
  $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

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
	select    CONVERT(VARCHAR(20), fd.fecha_fact, 120) as fecha_label
      ,  CONVERT(VARCHAR(20), fd.fecha_registro, 120) as fecha_registrolabel
      ,id_factura_detalle
      , prioridad, a.area, s.subarea, fd.total, comentarios, f.id_user, f.fecha_registro, e.estado,
      orden_compra , factura , proveedor , color, f.area as areaid, f.subarea  as subareaid, fd.estado as estadofact, gerencia, etapa
  FROM DPL.admin.factura_detalle fd 
  inner join admin.factura f on
  f.id_factura = fd.id_factura 
  inner join admin.areas a  on
  a.id_area  = f.area 
  left join admin.subareas s on
  s.id_subarea = f.subarea 
  inner join admin.estados e  on
  e.id_estado  = fd.estado 
  where id_factura_detalle>=0  
    $sqlconcat 
    order by  fd.id_factura_detalle asc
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



public function cargar_cecos($dato,$dato1)
{

    $conn      = conexionSQL();
    $data        = array();
    if($dato1!='') {
        $unir =" CAST(empresa AS VARCHAR(MAX)) ='".$dato1."' ";

    } else {
        $unir =" CAST(empresa AS VARCHAR(MAX)) ='Logiran' ";
    }
    $sql         = " 
    select *
         from [admin].cecos where    $unir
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



public function cargar_cecos2($dato,$dato1)
{

    $conn      = conexionSQL();
    $data        = array();
    if($dato1!='') {
        $unir =" CAST(empresa AS VARCHAR(MAX)) ='".$dato1."' ";

    } else {
        $unir =" CAST(empresa AS VARCHAR(MAX)) ='Logiran' ";
    }
    $sql         = " 
    select *
         from [admin].cecos where    $unir  and estado=1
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





public function cargar_ccontable()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select *
         from [admin].cuentas_contables where estado=1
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
$tipofact ='';
if($_SESSION["gb_perfil"]==12){
$tipofact =1;
}

if($_SESSION["gb_perfil"]==17){
$tipofact =2;    
}



$sqlx = "
INSERT INTO DPL.admin.factura
(fecha_registro,
prioridad, fecha, area, subarea, monto_total, comentarios, id_user,  estado, gerencia,tipo_factura)
VALUES(?,?,?,?,?,?,?,?,?,?,?) ;";
    $paramsx = array($fecha,$data['prioridad'],$data['fechafact'], $data['area'], $data['subarea'],$data['montototal'],$data['comentarios'],$data['txt_user'],1,$data['requieregg'],$tipofact);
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


///ejecutamos query de ceco+csv



$valortotal='N/A';
$z=0;
$w='';
$z=count($data['file-ceco'.$i]);

$cargarceco1x1=0;
for ($y=0; $y <($z)-1; $y++) { 
    # code...

    if (isset($_FILES['file-ceco'.$i]["type"][$y])) {
        $valortotal='';

    if (move_uploaded_file($_FILES["file-ceco".$i]["tmp_name"][$y], "../docs/".$fechaadd.$_FILES['file-ceco'.$i]['name'][$y])) {
        //more code here...
        $valortotal =   $valortotal  . "docs/".$fechaadd.$_FILES['file-ceco'.$i]['name'][$y] .'|*';
    


////INICIO CECO CSV
$filename="../docs/".$fechaadd.$_FILES['file-ceco'.$i]['name'][$y];


if (($handle = fopen($filename, 'r')) !== FALSE) {
    stream_filter_prepend($handle, 'convert.iconv.ISO-8859-1/UTF-8');
    while (($datax = fgetcsv($handle, 10000, ',')) !== FALSE) {
            foreach ($datax as $index => $value) {
                $Row = explode(';',$value);
              
                $ceco = "";
                if(isset($Row[0])) {
                   $ceco = $Row[0];
                }
                 $porcentaje = "";      
                  if(isset($Row[1])) {
                      $porcentaje = $Row[1];
                  }



                  if ($ceco=='CECO' or $ceco=='ceco'  or $ceco=='ceco ' or $ceco=='CECO ' or   $porcentaje=='PORCENTAJE' or $porcentaje=='porcentaje' or  $porcentaje=='PORCENTAJE ' or $porcentaje=='porcentaje '  ){
                } else {
    
                    
            $sqlx = "
            INSERT INTO DPL.admin.factura_cecos
    (ceco, porcentaje, id_factura_detalle)
            VALUES(?,?,?) ;";
                $paramsx = array($ceco,$porcentaje,$id_factura);
            $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
            if (sqlsrv_execute( $stmtx ) === false) {
               $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
            } else {
$cargarceco1x1=1;

            }
       }

                }
            
        }
        fclose($handle);
    } else {
        echo "Error al abrir el archivo.";
    }


} else {
// Maneja el caso en que no se haya subido ningún archivo
//echo "No se han subido archivos.";
}
}
}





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
    $useridbusc = $_SESSION["gb_id_user"];
    $iduser = $_SESSION["gb_id_user"];
    $valortotal='';
    $sql         = " 
        SELECT *
        FROM  DPL.admin.temp_archivos where  num='".$i."'   and id_user =$useridbusc   ";
    
      //echo $sql;
          $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
          while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
     $valortotal= $valortotal. $fila['ruta'].'|*';
          }
    
         $disco='0';
         $placa='0';

          if(isset($data["disco"])) {
            $disco= $data['disco'][$i];
                    }

                    if(isset($data["placa"])) {
                        $placa= $data['placa'][$i];
                    }

                    $fechaOriginal = $data['fechafactdetalle'][$i];
$fechax = new DateTime($fechaOriginal);
$fechaFormateada = $fechax->format('Y-m-d H:i:s');

$sqlx = "
INSERT INTO DPL.admin.factura_detalle
( fecha_registro, id_factura, razon_social, orden_compra, ruc, proveedor, factura, total, 
 concepto,archivos,num_autorizacion,fecha_fact,disco,placa)
VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?) ;";
    $paramsx = array($fecha,$id_factura,$data['rsocial'][$i],$data['numoc'][$i]
    ,$data['ruc'][$i],$data['proveedor'][$i],$data['numfact'][$i]
    ,$data['totalfact'][$i],$data['concepto'][$i],$valortotal,$data['numauto'][$i],$fechaFormateada,$disco,$placa);
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
   $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
} else {

    /////BORRAMOS LO TEMP DE ESA ITERACION
    

$sqlx = "
DELETE from DPL.admin.temp_archivos where num=? and id_user=? ;";
    $paramsx = array($i,$_SESSION["gb_id_user"]);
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
    
    

if($cargarceco1x1!=0) {
    //SI EXISTE DATA EN EXCEL, NO HACEMOS NADA, CASO CONTRARIO, HACEMOS LO DE ABAJO
}
else {
//vaciamos cecos
$sqlx = "update [admin].[factura_cecos] set
[fecha_edicion]= (?) 
,estado=0
,id_user_edit= (?)  
WHERE [id_factura_cecopk]= (?) ";
   $paramsx = array(date('Y-m-d H:i:s'),$iduser,$data['cecoid'][$y]);
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
           $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }



$z=0;
$z=count($_REQUEST['ceco'.$i]);

//inicio for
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
///fin for
}

///FIN CADA ITERACION, SE ENVIA MAIL
$areaid = $data['area'];
$subareaid= $data['subarea'];
$emailcc = $_SESSION['gb_email'];
$concatsql1 = '';

if ($subareaid!=0 or $subareaid>0){
    //debe lleagr a APOBADOR
    $datox1='13';
    $emailcc = '';
    $concatsql1 = " and subarea=$subareaid ";
} else {
    //debe lleagr a AUTORIZADOR
    $datox1='14';
}
$correosenviar='proyectosecuador@ransa.net; ';
$sql         = " SELECT gb_email FROM  dbo.gb_usuarios where  gb_id_perfil =$datox1 and area=$areaid  $concatsql1 ";
      $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
      while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
 $correosenviar= $correosenviar. $fila['gb_email'] .'; ';
      }

$idfact=$id_facturadetalle;
$to = $correosenviar; // Dirección de correo del destinatario
//$to = 'sseguras@ransa.net; jceflav@ransa.net'; // Dirección de correo del destinatario
$subject = 'Nueva Factura Registrada #'.$idfact; // Asunto del correo

// Variables dinámicas
$contenidoPersonalizado = 'Esta es una notificación de que la Factura # '.$idfact.' ha sido registrada.<br>
Para acceder a ella, por favor, haz clic en el siguiente enlace:
 <a href="https://ransa-seguro.com/Portal-Facturacion/pages/global/index.php?opc=ver_factura&dato='.$idfact.'">>Clic aquí<</a>';
$fechaEnvio = date('d/m/Y');
///    http://192.168.100.192
//     https://ransa-seguro.com/Portal-Facturacion/
//<a href="https://ransa-seguro.com/Portal-Facturacion/pages/global/index.php?opc=ver_factura&dato='.$idfact.'">>Clic aquí<</a>';
//<a href="http://192.168.100.192/Portal-Facturacion/pages/global/index.php?opc=ver_factura&dato='.$idfact.'">>Clic aquí<</a>
// Plantilla HTML
$message = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correo Electrónico</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
        }
        p {
            color: #555;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #aaa;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hola equipo!</h1>
        ' . $contenidoPersonalizado . '
        <p>RUC: ' . $data['ruc'][$i] . '</p>
        <p>Proveedor: ' . $data['proveedor'][$i] . '</p>
        <p>Total: ' . $data['totalfact'][$i] . '</p>
        <p>Concepto/Detalle: ' . $data['concepto'][$i] . '</p>
        <p>Fecha: ' . $data['fechafactdetalle'][$i] . '</p>
        <p>¡Gracias por tu atención!</p>
        <div class="footer">
            <p>Este es un correo automático generado por PORTALDEFACTURACION-RANSAECUADOR, por favor no responder.</p>
        </div>
    </div>
</body>
</html>
';

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= 'Cc: ' . $emailcc . "\r\n"; // Aquí se añade la dirección en copia
$headers .= 'From: proyectosecuador@ransa.net' . "\r\n" . // Remitente
           'Reply-To: proyectosecuador@ransa.net' . "\r\n" . // Responder a
           'X-Mailer: PHP/' . phpversion(); // Información del cliente de correo

           
// Enviar el correo
if(mail($to, $subject, $message, $headers)) {
    //echo 'El correo ha sido enviado';
} else {
    //echo 'El correo no pudo ser enviado';
}
///fin correo....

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

    $iduser =0;// $data['txt_user'];

    $fechaadd = date('Y-m-d-h-i-s');
    $fechaupdate=date('Y-m-d H:i:s');
    $useridbusc  = $_SESSION["gb_id_user"];
    $factidpk=$data['facturaid'];
    
    $sqlconcat='';
  if($_SESSION["gb_perfil"]==13){//Aprobador
    $sqlconcat= $sqlconcat. ",[id_user_aprueba]= '".$data['txt_user']."'  ";
    $sqlconcat= $sqlconcat. ",[fecha_aprueba]= '".$fechaupdate."'  ";
  }
  
  if($_SESSION["gb_perfil"]==14){//Autorizador
    $sqlconcat= $sqlconcat. ",[id_user_autoriza]= '".$data['txt_user']."'  ";
    $sqlconcat= $sqlconcat. ",[fecha_autoriza]= '".$fechaupdate."'  ";
  }
  
  if($_SESSION["gb_perfil"]==15){//Gerencia
    $sqlconcat= $sqlconcat. ",[id_user_gg]= '".$data['txt_user']."'  ";
    $sqlconcat= $sqlconcat. ",[fecha_gg]= '".$fechaupdate."'  ";
  }
  
  if($_SESSION["gb_perfil"]==16){//Contabilidad
    $sqlconcat= $sqlconcat. ",[id_user_contable]= '".$data['txt_user']."'  ";
    $sqlconcat= $sqlconcat. ",[fecha_contable]= '".$fechaupdate."'  ";
  }


$valortotal='N/A';
$z=0;
$i='';
$z=count($data['file-upload'.$i]);

$cargarceco1x1=0;
for ($y=0; $y <($z)-1; $y++) { 
    # code...

    if (isset($_FILES['file-upload'.$i]["type"][$y])) {
        ///vaciamos bbdd cecos


        /*
        $sqlx = "
        delete from DPL.admin.factura_cecos
 where id_factura_detalle = ? ;";
             $paramsx = array($data['factura'][0]);
         $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
         if (sqlsrv_execute( $stmtx ) === false) {
           // $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
         } else {
         }
*/

        $valortotal='';
        //$nombrefile=str_replace('#', '_', );
        $nombrefile = preg_replace('/[^\w\.-]/', '_', $_FILES['file-upload'.$i]['name'][$y]);

    if (move_uploaded_file($_FILES["file-upload".$i]["tmp_name"][$y], "../docs/".$fechaadd.$nombrefile)) {
        //more code here...
        $valortotal =   $valortotal  . "docs/".$fechaadd.$_FILES['file-upload'.$i]['name'][$y] .'|*';
    

////INICIO CECO CSV
$filename="../docs/".$fechaadd.$nombrefile;


///vaciamos ceco porque se envia por plantilla

//GUARDAMOS BBDD TEMP
$sqlx = "INSERT INTO DPL.admin.historico_factura_cecos
( id_factura_cecopk, id_factura_detalle, ceco, porcentaje, id_user_edit, fecha_edicion, estado, accion,fecha_registro_temp,id_user_temp)
SELECT id_factura_cecopk, id_factura_detalle, ceco, porcentaje, id_user_edit, fecha_edicion, estado,2, '".$fechaupdate."', $useridbusc
FROM DPL.admin.factura_cecos where id_factura_detalle=$factidpk and estado=1 
";
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
          // $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }


//vaciamos cecos
$sqlx = "update [admin].[factura_cecos] set
[fecha_edicion]= (?) 
,estado=0
,id_user_edit= (?)  
WHERE [id_factura_detalle]= (?) ";
   $paramsx = array(date('Y-m-d H:i:s'),$iduser,$data['facturaid']);
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
           $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }


if (($handle = fopen($filename, 'r')) !== FALSE) {
    stream_filter_prepend($handle, 'convert.iconv.ISO-8859-1/UTF-8');
    while (($datax = fgetcsv($handle, 10000, ',')) !== FALSE) {
            foreach ($datax as $index => $value) {
                $Row = explode(';',$value);

              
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
                $paramsx = array($ceco,$porcentaje,$data['facturaid']);
            $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
            if (sqlsrv_execute( $stmtx ) === false) {
               $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
            } else {
$cargarceco1x1=1;

            }
            
            
    
       }

                  


                }
            
        }
        fclose($handle);
    } else {
        echo "Error al abrir el archivo.";
    }



/*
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
        }
          } //FIN PARA ACTUALIZAR
        
////FIN CECO




        
} else {
}

*/
////FIN ARRAY LEER CECO.




} else {
// Maneja el caso en que no se haya subido ningún archivo
//echo "No se han subido archivos.";
}
}
}


///aqui recorremos sustentos


$z=0;
$z=count($_REQUEST['factura']);

for ($y=0; $y <($z); $y++) { 
    $idfactpk = $data['factura'][$y];
    # code...
    $datoadd='';
    $datofecharechazarectificaanula='';
      
      
    if($data['estado'][$y]==1){
        //rechazada
    $datofecharechazarectificaanula=",[fecha_rectificacion]= '".$fechaupdate."'   ";
    }

    if($data['estado'][$y]==2){
        //rechazada
    $datofecharechazarectificaanula=",[fecha_rechaza]= '".$fechaupdate."' ,[id_user_rechaza]= '".$useridbusc."'  ";
    }
    if($data['estado'][$y]==7){
        //rechazada
    $datofecharechazarectificaanula=",[fecha_anulada]= '".$fechaupdate."'   ";
    }

        if(isset($data["ccontable"])) {
            $datoadd=",[cuenta_contable]= '".$data['ccontable']."'  ";
                    }

        if(isset($data["contabletipo"])) {
$datoadd= $datoadd . ",[tipo_gasto]= '".$data['contabletipo']."'  ";
}

            
if(isset($data["numsap"])) {
    $datoadd= $datoadd . ",[id_sap]= '".$data['numsap']."'  ";
                
}
    
    ////BUSCAMOS LOS DE ESTA FACTURA, EN TABLA TEMP

    $useridbusc  = $_SESSION["gb_id_user"];
    $valortotal2='';
    $sql         = " 
        SELECT *
        FROM  DPL.admin.temp_archivos_sustento where  numfact='".$data['factura'][$y]."'  and id_user =$useridbusc 
      ";
    
      //echo $sql;
          $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
          while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
     $valortotal2= $valortotal2. $fila['ruta'].'|*';
          }


          if($_SESSION["gb_perfil"]==12 or $_SESSION["gb_perfil"]==17){
            ///es compras, solo cargo nuevos sustentos

            //GUARDAMOS BBDD TEMP
$sqlx = "
INSERT INTO DPL.admin.historico_factura_detalle
( id_factura_detalle, razon_social, orden_compra, ruc, proveedor, 
factura, total, ceco, concepto, fecha_registro, id_factura, archivos, fecha_edicion, id_user_aprueba,
 id_user_autoriza, id_user_contable, estado, observaciones, num_autorizacion, tipo_gasto, cuenta_contable, 
 ceco_archivo, id_user_gg, fecha_aprueba, fecha_autoriza, fecha_contable, fecha_gg, id_sap, archivo_sustentos,
  fecha_fact, archivo_rechazos, disco, placa, accion, fecha_registro_temp, id_user_temp)
  SELECT id_factura_detalle, razon_social, orden_compra, ruc, proveedor, factura, total, ceco, concepto,
   fecha_registro, id_factura, archivos, fecha_edicion, id_user_aprueba, id_user_autoriza, id_user_contable,
    estado, observaciones, num_autorizacion, tipo_gasto, cuenta_contable, ceco_archivo, id_user_gg, 
    fecha_aprueba, fecha_autoriza, fecha_contable, fecha_gg, id_sap, archivo_sustentos, fecha_fact, archivo_rechazos, disco, placa,2, '".$fechaupdate."', $useridbusc
FROM DPL.admin.factura_detalle 
 where id_factura_detalle=$factidpk 
";
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
          // $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }


            
        $fechaOriginal = $data['fechafactdetalle'];
        $fechax = new DateTime($fechaOriginal);
        $fechaFormateada = $fechax->format('Y-m-d H:i:s');

$sqlx = "update [admin].[factura_detalle] set
[fecha_edicion]= (?) 
,observaciones=(?)
,[estado]= (?)  
,[total]= (?)  
,[orden_compra]= (?)  
,[razon_social]= (?)  
,archivo_rechazos = (?)
,fecha_fact = (?)
,ruc = (?)
,proveedor = (?)
,factura = (?)
,num_autorizacion = (?)
,concepto = (?)
  $datofecharechazarectificaanula  
WHERE [id_factura_detalle]= (?) ";
   $paramsx = array($fechaupdate,$data['observaciones'][$y],$data['estado'][$y],$data['valor_total'],
   $data['orden_compra'],$data['rsocial'],$valortotal2,$fechaFormateada
   ,$data['numruc'],$data['nameproveedor'],$data['numfact'],$data['numauto'],$data['concepto'][$y],$data['factura'][$y]);
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
           $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {

    $useridbusc  = $_SESSION["gb_id_user"];
                
$sqlx = "
DELETE from DPL.admin.temp_archivos_sustento where numfact=?   and id_user =?;";
    $paramsx = array($data['factura'][$y],$useridbusc );
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
} else {
}
}

           }
          else {

            
            //GUARDAMOS BBDD TEMP
$sqlx = "
INSERT INTO DPL.admin.historico_factura_detalle
( id_factura_detalle, razon_social, orden_compra, ruc, proveedor, 
factura, total, ceco, concepto, fecha_registro, id_factura, archivos, fecha_edicion, id_user_aprueba,
 id_user_autoriza, id_user_contable, estado, observaciones, num_autorizacion, tipo_gasto, cuenta_contable, 
 ceco_archivo, id_user_gg, fecha_aprueba, fecha_autoriza, fecha_contable, fecha_gg, id_sap, archivo_sustentos,
  fecha_fact, archivo_rechazos, disco, placa, accion, fecha_registro_temp, id_user_temp)
  SELECT id_factura_detalle, razon_social, orden_compra, ruc, proveedor, factura, total, ceco, concepto,
   fecha_registro, id_factura, archivos, fecha_edicion, id_user_aprueba, id_user_autoriza, id_user_contable,
    estado, observaciones, num_autorizacion, tipo_gasto, cuenta_contable, ceco_archivo, id_user_gg, 
    fecha_aprueba, fecha_autoriza, fecha_contable, fecha_gg, id_sap, archivo_sustentos, fecha_fact, archivo_rechazos, disco, placa,2, '".$fechaupdate."', $useridbusc
FROM DPL.admin.factura_detalle 
 where id_factura_detalle=$factidpk 
";
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
          // $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }

//consultamos archivos sustentos, en caso que exista, concatenamos

$archivosustv1= '';
$sql         = " 
    SELECT archivo_sustentos FROM  dpl.admin.factura_detalle where id_factura_detalle='".$data['factura'][$y]."' ";

  //echo $sql;
      $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
      while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
 $archivosustv1= $fila['archivo_sustentos'];
}

                        
  if(strlen($archivosustv1)>4){//NO SE CARGA
    $sqlconcat= $sqlconcat. ",[archivo_sustentos]= '".$archivosustv1 . $valortotal2."'  ";
  } else if(strlen($valortotal2)>4){//NO SE CARGA
    $sqlconcat= $sqlconcat. ",[archivo_sustentos]= '".$valortotal2."'  ";
  }

  if(strlen($valortotal)>4){//SE ACTUALIZA CECO
    $sqlconcat= $sqlconcat. ",[ceco_archivo]= '".$valortotal."'  ";
  }

$sqlx = "update [admin].[factura_detalle] set
[fecha_edicion]= (?) 
,observaciones=(?)
,[estado]= (?)  
  $datofecharechazarectificaanula 
$datoadd 
$sqlconcat 
WHERE [id_factura_detalle]= (?) ";
   $paramsx = array($fechaupdate,$data['observaciones'][$y],$data['estado'][$y],$data['factura'][$y]);
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
           $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {

            $useridbusc  = $_SESSION["gb_id_user"];
                
$sqlx = "
DELETE from DPL.admin.temp_archivos_sustento where numfact=?  and id_user =?;";
    $paramsx = array($data['factura'][$y],$useridbusc);
$stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
if (sqlsrv_execute( $stmtx ) === false) {
} else {
}
}


        }
    
}



if($cargarceco1x1!=0) {
    //SI EXISTE DATA EN EXCEL, NO HACEMOS NADA, CASO CONTRARIO, HACEMOS LO DE ABAJO
}
else {
    //GUARDAMOS BBDD TEMP
$sqlx = "INSERT INTO DPL.admin.historico_factura_cecos
( id_factura_cecopk, id_factura_detalle, ceco, porcentaje, id_user_edit, fecha_edicion, estado, accion,fecha_registro_temp,id_user_temp)
SELECT id_factura_cecopk, id_factura_detalle, ceco, porcentaje, id_user_edit, fecha_edicion, estado,2, '".$fechaupdate."', $useridbusc
FROM DPL.admin.factura_cecos where id_factura_detalle=$factidpk and estado=1 
";
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
          // $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }

//vaciamos cecos
$sqlx = "update [admin].[factura_cecos] set
[fecha_edicion]= (?) 
,estado=0
,id_user_edit= (?)  
WHERE [id_factura_detalle]= (?) ";
   $paramsx = array(date('Y-m-d H:i:s'),$iduser,$data['facturaid']);
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
           $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }



if(isset($_POST['ceco'])) {

    $z=count($_REQUEST['ceco']);
    
    for ($y=0; $y <($z); $y++) { 

if(isset($data['cecoid'][$y]) && $data['cecoid'][$y]>=0) {
    ///EXISTE CECO, POR LO QUE SE UPDATE


        # code...

    $sqlx = "update [admin].[factura_cecos] set
    [fecha_edicion]= (?) 
    ,ceco=(?)
    ,[porcentaje]= (?)  
    ,estado=1
    ,id_user_edit= (?)  
    WHERE [id_factura_cecopk]= (?) ";
       $paramsx = array(date('Y-m-d H:i:s'),$data['ceco'][$y],$data['cecoporc'][$y],$iduser,$data['cecoid'][$y]);
       
        $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
            if (sqlsrv_execute( $stmtx ) === false) {
               $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
            } else {
            }
        } else {
            ///no existe ID, por lo que es nuevo ++
              
            $sqlx = "
            INSERT INTO DPL.admin.factura_cecos
    (ceco, porcentaje, id_factura_detalle)
            VALUES(?,?,?) ;";
                $paramsx = array($data['ceco'][$y],$data['cecoporc'][$y],$idfactpk);
            $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
            if (sqlsrv_execute( $stmtx ) === false) {
               $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
            } else {
            }
            



        }


        }

    }
    ///FIN CECOS
}

///ENVIAMOS CORREO

$emailcc =$_SESSION['gb_email'];

///FIN CADA ITERACION, SE ENVIA MAIL
$areaid = $data['area'];
$subareaid = $data['subareax'];
//$subareaid= $data['subarea'];
$concatfin='';

$estado='';
$estadolbl='';
$sql         = " 
    SELECT estado FROM  dpl.admin.estados where id_estado='".$data['estado'][0]."' ";

  //echo $sql;
      $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
      while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
 $estado= $fila['estado'] .' por '.$_SESSION["gb_nombre_full"] ;
$estadolbl=$fila['estado'];
}

      
if ($subareaid!=0 or $subareaid>0){
    //debe lleagr a APOBADOR
    $emailcc = '';
} 

if ($data['estado'][0]==1){
    //debe lleagr a APOBADOR
    $datox1="  gb_id_perfil = 13";
    $concatfin=" and area=$areaid and subarea=$subareaid ";
} 
if ($data['estado'][0]==3){
    //debe lleagr a AUTORIZADOR
    $estado='Ingresada/Verificada por '.$_SESSION["gb_nombre_full"];
$estadolbl='Ingresada/Verificada';
$datox1="  gb_id_perfil = 14";
    $concatfin=" and area=$areaid ";
}

if ($data['estado'][0]==4 or $data['estado'][0]==5 ){
    //debe lleagr a CONTABILIDAD
    $datox1="  gb_id_perfil = 16";

}
$idfact=$data['facturaid'];

if ($data['estado'][0]==6 or $data['estado'][0]==2){
    //debe lleagr a quien crea
    $datox1="   (gb_id_perfil =12 or  gb_id_perfil =17 ) and gb_id= (select f.id_user from admin.factura_detalle fd inner join admin.factura f on
 f.id_factura = fd.id_factura  where fd.id_factura_detalle=$idfact )";
    
}

$correosenviar='proyectosecuador@ransa.net; ';
$sql         = " SELECT gb_email FROM  dbo.gb_usuarios where $datox1 $concatfin ";
      $resultado   = sqlsrv_query($conn, $sql);// $mysqli->query($sql);
      while ($fila = sqlsrv_fetch_array($resultado, SQLSRV_FETCH_ASSOC)) {
 $correosenviar= $correosenviar. $fila['gb_email'] .'; ';
      }

$numfact=$data["numfact"];
$numruc=$data["numruc"];
$nameproveedor=$data["nameproveedor"];

$to = $correosenviar; // Dirección de correo del destinatario
//$to = 'sseguras@ransa.net; jceflav@ransa.net'; // Dirección de correo del destinatario
$subject = 'Factura '. $estadolbl . ' #'.$idfact; // Asunto del correo

// Variables dinámicas
$contenidoPersonalizado = 'Esta es una notificación de que la Factura # '.$idfact.' ha sido '.$estado.'.<br>
Para acceder a ella, por favor, haz clic en el siguiente enlace:
 <a href="https://ransa-seguro.com/Portal-Facturacion/pages/global/index.php?opc=ver_factura&dato='.$idfact.'">>Clic aquí<</a>';
$fechaEnvio = date('d/m/Y');
///    http://192.168.100.192
//     https://ransa-seguro.com/Portal-Facturacion/
//<a href="https://ransa-seguro.com/Portal-Facturacion/pages/global/index.php?opc=ver_factura&dato='.$idfact.'">>Clic aquí<</a>';
//<a href="http://192.168.100.192/Portal-Facturacion/pages/global/index.php?opc=ver_factura&dato='.$idfact.'">>Clic aquí<</a>
// Plantilla HTML
$message = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correo Electrónico</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
        }
        p {
            color: #555;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #aaa;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hola equipo!</h1>
        ' . $contenidoPersonalizado . '
        <p># Factura: ' . $numfact . '</p>
           <p>RUC: ' . $numruc . '</p>
        <p>Proveedor: ' . $nameproveedor. '</p>

        <p>Fecha de Factura: ' . $data['fechafactdetalle'] . '</p>
        <p>¡Gracias por tu atención!</p>
        <div class="footer">
            <p>Este es un correo automático generado por PORTALDEFACTURACION-RANSAECUADOR, por favor no responder.</p>
        </div>
    </div>
</body>
</html>
';

/*
<p>RUC: ' . $data['ruc'][$i] . '</p>
<p>Proveedor: ' . $data['proveedor'][$i] . '</p>
<p>Total: ' . $data['totalfact'][$i] . '</p>
<p>Concepto/Detalle: ' . $data['concepto'][$i] . '</p>
*/
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= 'Cc: ' . $emailcc . "\r\n"; // Aquí se añade la dirección en copia
$headers .= 'From: proyectosecuador@ransa.net' . "\r\n" . // Remitente
           'Reply-To: proyectosecuador@ransa.net' . "\r\n" . // Responder a
           'X-Mailer: PHP/' . phpversion(); // Información del cliente de correo

           // Enviar el correo
           
if(mail($to, $subject, $message, $headers)) {
    //echo 'El correo ha sido enviado';
} else {
    //echo 'El correo no pudo ser enviado';
}
///fin correo....



$Global->salir_json(1,"");

}


public function cargar_areas()
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select * from admin.areas where estado=1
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
    select * from admin.subareas where estado=1 and id_area =? 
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





public function cargar_prv($dato)
{

    $conn      = conexionSQL();
    $data        = array();
    $sql         = " 
    select top 1 *
         from [portal_compras].proveedores
         where ruc like '%$dato%'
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






public function borrar_temp_sustento($data)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();
/*
    $iduser = $data['txt_user'];
    $iduserauto = $data['txt_user'];
    $idusercont = $data['txt_user'];
*/
    $sqlx = "delete from [admin].[temp_archivos_sustento] 
    WHERE  CAST([ruta] AS VARCHAR(MAX))= (?) ";
       $paramsx = array($data);
       
        $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
            if (sqlsrv_execute( $stmtx ) === false) {
               $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
            } else {
            }

$Global->salir_json(1,"");


}




public function table_aprobadas()
{
    $conn      = conexionSQL();
    $data        = array();

@session_start();
$subarea = $_SESSION["subarea"];
 $area = $_SESSION["area"];
 $gb_id_user = $_SESSION["gb_id_user"];

 $sqlconcat = '  ';

        if($_SESSION["gb_perfil"]==12){//ANALISTA COMPRAS
      //Compras , veo todo , 0 filtro de area

      $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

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


if($_SESSION["gb_perfil"]==17){//ANALISTA COMPRAS
    //Compras , veo todo , 0 filtro de area
  $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

}

$sql         = " 
	select    CONVERT(VARCHAR(12), fd.fecha_fact, 120) as fecha_label
      ,id_factura_detalle
      , prioridad, a.area, s.subarea, fd.total, comentarios, f.id_user, f.fecha_registro, e.estado,  fd.estado as estadofact, gerencia, etapa,
      orden_compra , factura , proveedor , color, f.area as areaid, f.subarea  as subareaid
  FROM DPL.admin.factura_detalle fd 
  inner join admin.factura f on
  f.id_factura = fd.id_factura 
  inner join admin.areas a  on
  a.id_area  = f.area 
  left join admin.subareas s on
  s.id_subarea = f.subarea 
  inner join admin.estados e  on
  e.id_estado  = fd.estado 
  where id_factura_detalle>=0  
    $sqlconcat 
    and fd.estado=3
    order by  fd.id_factura_detalle desc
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





public function table_auto()
{
    $conn      = conexionSQL();
    $data        = array();

@session_start();
$subarea = $_SESSION["subarea"];
 $area = $_SESSION["area"];
 $sqlconcat = '  ';
 $gb_id_user = $_SESSION["gb_id_user"];

        if($_SESSION["gb_perfil"]==12){//ANALISTA COMPRAS
      //Compras , veo todo , 0 filtro de area
      $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";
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
if($_SESSION["gb_perfil"]==17){//ANALISTA COMPRAS
    //Compras , veo todo , 0 filtro de area
  $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

}

$sql         = " 
	select    CONVERT(VARCHAR(12), fd.fecha_fact, 120) as fecha_label
      ,id_factura_detalle
      , prioridad, a.area, s.subarea, fd.total, comentarios, f.id_user, f.fecha_registro, e.estado,  fd.estado as estadofact, gerencia, etapa,
      orden_compra , factura , proveedor , color, f.area as areaid, f.subarea  as subareaid
  FROM DPL.admin.factura_detalle fd 
  inner join admin.factura f on
  f.id_factura = fd.id_factura 
  inner join admin.areas a  on
  a.id_area  = f.area 
  left join admin.subareas s on
  s.id_subarea = f.subarea 
  inner join admin.estados e  on
  e.id_estado  = fd.estado 
  where id_factura_detalle>=0  
    $sqlconcat 
    and fd.estado=4
    order by  fd.id_factura_detalle desc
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




public function table_cont()
{
    $conn      = conexionSQL();
    $data        = array();

@session_start();
$subarea = $_SESSION["subarea"];
 $area = $_SESSION["area"];
 $gb_id_user = $_SESSION["gb_id_user"];

 $sqlconcat = '  ';

        if($_SESSION["gb_perfil"]==12){//ANALISTA COMPRAS
      //Compras , veo todo , 0 filtro de area
      
    $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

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


if($_SESSION["gb_perfil"]==17){//ANALISTA COMPRAS
    //Compras , veo todo , 0 filtro de area
  $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

}

$sql         = " 
	select    CONVERT(VARCHAR(12), fd.fecha_fact, 120) as fecha_label
      ,id_factura_detalle
      , prioridad, a.area, s.subarea, fd.total, comentarios, f.id_user, f.fecha_registro, e.estado, fd.estado as estadofact, gerencia, etapa,
      orden_compra , factura , proveedor , color, f.area as areaid, f.subarea  as subareaid
  FROM DPL.admin.factura_detalle fd 
  inner join admin.factura f on
  f.id_factura = fd.id_factura 
  inner join admin.areas a  on
  a.id_area  = f.area 
  left join admin.subareas s on
  s.id_subarea = f.subarea 
  inner join admin.estados e  on
  e.id_estado  = fd.estado 
  where id_factura_detalle>=0  
    $sqlconcat 
    and fd.estado=6
    order by  fd.id_factura_detalle desc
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




public function table_gg()
{
    $conn      = conexionSQL();
    $data        = array();

@session_start();
$subarea = $_SESSION["subarea"];
 $area = $_SESSION["area"];
 $gb_id_user = $_SESSION["gb_id_user"];
 $sqlconcat = '  ';

        if($_SESSION["gb_perfil"]==12){//ANALISTA COMPRAS
      //Compras , veo todo , 0 filtro de area
      $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";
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

if($_SESSION["gb_perfil"]==17){//ANALISTA COMPRAS
    //Compras , veo todo , 0 filtro de area
  $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

}

$sql         = " 
	select    CONVERT(VARCHAR(12), fd.fecha_fact, 120) as fecha_label
      ,id_factura_detalle
      , prioridad, a.area, s.subarea, fd.total, comentarios, f.id_user, f.fecha_registro, e.estado, fd.estado as estadofact, gerencia, etapa,
      orden_compra , factura , proveedor , color, f.area as areaid, f.subarea  as subareaid
  FROM DPL.admin.factura_detalle fd 
  inner join admin.factura f on
  f.id_factura = fd.id_factura 
  inner join admin.areas a  on
  a.id_area  = f.area 
  left join admin.subareas s on
  s.id_subarea = f.subarea 
  inner join admin.estados e  on
  e.id_estado  = fd.estado 
  where id_factura_detalle>=0  
    $sqlconcat 
    and fd.estado=5
    order by  fd.id_factura_detalle desc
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






public function table_rech()
{
    $conn      = conexionSQL();
    $data        = array();

@session_start();
$subarea = $_SESSION["subarea"];
 $area = $_SESSION["area"];
 $sqlconcat = '  ';
 $gb_id_user = $_SESSION["gb_id_user"];



        if($_SESSION["gb_perfil"]==12){//ANALISTA COMPRAS
      //Compras , veo todo , 0 filtro de area

      $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

}

if($_SESSION["gb_perfil"]==13){//Aprobador
    $sqlconcat =   $sqlconcat ."	and f.subarea =$subarea 	 ";
}

if($_SESSION["gb_perfil"]==14){//Autorizador
    $sqlconcat =   $sqlconcat ."	and f.area =$area 	 ";

}


if($_SESSION["gb_perfil"]==17){//ANALISTA COMPRAS
    //Compras , veo todo , 0 filtro de area
  $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

}

$sql         = " 
	select    CONVERT(VARCHAR(12), fd.fecha_fact, 120) as fecha_label
      ,id_factura_detalle
      , prioridad, a.area, s.subarea, fd.total, comentarios, f.id_user, f.fecha_registro, e.estado, fd.estado as estadofact, gerencia, etapa,
      orden_compra , factura , proveedor , color, f.area as areaid, f.subarea  as subareaid
  FROM DPL.admin.factura_detalle fd 
  inner join admin.factura f on
  f.id_factura = fd.id_factura 
  inner join admin.areas a  on
  a.id_area  = f.area 
  left join admin.subareas s on
  s.id_subarea = f.subarea 
  inner join admin.estados e  on
  e.id_estado  = fd.estado 
  where id_factura_detalle>=0  
    $sqlconcat 
    and fd.estado=2
    order by  fd.id_factura_detalle desc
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





public function table_ingre()
{
    $conn      = conexionSQL();
    $data        = array();

@session_start();
$subarea = $_SESSION["subarea"];
 $area = $_SESSION["area"];
 $gb_id_user = $_SESSION["gb_id_user"];

 $sqlconcat = '  ';

        if($_SESSION["gb_perfil"]==12){//ANALISTA COMPRAS
      //Compras , veo todo , 0 filtro de area
      
    $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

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
    //$sqlconcat =   $sqlconcat ."	and fd.estado>2 ";

}


if($_SESSION["gb_perfil"]==17){//ANALISTA COMPRAS
    //Compras , veo todo , 0 filtro de area
  $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

}

$sql         = " 
	select    CONVERT(VARCHAR(12), fd.fecha_fact, 120) as fecha_label
      ,id_factura_detalle
      , prioridad, a.area, s.subarea, fd.total, comentarios, f.id_user, f.fecha_registro, e.estado, fd.estado as estadofact, gerencia, etapa,
      orden_compra , factura , proveedor , color, f.area as areaid, f.subarea  as subareaid
  FROM DPL.admin.factura_detalle fd 
  inner join admin.factura f on
  f.id_factura = fd.id_factura 
  inner join admin.areas a  on
  a.id_area  = f.area 
  left join admin.subareas s on
  s.id_subarea = f.subarea 
  inner join admin.estados e  on
  e.id_estado  = fd.estado 
  where id_factura_detalle>=0  
    $sqlconcat 
    and fd.estado=1
    order by  fd.id_factura_detalle desc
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




public function table_anul()
{
    $conn      = conexionSQL();
    $data        = array();

@session_start();
$subarea = $_SESSION["subarea"];
 $area = $_SESSION["area"];
 $gb_id_user = $_SESSION["gb_id_user"];

 $sqlconcat = '  ';

        if($_SESSION["gb_perfil"]==12){//ANALISTA COMPRAS
      //Compras , veo todo , 0 filtro de area
      
    $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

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


if($_SESSION["gb_perfil"]==17){//ANALISTA COMPRAS
    //Compras , veo todo , 0 filtro de area
  $sqlconcat =   $sqlconcat ."	and f.id_user =$gb_id_user ";

}

$sql         = " 
	select    CONVERT(VARCHAR(12), fd.fecha_fact, 120) as fecha_label
      ,id_factura_detalle
      , prioridad, a.area, s.subarea, fd.total, comentarios, f.id_user, f.fecha_registro, e.estado, fd.estado as estadofact, gerencia, etapa,
      orden_compra , factura , proveedor , color, f.area as areaid, f.subarea  as subareaid
  FROM DPL.admin.factura_detalle fd 
  inner join admin.factura f on
  f.id_factura = fd.id_factura 
  inner join admin.areas a  on
  a.id_area  = f.area 
  left join admin.subareas s on
  s.id_subarea = f.subarea 
  inner join admin.estados e  on
  e.id_estado  = fd.estado 
  where id_factura_detalle>=0  
    $sqlconcat 
    and fd.estado=7
    order by  fd.id_factura_detalle desc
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






public function borrarcargarfact()
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();
@session_start();

$gb_id_user = $_SESSION["gb_id_user"];
    $sqlx = "delete from [admin].[temp_archivos] 
    WHERE  id_user= (?) ";
       $paramsx = array($gb_id_user);
       
        $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
            if (sqlsrv_execute( $stmtx ) === false) {
               $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
            } else {
            }

$Global->salir_json(1,"");


}





public function borrar_archs($data,$tbl,$dato2)
{
    $Global  = new ModelGlobal();
    $conn      = conexionSQL();
/*
    $iduser = $data['txt_user'];
    $iduserauto = $data['txt_user'];
    $idusercont = $data['txt_user'];
*/
$data= $data.'|*';
if($tbl==1) { 
//1 archivo


$sqlx = "UPDATE  [admin].[factura_detalle] 
SET archivos = REPLACE( CAST(archivos AS VARCHAR(MAX)) , '$data', '')
WHERE  id_factura_detalle= (?) ";
   $paramsx = array($dato2);
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
           $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }


}

if($tbl==2) { 
//2 sustento
    
$sqlx = "UPDATE  [admin].[factura_detalle] 
SET archivo_sustentos = REPLACE( CAST(archivo_sustentos AS VARCHAR(MAX)) , '$data', '')
WHERE  id_factura_detalle= (?) ";
   $paramsx = array($dato2);
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
           $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }

}


if($tbl==3) { 
//3 rech
$sqlx = "UPDATE  [admin].[factura_detalle] 
SET archivo_rechazos = REPLACE( CAST(archivo_rechazos AS VARCHAR(MAX)) , '$data', '')
WHERE  id_factura_detalle= (?) ";
   $paramsx = array($dato2);
   
    $stmtx = sqlsrv_prepare($conn, $sqlx, $paramsx);
        if (sqlsrv_execute( $stmtx ) === false) {
           $Global->salir_json(2,"ERROR EN LA BASE DE DATOS CONSULTA " . $sqlx);
        } else {
        }

    
}


$Global->salir_json(1,"");


}






}
?>