<?php
require '../Conexion/conexion_mysqli.php';
include('../control_session.php');
include('../Model/Model_gb_global.php');
include('../Model/Model_actos_condicionesi.php');
if (isset($_GET["txt_option"]) || isset($_POST["txt_option"])) {

    if (isset($_GET["txt_option"])) {
        $opt = $_GET["txt_option"];
    } else {
        $opt = $_POST["txt_option"];
    }

    switch ($opt) {

        case "2":
            table_estanteriaracks();
            break;

            case "3":
                cargar_areas();
                break;

                case "4":
                    cargar_subareas();
                    break;

                    case "5":
                        registrar();
                        break;

                        case "6":
                            editar();
                            break;
                            case "7":
                                cargar_subareas();
                                break;

                                case "8":
                                    cargar_cecos();
                                    break;

                                    case "9":
                                        cargar_lineas();
                                        break;

                                        case "10":
                                            cargar_rucs();
                                            break;

                                            case "11":
                                                validar_ruc();
                                                break;
                                                
                                                
                                        case "12":
                                            cargar_ccontable();
                                            break;

                                            case "13":
                                                cargar_estados();
                                                break;
                
                                                
                                            case "14":
                                                borrartemp();
                                                break;
                                                
                                         
                                                case "15":
                                                    cargar_prv();
                                                    break;
                                  
                                                    case "16":
                                                        borrar_temp_sustento();
                                                        break;

                                                        
                                case "18":
                                    cargar_cecos2();
                                    break;
                                                        
        case "20":
            table_facturassri();
            break;   
            
                                                                    
        case "21":
            table_aprobadas();
            break;  

                                                                       
        case "22":
            table_auto();
            break;  

                                                                   
        case "23":
            table_cont();
            break;  

            
                                                                   
        case "24":
            table_gg();
            break;  

                                                                                
        case "25":
            table_rech();
            break;  

        
            case "26":
                borrarcargarfact();
                break;


                
                                                
                case "27":
                    borrar_archs();
                    break;
                    

                                                                                
                    case "28":
                        table_ingre();
                        break;  

                                                                                
                        case "29":
                            table_anul();
                            break;  
                            
        default:
            echo "{failure:true}";
            break;
    }
}

/*=============================================
TABLE CLIENTES
=============================================*/
function table_estanteriaracks()
{ 

	$Consult          = new ModelCliente();
    if (isset($_POST['estadosearch']) && $_POST['estadosearch']>0){
        $_POST['estadosearch']=$_POST['estadosearch'];
    } else {
        $_POST['estadosearch']='';
    }
    if (isset($_POST['areasearch']) && $_POST['areasearch']>0){
        $_POST['areasearch']=$_POST['areasearch'];
    } else {
        $_POST['areasearch']='';
    }
    
    $movements        = $Consult->table_estanteriaracks($_POST['estadosearch'],$_POST['areasearch']);
    $file             = array();
    $total_inversion =0;

    $i            = 0;

$x=0;
for ($i=0; $i < ($movements['totalfila']); $i++) { 
        $x++;
        $dato['id']               =  $movements[$i]['id_factura_detalle'];
        $dato['idlaptop']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['id_factura_detalle']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha_label']         =  $movements[$i]['fecha_label'];
        $dato['fecha_registrolabel']         =  $movements[$i]['fecha_registrolabel'];
$dato['numpendientes']=$movements['totalfila'];
        if($movements[$i]['prioridad']=='Alta'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #FFA500">'.$movements[$i]['prioridad'];
        }

        if($movements[$i]['prioridad']=='Media'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #dbd221">'.$movements[$i]['prioridad'];
        }

        if($movements[$i]['prioridad']=='Urgente'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #FF0000">'.$movements[$i]['prioridad'];
        }

        if($movements[$i]['prioridad']=='Baja'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #008000">'.$movements[$i]['prioridad'];
        }
        
        $dato['area']         = $movements[$i]['area'] . ' - '. $movements[$i]['subarea'];
        $dato['subarea']         = $movements[$i]['subarea'];
        $dato['comentarios']         = $movements[$i]['comentarios'];
        
        $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['etapa'];

        if( $movements[$i]['subareaid']>0 &&  $movements[$i]['estadofact']==1){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Verificar';
        }
        if( $movements[$i]['subareaid']==0 &&  $movements[$i]['estadofact']==1){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Aprobar';
        }
        /*
        if($movements[$i]['estadofact']==2){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Rectificación';
        }

        if($movements[$i]['estadofact']==3){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Autorizar';
        }*/

        if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==0 ){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Contabilizar';
        }
        if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==1 ){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Autorizar';
        }
        /*
        if($movements[$i]['estadofact']==5 ){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Contabi';
        }

        if($movements[$i]['estadofact']==6 ){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Finalizada';
        }

        if($movements[$i]['estadofact']==7 ){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Anulada';
        }*/

        $dato['monto_total']         ="$ ". number_format($movements[$i]['total'],2);

        
        $mostrar=$movements['totalfila'];

        $dato['estado']         ='
        <script>document.getElementById("task-count").textContent ='.$mostrar.';</script>
        <p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['estado'];
        $dato['orden_compra']         = $movements[$i]['orden_compra'];
        $dato['factura']         = $movements[$i]['factura'];
        $dato['proveedor']         = $movements[$i]['proveedor'];

        /*
        
 <button 
		onclick="window.location.href='ver_factura.html'">
		<i class="fa fa-eye"></i>
																</button>
                                                                */
 $dato['boton']         = '

         <a class="btn btn-info btn-sm"
                       style="color:white;background-color:#009A3F" title="Más detalle..."  
                        href="index.php?opc=ver_factura&dato='.$dato['id_factura_detalle'].'" type="button" >
                 <i class="fa fa-eye"></i>   </a>  
        ';


        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}





