<?php
require '../Conexion/conexion_mysqli.php';
include('../control_session.php');
include('../Model/Model_gb_global.php');
include('../Model/Model_marcas_modelos.php');
if (isset($_GET["txt_option"]) || isset($_POST["txt_option"])) {

    if (isset($_GET["txt_option"])) {
        $opt = $_GET["txt_option"];
    } else {
        $opt = $_POST["txt_option"];
    }

    switch ($opt) {

        case "2":
            table_clientes();
            break;

            case "3":
                consulta_marcas();
                break;

                case "4":
                    consulta_modelos();
                    break;

                    case "5":
                        registrar();
                        break;

                        case "6":
                            editar();
                            break;
                            case "7":
                                cargar_nomina();
                                break;

                                case "8":
                                    cargar_cecos();
                                    break;

                                    case "9":
                                        cargar_propietarios();
                                        break;

                                        
        case "10":
            table_modelos();
            break;

            case "11":
                registrar_modelo();
                break;

                
                case "12":
                    editar_modelo();
                    break;

                    case "13":
                        eliminar_equipo();
                        break;

                        
                    case "14":
                        eliminar_modelo();
                        break;
        default:
            echo "{failure:true}";
            break;
    }
}




/*=============================================
TABLE CLIENTES
=============================================*/
function table_clientes()
{ 
	$Consult          = new ModelCliente();
    $movements        = $Consult->table_clientes();
    $file             = array();
    $total_inversion =0;

    $i            = 0;

//print_r($movements[0]['Nombre']);
$x=0;
// ($movements['totalfila']-1)
for ($i=0; $i < ($movements['totalfila']); $i++) { 
       // echo ($data['Nombre']).'1<br>';
        $x++;
        $dato['id']               = $x;
        $dato['id_marca']           =  $movements[$i]['id_marca'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['marca']         = $movements[$i]['marca'];
        $dato['tipo']         = $movements[$i]['tipo'];
        $dato['estado']         =  $movements[$i]['estado'];
        $dato['tipofin']='';
        if($movements[$i]['estado']==1){
            $dato['estadofin']='Activo';
                    } else {
                        $dato['estadofin']='Desconocido';
                    }    

        if($movements[$i]['tipo']==1){
            $dato['tipofin']='Laptop';
                    }      
                    if($movements[$i]['tipo']==2){
            $dato['tipofin']='Celulares';
                    }      
                    if($movements[$i]['tipo']==3){
            $dato['tipofin']='RFs';
                    }      
                    if($movements[$i]['tipo']==4){
            $dato['tipofin']='Impresoras';
                    }

        $dato['boton']         = '
     
      <button type="button"
        id ="'.$dato['id_marca'].'" marca ="'.$dato['marca'].'" tipo ="'.$dato['tipo'].'" 
        style="color:white;" class="pull-right btn btn-danger btn_eliminar_equipo" >
        <i class="fa fa-trash"></i>
        </button>
           <button type="button" title="Ver Modelos"
        id ="'.$dato['id_marca'].'"  marca ="'.$dato['marca'].'"
        style="color:white;background-color:#009A3F" class="pull-right btn btn-default btn_select_servicio_cliente" >
      <i class="fa fa-eye"></i>
        </button>

        <button type="button"
        id ="'.$dato['id_marca'].'" marca ="'.$dato['marca'].'" tipo ="'.$dato['tipo'].'" 
        estado ="'.$dato['estado'].'"  
        style="color:white;background-color:#F39200" class="pull-right btn btn-default btn_editar_equipo" >
       <i class="fa fa-edit"></i>
        </button>

        ';
      
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}

    
function consulta_marcas()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->consulta_marcas();

    $resp       = ' <option value="">--Seleccionar--</option>';

    for ($i=0; $i < ($movements['totalfila']); $i++) { 
      
        $resp .= " <option value=" . $movements[$i]["id_marca"]. "> " .$movements[$i]["marca"]. " </option>";
         
    }
    return printf($resp);
}


   
function consulta_modelos()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->consulta_modelos($_POST["idmarca"]);

    $resp       = ' <option value="">--Seleccionar--</option>';

    for ($i=0; $i < ($movements['totalfila']); $i++) { 
      
        $resp .= " <option value=" . $movements[$i]["id_modelo"]. "> " .$movements[$i]["modelo"]. " </option>";
         
    }
    return printf($resp);
}

    
function cargar_nomina()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->cargar_nomina();

    $resp       = ' <option value="0">--Seleccionar--</option>';

    for ($i=0; $i < ($movements['totalfila']); $i++) { 
      
        $resp .= " <option value=" . $movements[$i]["N_Pers"]. "> " .$movements[$i]["Nombre_trabajador"]." - " .  $movements[$i]["Cedula"]. " </option>";
         
    }
    return printf($resp);
}


