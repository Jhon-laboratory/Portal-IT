<?php
require '../Conexion/conexion_mysqli.php';
include('../control_session.php');
include('../Model/Model_gb_global.php');
include('../Model/Model_licencias.php');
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
    if (isset($_POST['busqueda'])){
        $_POST['busqueda']=$_POST['busqueda'];
    } else {
        $_POST['busqueda']='';
    }
    $movements        = $Consult->table_clientes($_POST['busqueda']);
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
        $dato['id_licencia']           =  $movements[$i]['id_licencia'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['cedula']         = $movements[$i]['cedula'];
        $dato['responsable']         = $movements[$i]['responsable'];
        $dato['tipo']         = $movements[$i]['tipo'];
        $dato['usuario']         = $movements[$i]['usuario'];
        $dato['estado']         =  $movements[$i]['estado'];
        $dato['almacen']         =  $movements[$i]['almacen'];
     
        if($movements[$i]['estado']==1){
            $dato['estadofin']='Activo';
                    } else {
                        $dato['estadofin']='Desconocido';
                    }    

        if($movements[$i]['estado']==0){
            $dato['estadofin']='Inactivo';
                    }      

                    
            $dato['pais_id']         = $movements[$i]['pais_id'];
            $dato['pais_nombre']         = $movements[$i]['pais_nombre'];
            $dato['pais_icono']         = '<img src="'. $movements[$i]['pais_icono'] .'" title="'. $movements[$i]['pais_nombre'] .'"></img>';
            


        $dato['boton']         = '
        <button type="button"
        id ="'.$dato['id_licencia'].'" cedula ="'.$dato['cedula'].'" tipo ="'.$dato['tipo'].'" 
         almacen ="'.$dato['almacen'].'" estado ="'.$dato['estado'].'"   usuario ="'.$dato['usuario'].'" 
          pais="'.$dato['pais_id'].'"
        style="color:white;background-color:#F39200" class="pull-right btn btn-default btn_editar_equipo" >
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg>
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
      
        $resp .= " <option value=" . $movements[$i]["Cedula"]. "> " .$movements[$i]["Nombre_trabajador"]." - " .  $movements[$i]["Cedula"]. " </option>";
         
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

    $data["cedula"]   	        = $_POST['cedula'];
    $data["usuariores"]   	        = $_POST['usuariores'];
    $data["almacen"]   	        = $_POST['almacen'];
    $data["txt_estado"]   	        = $_POST['txt_estado'];
    $data["tipo"]	        = $_POST['tipo'];
    $data["pais"]	        = $_POST['pais'];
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


    $data["cedula"]   	        = $_POST['cedula'];
    $data["usuariores"]   	        = $_POST['usuariores'];
    $data["almacen"]   	        = $_POST['almacen'];
    $data["txt_estado"]   	        = $_POST['txt_estado'];
    $data["tipo"]	        = $_POST['tipo'];
    $data["idlicencia"]	        = $_POST['log_id_cliente'];
    $data["pais"]	        = $_POST['pais'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->editar($data);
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
        style="color:white;background-color:#F39200" class="pull-right btn btn-default btn_editar_modelo" >
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg>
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