function table_facturassri()
{ 

	$Consult          = new ModelCliente();
    if (isset($_POST['estadosearch']) && $_POST['estadosearch']>0){
        $_POST['estadosearch']=$_POST['estadosearch'];
    } else {
        $_POST['estadosearch']='';
    }
    if (isset($_POST['areasearch']) && $_POST['areasearch']>0){
        $_POST['areasearch']=$_POST['areasearch'];
    } else {
        $_POST['areasearch']='';
    }
    
    $movements        = $Consult->table_facturassri($_POST['estadosearch'],$_POST['areasearch']);
    $file             = array();
    $total_inversion =0;

    $i            = 0;

$x=0;
for ($i=0; $i < ($movements['totalfila']); $i++) { 
        $x++;
        $dato['id']               =  $movements[$i]['id'];
        $dato['idlaptop']           =  $movements[$i]['id'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['id_factura_detalle']           =  $movements[$i]['id'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha_emision']         =  $movements[$i]['fecha_emision'];
        $dato['cliente_razon_social']         = $movements[$i]['cliente_razon_social'];
        $dato['ruc_ci_cliente']         = $movements[$i]['ruc_ci_cliente'];
        $dato['valor_total']         = $movements[$i]['valor_total'];
        $dato['numero_autorizacion']         = $movements[$i]['numero_autorizacion'];
        /*$dato['estado']         = $movements[$i]['estado'];
        $dato['orden_compra']         = $movements[$i]['orden_compra'];
        $dato['factura']         = $movements[$i]['factura'];
        $dato['proveedor']         = $movements[$i]['proveedor'];
*/
 $dato['boton']         = ' ';
 /*
         <a 
                       style="color:white;background-color:#009A3F" title="Más detalle..."  
                        href="index.php?opc=ver_factura&dato='.$dato['id_factura_detalle'].'" type="button" class="pull-right btn btn-default" >
                 <i class="fas fa-eye"></i>   </a>  
        ';*/
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}



function cargar_lineas()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->cargar_lineas();

    $resp       = ' <option value="0">--Seleccionar--</option>';

    for ($i=0; $i < ($movements['totalfila']); $i++) { 
      
        $resp .= " <option value=" . $movements[$i]["id_linea"]. "> " .$movements[$i]["linea"]." - " .  $movements[$i]["plan_linea"]. " </option>";
         
    }
    return printf($resp);
}





function cargar_rucs()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->cargar_rucs($_REQUEST['txt_id_usuario']);
    $resp       = ' <option value="">--Seleccionar--</option>';

for ($i=0; $i < ($movements['totalfila']); $i++) { 

    $resp .= " <option value='".$movements[$i]["ruc"]."'>".$movements[$i]["ruc"]."</option>";

    /*
    $dato['id']               =  $movements[$i]['id_proveedor'];
    $dato['razon_social']           =  $movements[$i]['razon_social'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
    $dato['id_proveedor']         =  $movements[$i]['id_proveedor'];
    $dato['ruc']         =  $movements[$i]['ruc'];

    $file[]               = $dato;*/
         
}
return printf($resp);

}





function cargar_ccontable()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->cargar_ccontable();

    /*
for ($i=0; $i < ($movements['totalfila']); $i++) { 
    $dato['id']               =  $movements[$i]['id_cuenta_contable'];
    $dato['numcuenta']           =  $movements[$i]['numcuenta'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
    $dato['descripcion']         =  $movements[$i]['descripcion'];
    $dato['descripcion2']         =  $movements[$i]['numcuenta'] . ' - ' .$movements[$i]['descripcion'];
    $file[]               = $dato;
}


$result = array('data' => $file);
echo json_encode($result);*/

$resp       = ' <option value="">--Seleccionar--</option>';

for ($i=0; $i < ($movements['totalfila']); $i++) { 

    $resp .= " <option>".$movements[$i]['numcuenta'] . ' - ' .$movements[$i]['descripcion']."</option>";

    /*
    $dato['id']               =  $movements[$i]['id_proveedor'];
    $dato['razon_social']           =  $movements[$i]['razon_social'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
    $dato['id_proveedor']         =  $movements[$i]['id_proveedor'];
    $dato['ruc']         =  $movements[$i]['ruc'];

    $file[]               = $dato;*/
         
}
return printf($resp);


}