function cargar_cecos()
{
    $consult       = new ModelCliente;
    $movements     = $consult->cargar_cecos();
    $resp       = ' <option value="0">--Seleccionar--</option>';

    for ($i=0; $i < ($movements['totalfila']); $i++) { 
      
        $resp .= " <option value=" . $movements[$i]["CeCoste"]. "> " .$movements[$i]["CeCoste"]." - " .  $movements[$i]["Centro_coste"]." - " .  $movements[$i]["Empresa"]. " </option>";
         
    }
    return printf($resp);
}


    
function cargar_propietarios()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->cargar_propietarios();

    $resp       = ' <option value="0">--Seleccionar--</option>';

    for ($i=0; $i < ($movements['totalfila']); $i++) { 
      
        $resp .= " <option value=" . $movements[$i]["id_propietario"]. "> " .$movements[$i]["propietario"]. " </option>";
         
    }
    return printf($resp);
}



function registrar()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();

    $data["marca_nombre"]   	        = $_POST['marca_nombre'];
    $data["tipo"]	        = $_POST['tipo'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    /*
    foreach ($data as $key => $value) {
        $data[$key] = $mysqli->real_escape_string($data[$key]);
        if ($i > 20) {
            $Global->salir_json("2", "error excede la cantidad de parametros!!");
        }
        $i++;
    }
    */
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
	
    $data["marca_nombre"]   	        = $_POST['marca_nombre'];
    $data["tipo"]	        = $_POST['tipo'];
    $data["txt_estado"]	        = $_POST['txt_estado'];
    $data["idmarca"]	        = $_POST['log_id_cliente'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->editar($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}



function eliminar_equipo()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
	
    $data["id"]   	        = $_POST['id'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->eliminar_equipo($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}




function eliminar_modelo()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
	
    $data["id"]   	        = $_POST['id'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->eliminar_modelo($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}
/*=============================================
TABLE MODELOS
=============================================*/
function table_modelos()
{ 
	$Consult          = new ModelCliente();
    $movements        = $Consult->consulta_modelos($_POST['txt_id']);
    $file             = array();
    $total_inversion =0;

    $i            = 0;

//print_r($movements[0]['Nombre']);
$x=0;
// ($movements['totalfila']-1)
for ($i=0; $i < ($movements['totalfila']); $i++) { 
       // echo ($data['Nombre']).'1<br>';
        $x++;
        $dato['id']               = $x;
        $dato['id_modelo']           =  $movements[$i]['id_modelo'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['modelo']         = $movements[$i]['modelo'];
        $dato['estado']         =  $movements[$i]['estado'];
        if($movements[$i]['estado']==1){
            $dato['estadofin']='Activo';
                    } else {
                        $dato['estadofin']='Desconocido';
                    }    

        $dato['boton']         = '

        <button type="button"
        id ="'.$dato['id_modelo'].'" modelo ="'.$dato['modelo'].'"
        style="color:white;" class="pull-right btn btn-danger btn_eliminar_modelo" >
        <i class="fa fa-trash"></i>
        </button>
        <button type="button"
        id ="'.$dato['id_modelo'].'" modelo ="'.$dato['modelo'].'"
        style="color:white;background-color:#F39200" class="pull-right btn btn-default btn_editar_modelo" >
        <i class="fa fa-edit"></i>
        </button>
        ';
      
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}




function registrar_modelo()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();

    $data["txt_modelo"]   	        = $_POST['txt_modelo'];
    $data["idmarca"]	        = $_POST['idmarca'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    /*
    foreach ($data as $key => $value) {
        $data[$key] = $mysqli->real_escape_string($data[$key]);
        if ($i > 20) {
            $Global->salir_json("2", "error excede la cantidad de parametros!!");
        }
        $i++;
    }
    */
    $movements  = $Consult->registrar_modelo($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}


function editar_modelo()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
	
    $data["txt_modelo"]   	        = $_POST['txt_modelo'];
    $data["log_id_modelo"]	        = $_POST['log_id_modelo'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->editar_modelo($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}





?>