function cargar_cecos()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->cargar_cecos($_REQUEST['txt_id_usuario'],$_REQUEST['txt_empresa']);

    $resp       = ' <option value="">--Seleccionar--</option>';

for ($i=0; $i < ($movements['totalfila']); $i++) { 
    $resp .= " <option>".$movements[$i]['ceco'] . ' - ' .  $movements[$i]['descripcion']."</option>";
}
return printf($resp);


}






function cargar_cecos2()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->cargar_cecos2($_REQUEST['txt_id_usuario'],$_REQUEST['txt_empresa']);

    $resp       = '';

for ($i=0; $i < ($movements['totalfila']); $i++) { 
    $resp .= " <option>".$movements[$i]['ceco'] . ' - ' .  $movements[$i]['descripcion']."</option>";
}
return printf($resp);


}




function cargar_estados()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->cargar_estados();

    $resp       = ' <option value="">--Seleccionar--</option>';

    for ($i=0; $i < ($movements['totalfila']); $i++) { 
      
        $resp .= " <option value='".$movements[$i]["id_estado"]."'> " .$movements[$i]["estado"]. " </option>";
         
    }
    return printf($resp);
}



function validar_ruc()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->validar_ruc($_REQUEST['dato']);
    $tienedata=0;

for ($i=0; $i < ($movements['totalfila']); $i++) { 
    $tienedata=1;
//    $file[]               = $dato;
}
/*$result = array('data' => $file);
echo json_encode($result);
*/
echo $tienedata;
}



function registrar()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
    
	
    $data["prioridad"]	        = $_POST['prioridad'];
    $data["fechafact"]	        = $_POST['fechafact'];
    $data["area"]	        = $_POST['area'];
    $data["subarea"]	        = $_POST['subarea'];
    $data["requieregg"]	        = $_POST['requieregg'];
    $data["montototal"]	        = $_POST['montototal'];
    $data["comentarios"]	        = $_POST['comentarios'];

    //datos de factura
    $data["numauto"]	        = $_POST['numauto'];
    $data["rsocial"]	        = $_POST['rsocial'];
    $data["numoc"]	        = $_POST['numoc'];
    $data["fechafactdetalle"]	        = $_POST['fechafactdetalle'];
    $data["ruc"]	        = $_POST['ruc'];
    $data["proveedor"]	        = $_POST['proveedor'];
    $data["numfact"]	        = $_POST['numfact'];
    $data["totalfact"]	        = $_POST['totalfact'];
    $data["concepto"]	        = $_POST['concepto'];

    if(isset($_POST['disco'])) {
        $data["disco"]   	        = $_POST['disco'];
    }
    if(isset($_POST['placa'])) {
        $data["placa"]   	        = $_POST['placa'];
    }

    $recorrer= count( $data["rsocial"]);
    for ($x=0; $x < $recorrer ; $x++) { 
        $data["file-upload".$x]	        = $_FILES['file-upload'.$x];
        $data["file-ceco".$x]	        = $_FILES['file-ceco'.$x];
        $data["ceco".$x]	        = $_POST['ceco'.$x];
        $data["cecoporc".$x]	        = $_POST['cecoporc'.$x];
    }
  
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->registrar($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}







function editar()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();


    $data["factura"]   	        = $_POST['factura'];
    $data["estado"]   	        = $_POST['estadofact'];
    $data["observaciones"]	        = $_POST['observaciones'];
    $data["orden_compra"]	        = $_POST['orden_compra'];
    $data["valor_total"]	        = $_POST['valor_total'];
    $data["rsocial"]	        = $_POST['rsocial'];
    $data["facturaid"]	        = $_POST['facturaid'];
    $data["area"]	        = $_POST['area'];
    $data["subareax"]	        = $_POST['subareax'];
    $data["numfact"]	        = $_POST['numfact'];
    $data["numruc"]	        = $_POST['numruc'];
    $data["nameproveedor"]	        = $_POST['nameproveedor'];

    $data["numauto"]	        = $_POST['numauto'];
    $data["concepto"]	        = $_POST['concepto'];

    $data["fechafactdetalle"]	        = $_POST['fechafactdetalle'];
    
    
    if(isset($_POST['ceco'])) {
    $data["ceco"]   	        = $_POST['ceco'];
    $data["cecoid"]   	        = $_POST['cecoid'];
    $data["cecoporc"]   	        = $_POST['cecoporc'];
    }
    if(isset($_POST['ccontable'])) {
        $data["ccontable"]   	        = $_POST['ccontable'];
    }
    if(isset($_POST['contabletipo'])) {
        $data["contabletipo"]   	        = $_POST['contabletipo'];
    }
    if(isset($_FILES['file-upload'])) {
        $data["file-upload"]   	        = $_FILES['file-upload'];
    }

    if(isset($_POST['numsap'])) {
        $data["numsap"]   	        = $_POST['numsap'];
    }
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->editar($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}





    
function cargar_areas()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->cargar_areas();

    $resp       = ' <option value="0">--Seleccionar--</option>';

    for ($i=0; $i < ($movements['totalfila']); $i++) { 
      
        $resp .= " <option value=" . $movements[$i]["id_area"]. "> " .$movements[$i]["area"] . " </option>";
         
    }
    return printf($resp);
}



function cargar_subareas()
{
    $consult       = new ModelCliente;
    $data["dato"]	        = $_POST['dato'];
    
    $movements     = $consult->cargar_subareas($data["dato"]);

    $resp       = ' <option value="0">--Seleccionar--</option>';

    for ($i=0; $i < ($movements['totalfila']); $i++) { 
      
        $resp .= " <option value=" . $movements[$i]["id_subarea"]. "> " .$movements[$i]["subarea"] . " </option>";
         
    }
    return printf($resp);
}



function borrartemp()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->borrartemp($_REQUEST['dato']);
    $tienedata=0;

for ($i=0; $i < ($movements['totalfila']); $i++) { 
    $tienedata=1;
//    $file[]               = $dato;
}
/*$result = array('data' => $file);
echo json_encode($result);
*/
echo $tienedata;
}



function borrar_temp_sustento()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->borrar_temp_sustento($_REQUEST['dato']);
    $tienedata=0;

for ($i=0; $i < ($movements['totalfila']); $i++) { 
    $tienedata=1;
//    $file[]               = $dato;
}
/*$result = array('data' => $file);
echo json_encode($result);
*/
echo $tienedata;
}




    
function cargar_prv()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->cargar_prv($_REQUEST['dato']);


    for ($i=0; $i < ($movements['totalfila']); $i++) { 
      
        $resp =  $movements[$i]["razon_social"];
         
    }
    return printf($resp);
}



function table_aprobadas()
{ 
	$Consult          = new ModelCliente();
    
    $movements        = $Consult->table_aprobadas();
    $file             = array();
    $total_inversion =0;

    $i            = 0;

$x=0;
for ($i=0; $i < ($movements['totalfila']); $i++) { 
        $x++;
        $dato['id']               =  $movements[$i]['id_factura_detalle'];
        $dato['idlaptop']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['id_factura_detalle']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha_label']         =  $movements[$i]['fecha_label'];
        $dato['prioridad']         = $movements[$i]['prioridad'];
        $dato['area']         = $movements[$i]['area'] . ' - '. $movements[$i]['subarea'];
        $dato['subarea']         = $movements[$i]['subarea'];
        $dato['monto_total']         ="$ ". number_format($movements[$i]['total'],2);
        $dato['comentarios']         = $movements[$i]['comentarios'];


        $mostrar=$movements['totalfila'];

        $dato['estado']         ='
        <script>document.getElementById("task-count").textContent ='.$mostrar.';</script>
        <p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['estado'];

        $dato['orden_compra']         = $movements[$i]['orden_compra'];
        $dato['factura']         = $movements[$i]['factura'];
        $dato['proveedor']         = $movements[$i]['proveedor'];

        
   if($movements[$i]['prioridad']=='Alta'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #FFA500">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Media'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #dbd221">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Urgente'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #FF0000">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Baja'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #008000">'.$movements[$i]['prioridad'];
}




$dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['etapa'];

if( $movements[$i]['subareaid']>0 &&  $movements[$i]['estadofact']==1){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Verificar';
}
if( $movements[$i]['subareaid']==0 &&  $movements[$i]['estadofact']==1){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Aprobar';
}


if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==0 ){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Contabilizar';
}
if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==1 ){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Autorizar';
}



 $dato['boton']         = '
         <a 
                       style="color:white;background-color:#009A3F" title="Más detalle..."  
                        href="index.php?opc=ver_factura&dato='.$dato['id_factura_detalle'].'" type="button" class="btn btn-default" >
                 <i class="fa fa-eye"></i>   </a>  
        ';
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}



function table_auto()
{ 
	$Consult          = new ModelCliente();
    
    $movements        = $Consult->table_auto();
    $file             = array();
    $total_inversion =0;

    $i            = 0;

$x=0;
for ($i=0; $i < ($movements['totalfila']); $i++) { 
        $x++;
        $dato['id']               =  $movements[$i]['id_factura_detalle'];
        $dato['idlaptop']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['id_factura_detalle']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha_label']         =  $movements[$i]['fecha_label'];
        $dato['prioridad']         = $movements[$i]['prioridad'];
        $dato['area']         = $movements[$i]['area'] . ' - '. $movements[$i]['subarea'];
        $dato['subarea']         = $movements[$i]['subarea'];
        $dato['monto_total']         ="$ ". number_format($movements[$i]['total'],2);
        $dato['comentarios']         = $movements[$i]['comentarios'];


        $mostrar=$movements['totalfila'];

        $dato['estado']         ='
        <script>document.getElementById("task-count").textContent ='.$mostrar.';</script>
        <p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['estado'];
        $dato['orden_compra']         = $movements[$i]['orden_compra'];
        $dato['factura']         = $movements[$i]['factura'];
        $dato['proveedor']         = $movements[$i]['proveedor'];

        
   if($movements[$i]['prioridad']=='Alta'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #FFA500">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Media'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #dbd221">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Urgente'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #FF0000">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Baja'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #008000">'.$movements[$i]['prioridad'];
}



        $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['etapa'];

        if( $movements[$i]['subareaid']>0 &&  $movements[$i]['estadofact']==1){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Verificar';
        }
        if( $movements[$i]['subareaid']==0 &&  $movements[$i]['estadofact']==1){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Aprobar';
        }


        if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==0 ){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Contabilizar';
        }
        if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==1 ){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Autorizar';
        }


 $dato['boton']         = '<a 
                       style="color:white;background-color:#009A3F" title="Más detalle..."  
                        href="index.php?opc=ver_factura&dato='.$dato['id_factura_detalle'].'" type="button" class="btn btn-default" >
                 <i class="fa fa-eye"></i></a>  
        ';
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}





function table_cont()
{ 
	$Consult          = new ModelCliente();
    
    $movements        = $Consult->table_cont();
    $file             = array();
    $total_inversion =0;

    $i            = 0;

$x=0;
for ($i=0; $i < ($movements['totalfila']); $i++) { 
        $x++;
        $dato['id']               =  $movements[$i]['id_factura_detalle'];
        $dato['idlaptop']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['id_factura_detalle']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha_label']         =  $movements[$i]['fecha_label'];
        $dato['prioridad']         = $movements[$i]['prioridad'];
        $dato['area']         = $movements[$i]['area'] . ' - '. $movements[$i]['subarea'];
        $dato['subarea']         = $movements[$i]['subarea'];
        $dato['monto_total']         ="$ ". number_format($movements[$i]['total'],2);
        $dato['comentarios']         = $movements[$i]['comentarios'];


        $mostrar=$movements['totalfila'];

        $dato['estado']         ='
        <script>document.getElementById("task-count").textContent ='.$mostrar.';</script>
        <p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['estado'];
        $dato['orden_compra']         = $movements[$i]['orden_compra'];
        $dato['factura']         = $movements[$i]['factura'];
        $dato['proveedor']         = $movements[$i]['proveedor'];

        
   if($movements[$i]['prioridad']=='Alta'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #FFA500">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Media'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #dbd221">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Urgente'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #FF0000">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Baja'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #008000">'.$movements[$i]['prioridad'];
}



$dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['etapa'];

if( $movements[$i]['subareaid']>0 &&  $movements[$i]['estadofact']==1){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Verificar';
}
if( $movements[$i]['subareaid']==0 &&  $movements[$i]['estadofact']==1){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Aprobar';
}


if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==0 ){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Contabilizar';
}
if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==1 ){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Autorizar';
}



 $dato['boton']         = '
         <a 
                       style="color:white;background-color:#009A3F" title="Más detalle..."  
                        href="index.php?opc=ver_factura&dato='.$dato['id_factura_detalle'].'" type="button" class="btn btn-default" >
                 <i class="fa fa-eye"></i>   </a>  
        ';
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}



function table_gg()
{ 
	$Consult          = new ModelCliente();
    
    $movements        = $Consult->table_gg();
    $file             = array();
    $total_inversion =0;

    $i            = 0;

$x=0;
for ($i=0; $i < ($movements['totalfila']); $i++) { 
        $x++;
        $dato['id']               =  $movements[$i]['id_factura_detalle'];
        $dato['idlaptop']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['id_factura_detalle']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha_label']         =  $movements[$i]['fecha_label'];
        $dato['prioridad']         = $movements[$i]['prioridad'];
        $dato['area']         = $movements[$i]['area'] . ' - '. $movements[$i]['subarea'];
        $dato['subarea']         = $movements[$i]['subarea'];
        $dato['monto_total']         ="$ ". number_format($movements[$i]['total'],2);

        $dato['comentarios']         = $movements[$i]['comentarios'];


        $mostrar=$movements['totalfila'];

        $dato['estado']         ='
        <script>document.getElementById("task-count").textContent ='.$mostrar.';</script>
        <p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['estado'];
        $dato['orden_compra']         = $movements[$i]['orden_compra'];
        $dato['factura']         = $movements[$i]['factura'];
        $dato['proveedor']         = $movements[$i]['proveedor'];


        if($movements[$i]['prioridad']=='Alta'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #FFA500">'.$movements[$i]['prioridad'];
        }

        if($movements[$i]['prioridad']=='Media'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #dbd221">'.$movements[$i]['prioridad'];
        }

        if($movements[$i]['prioridad']=='Urgente'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #FF0000">'.$movements[$i]['prioridad'];
        }

        if($movements[$i]['prioridad']=='Baja'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #008000">'.$movements[$i]['prioridad'];
        }

        
        $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['etapa'];

        if( $movements[$i]['subareaid']>0 &&  $movements[$i]['estadofact']==1){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Verificar';
        }
        if( $movements[$i]['subareaid']==0 &&  $movements[$i]['estadofact']==1){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Aprobar';
        }


        if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==0 ){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Contabilizar';
        }
        if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==1 ){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Autorizar';
        }




 $dato['boton']         = '
         <a 
                       style="color:white;background-color:#009A3F" title="Más detalle..."  
                        href="index.php?opc=ver_factura&dato='.$dato['id_factura_detalle'].'" type="button" class="btn btn-default" >
                 <i class="fa fa-eye"></i>   </a>  
        ';
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}






function table_rech()
{ 
	$Consult          = new ModelCliente();
    
    $movements        = $Consult->table_rech();
    $file             = array();
    $total_inversion =0;

    $i            = 0;

$x=0;
for ($i=0; $i < ($movements['totalfila']); $i++) { 
        $x++;
        $dato['id']               =  $movements[$i]['id_factura_detalle'];
        $dato['idlaptop']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['id_factura_detalle']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha_label']         =  $movements[$i]['fecha_label'];
        $dato['prioridad']         = $movements[$i]['prioridad'];
        $dato['area']         = $movements[$i]['area'] . ' - '. $movements[$i]['subarea'];
        $dato['subarea']         = $movements[$i]['subarea'];
        $dato['monto_total']         ="$ ". number_format($movements[$i]['total'],2);
        $dato['comentarios']         = $movements[$i]['comentarios'];


        $mostrar=$movements['totalfila'];

        $dato['estado']         ='
        <script>document.getElementById("task-count").textContent ='.$mostrar.';</script>
        <p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['estado'];
        $dato['orden_compra']         = $movements[$i]['orden_compra'];
        $dato['factura']         = $movements[$i]['factura'];
        $dato['proveedor']         = $movements[$i]['proveedor'];

        if($movements[$i]['prioridad']=='Alta'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #FFA500">'.$movements[$i]['prioridad'];
        }

        if($movements[$i]['prioridad']=='Media'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #dbd221">'.$movements[$i]['prioridad'];
        }

        if($movements[$i]['prioridad']=='Urgente'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #FF0000">'.$movements[$i]['prioridad'];
        }

        if($movements[$i]['prioridad']=='Baja'){
            $dato['prioridad']         = '<p style="font-weight: bold;color: #008000">'.$movements[$i]['prioridad'];
        }


        
        $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['etapa'];

        if( $movements[$i]['subareaid']>0 &&  $movements[$i]['estadofact']==1){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Verificar';
        }
        if( $movements[$i]['subareaid']==0 &&  $movements[$i]['estadofact']==1){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Aprobar';
        }


        if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==0 ){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Contabilizar';
        }
        if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==1 ){ 
            $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Autorizar';
        }



 $dato['boton']         = '
         <a 
                       style="color:white;background-color:#009A3F" title="Más detalle..."  
                        href="index.php?opc=ver_factura&dato='.$dato['id_factura_detalle'].'" type="button" class="btn btn-default" >
                 <i class="fa fa-eye"></i>   </a>  
        ';
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}






function table_ingre()
{ 
	$Consult          = new ModelCliente();
    
    $movements        = $Consult->table_ingre();
    $file             = array();
    $total_inversion =0;

    $i            = 0;

$x=0;
for ($i=0; $i < ($movements['totalfila']); $i++) { 
        $x++;
        $dato['id']               =  $movements[$i]['id_factura_detalle'];
        $dato['idlaptop']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['id_factura_detalle']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha_label']         =  $movements[$i]['fecha_label'];
        $dato['prioridad']         = $movements[$i]['prioridad'];
        $dato['area']         = $movements[$i]['area'] . ' - '. $movements[$i]['subarea'];
        $dato['subarea']         = $movements[$i]['subarea'];
        $dato['monto_total']         ="$ ". number_format($movements[$i]['total'],2);
        $dato['comentarios']         = $movements[$i]['comentarios'];

        $mostrar=$movements['totalfila'];

        $dato['estado']         ='
        <script>document.getElementById("task-count").textContent ='.$mostrar.';</script>
        <p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['estado'];
        $dato['orden_compra']         = $movements[$i]['orden_compra'];
        $dato['factura']         = $movements[$i]['factura'];
        $dato['proveedor']         = $movements[$i]['proveedor'];

        
   if($movements[$i]['prioridad']=='Alta'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #FFA500">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Media'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #dbd221">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Urgente'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #FF0000">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Baja'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #008000">'.$movements[$i]['prioridad'];
}



$dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['etapa'];

if( $movements[$i]['subareaid']>0 &&  $movements[$i]['estadofact']==1){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Verificar';
}
if( $movements[$i]['subareaid']==0 &&  $movements[$i]['estadofact']==1){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Aprobar';
}


if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==0 ){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Contabilizar';
}
if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==1 ){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Autorizar';
}



        /*
        
 <button 
		onclick="window.location.href='ver_factura.html'">
		<i class="fa fa-eye"></i>
																</button>
                                                                */
                                                                $dato['boton']         = '

                                                                <a class="btn btn-info btn-sm"
                                                                              style="color:white;background-color:#009A3F" title="Más detalle..."  
                                                                               href="index.php?opc=ver_factura&dato='.$dato['id_factura_detalle'].'" type="button" >
                                                                        <i class="fa fa-eye"></i>   </a>  
                                                               ';
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}





function table_anul()
{ 
	$Consult          = new ModelCliente();
    
    $movements        = $Consult->table_anul();
    $file             = array();
    $total_inversion =0;

    $i            = 0;

$x=0;
for ($i=0; $i < ($movements['totalfila']); $i++) { 
        $x++;
        $dato['id']               =  $movements[$i]['id_factura_detalle'];
        $dato['idlaptop']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['id_factura_detalle']           =  $movements[$i]['id_factura_detalle'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha_label']         =  $movements[$i]['fecha_label'];
        $dato['prioridad']         = $movements[$i]['prioridad'];
        $dato['area']         = $movements[$i]['area'] . ' - '. $movements[$i]['subarea'];
        $dato['subarea']         = $movements[$i]['subarea'];
        $dato['monto_total']         ="$ ". number_format($movements[$i]['total'],2);
        $dato['comentarios']         = $movements[$i]['comentarios'];

        
        $mostrar=$movements['totalfila'];

        $dato['estado']         ='
        <script>document.getElementById("task-count").textContent ='.$mostrar.';</script>
<p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['estado'];
        $dato['orden_compra']         = $movements[$i]['orden_compra'];
        $dato['factura']         = $movements[$i]['factura'];
        $dato['proveedor']         = $movements[$i]['proveedor'];

        
   if($movements[$i]['prioridad']=='Alta'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #FFA500">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Media'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #dbd221">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Urgente'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #FF0000">'.$movements[$i]['prioridad'];
}

if($movements[$i]['prioridad']=='Baja'){
    $dato['prioridad']         = '<p style="font-weight: bold;color: #008000">'.$movements[$i]['prioridad'];
}



$dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">'.$movements[$i]['etapa'];

if( $movements[$i]['subareaid']>0 &&  $movements[$i]['estadofact']==1){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Verificar';
}
if( $movements[$i]['subareaid']==0 &&  $movements[$i]['estadofact']==1){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Aprobar';
}


if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==0 ){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Contabilizar';
}
if($movements[$i]['estadofact']==4 && $movements[$i]['gerencia']==1 ){ 
    $dato['etapa']         ='<p style="background-color: #'.$movements[$i]['color'].';color:white">Por Autorizar';
}



 $dato['boton']         = '
         <a 
                       style="color:white;background-color:#009A3F" title="Más detalle..."  
                        href="index.php?opc=ver_factura&dato='.$dato['id_factura_detalle'].'" type="button" class="btn btn-default" >
                 <i class="fa fa-eye"></i>   </a>  
        ';
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}






function borrarcargarfact()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->borrarcargarfact();
    $tienedata=0;

for ($i=0; $i < ($movements['totalfila']); $i++) { 
    $tienedata=1;
//    $file[]               = $dato;
}
/*$result = array('data' => $file);
echo json_encode($result);
*/
echo $tienedata;
}






function borrar_archs()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->borrar_archs($_REQUEST['dato'],$_REQUEST['tbl'],$_REQUEST['dato2']);
    $tienedata=0;

for ($i=0; $i < ($movements['totalfila']); $i++) { 
    $tienedata=1;
//    $file[]               = $dato;
}
/*$result = array('data' => $file);
echo json_encode($result);
*/
echo $tienedata;
}



?>