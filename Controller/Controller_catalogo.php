<?php
require '../Conexion/conexion_mysqli.php';
include('../control_session.php');
include('../Model/Model_gb_global.php');
include('../Model/Model_catalogo.php');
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
                table_clientes1();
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

                            case "10":
                                registrar1();
                                break;
        
                                case "11":
                                    editar1();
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

                           /*             
        case "10":
            table_modelos();
            break;

            case "11":
                registrar_modelo();
                break;
*/
                
                case "12":
                    editar_modelo();
                    break;

                    case "13":
                        table_gabinetes();
                        break;

                        
                    case "14":
                        registrar_gabinete();
                        break;

                        
                        case "15":
                            editar_gabinete();
                            break;


                            case "16":
                                table_cecos();
                                break;
        
                                
                            case "17":
                                registrar_ceco();
                                break;
        
                                
                                case "18":
                                    editar_ceco();
                                    break;

                                    
                            case "19":
                                registrar2();
                                break;
        
                                case "20":
                                    editar2();
                                    break;

                                    case "21":
                                        table_clientes2();
                                        break;
                 

                                        case "22":
                                            eliminar_area();
                                            break;
                       
                                            case "23":
                                                eliminar_subarea();
                                                break;
                           
                                                case "24":
                                                    eliminar_ceco();
                                                    break;
                           
                                                    case "25":
                                                        eliminar_ccontable();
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
        $dato['id_catalogo']           =  $movements[$i]['id_area'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['descripcion']         = $movements[$i]['area'];
     
        $dato['boton']         = '
        <button type="button"
        id ="'.$dato['id_catalogo'].'" descripcion ="'.$dato['descripcion'].'"
        style="color:white;background-color:#F39200" class="pull-right btn btn-default btn_editar_equipo" >
   <i class="fa fa-edit"></i>
        </button> 
          <button type="button"
        id ="'.$dato['id_catalogo'].'" descripcion ="'.$dato['descripcion'].'"
        style="color:white;background-color:red" class="pull-right btn btn-default btn_eliminar_area" >
        <i class="fa fa-trash"></i>
        </button> 
       ';
      
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}


function table_clientes1()
{ 
	$Consult          = new ModelCliente();
    $movements        = $Consult->table_clientes1();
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
        $dato['id_catalogo']           =  $movements[$i]['id_subarea'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['descripcion']         = $movements[$i]['subarea'];
        $dato['area']         = $movements[$i]['id_area'];
        $dato['areades']         = $movements[$i]['area'];
     
        $dato['boton']         = '
        <button type="button"
        id ="'.$dato['id_catalogo'].'" descripcion ="'.$dato['descripcion'].'" area ="'.$dato['area'].'"
        style="color:white;background-color:#F39200" class="pull-right btn btn-default btn_editar_equipo" >
        <i class="fa fa-edit"></i>
        </button>
         <button type="button"
        id ="'.$dato['id_catalogo'].'" descripcion ="'.$dato['descripcion'].'"
        style="color:white;background-color:red" class="pull-right btn btn-default btn_eliminar_subarea" >
        <i class="fa fa-trash"></i>
        </button>   ';
      
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}
    



function table_clientes2()
{ 
	$Consult          = new ModelCliente();
    $movements        = $Consult->table_clientes2();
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
        $dato['id_catalogo']           =  $movements[$i]['id_cuenta_contable'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['numcuenta']         = $movements[$i]['numcuenta'];
        $dato['descripcion']         = $movements[$i]['descripcion'];
     
        $dato['boton']         = '
        <button type="button"
        id ="'.$dato['id_catalogo'].'" descripcion ="'.$dato['descripcion'].'" numcuenta ="'.$dato['numcuenta'].'"
        style="color:white;background-color:#F39200" class="pull-right btn btn-default btn_editar_equipo" >
    <i class="fa fa-edit"></i>
        </button> 
         <button type="button"
        id ="'.$dato['id_catalogo'].'" descripcion ="'.$dato['descripcion'].'"
        style="color:white;background-color:red" class="pull-right btn btn-default btn_eliminar_ccontable" >
        <i class="fa fa-trash"></i>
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
      
        $resp .= " <option value=" . $movements[$i]["id_area"]. "> " .$movements[$i]["area"]. " </option>";
         
    }
    return printf($resp);
}



function registrar()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();

    $data["descripcion"]   	        = $_POST['descripcion'];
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
	
    $data["descripcion"]   	        = $_POST['descripcion'];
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



/*=============================================
TABLE CLIENTES
=============================================*/
function table_gabinetes()
{ 
	$Consult          = new ModelCliente();
    $movements        = $Consult->table_gabinetes();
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
        $dato['id_catalogo_gabinete']           =  $movements[$i]['id_catalogo_gabinete'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['numero']         = $movements[$i]['numero'];
        $dato['ubicacion']         = $movements[$i]['ubicacion'];


        $dato['boton']         = '
        <button type="button"
        id ="'.$dato['id_catalogo_gabinete'].'" numero ="'.$dato['numero'].'" ubicacion ="'.$dato['ubicacion'].'" 
        style="color:white;background-color:#F39200" class="pull-right btn btn-default btn_editar_equipo" >
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg>
        </button>  ';
      
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}

    

function registrar_gabinete()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();

    $data["numerog"]   	        = $_POST['numerog'];
    $data["ubicacion"]	        = $_POST['ubicacion'];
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
    $movements  = $Consult->registrar_gabinete($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}


function editar_gabinete()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
	
    $data["ubicacion"]   	        = $_POST['ubicacion'];
    $data["numero"]	        = $_POST['numero'];
     $data["idcatalogo"]	        = $_POST['log_id_cliente'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->editar_gabinete($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}




/*=============================================
TABLE CLIENTES
=============================================*/
function table_cecos()
{ 
	$Consult          = new ModelCliente();
    $movements        = $Consult->table_cecos();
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
        $dato['id_catalogo_extintor']           =  $movements[$i]['id_ceco'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['ceco']         = $movements[$i]['ceco'];
        $dato['descripcion']         = $movements[$i]['descripcion'];
        $dato['cd']         = $movements[$i]['cd'];
        $dato['empresa']         = $movements[$i]['empresa'];

        $dato['boton']         = '
        <button type="button"
        id ="'.$dato['id_catalogo_extintor'].'" descripcion ="'.$dato['descripcion'].'" ceco ="'.$dato['ceco'].'" 
         cd ="'.$dato['cd'].'" empresa ="'.$dato['empresa'].'" 
        style="color:white;background-color:#F39200" class="pull-right btn btn-default btn_editar_equipo" >
   <i class="fa fa-edit"></i>
        </button>  
          <button type="button"
        id ="'.$dato['id_catalogo_extintor'].'" descripcion ="'.$dato['descripcion'].'"
        style="color:white;background-color:red" class="pull-right btn btn-default btn_eliminar_ceco" >
        <i class="fa fa-trash"></i>
        </button> 
        ';
      
        $file[]               = $dato;
    }
    $result = array('data' => $file);
    echo json_encode($result);
}

    

function registrar_ceco()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();

    $data["ceco"]   	        = $_POST['ceco'];
    $data["descripcion"]	        = $_POST['descripcion'];
    $data["empresa"]	        = $_POST['empresa'];
    $data["cd"]	        = $_POST['cd'];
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
    $movements  = $Consult->registrar_ceco($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}


function editar_ceco()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
	
    $data["ceco"]	        = $_POST['ceco'];
    $data["descripcion"]	        = $_POST['descripcion'];
    $data["empresa"]	        = $_POST['empresa'];
    $data["cd"]	        = $_POST['cd'];
     $data["idcatalogo"]	        = $_POST['log_id_cliente'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->editar_ceco($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}


function registrar1()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();

    $data["descripcion"]   	        = $_POST['descripcion'];
    $data["area"]   	        = $_POST['area'];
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
    $movements  = $Consult->registrar1($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}



function editar1()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
	
    $data["descripcion"]   	        = $_POST['descripcion'];
    $data["area"]	        = $_POST['area'];
     $data["idmarca"]	        = $_POST['log_id_cliente'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->editar1($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}






function registrar2()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();

    $data["descripcion"]   	        = $_POST['descripcion'];
    $data["ncuenta"]   	        = $_POST['ncuenta'];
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
    $movements  = $Consult->registrar2($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}



function editar2()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
	
    $data["descripcion"]   	        = $_POST['descripcion'];
    $data["ncuenta"]   	        = $_POST['ncuenta'];
     $data["idmarca"]	        = $_POST['log_id_cliente'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->editar2($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}



function eliminar_area()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
	
     $data["txt_id"]	        = $_POST['txt_id'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->eliminar_area($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}




function eliminar_subarea()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
	
     $data["txt_id"]	        = $_POST['txt_id'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->eliminar_subarea($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}



function eliminar_ceco()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
	
     $data["txt_id"]	        = $_POST['txt_id'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->eliminar_ceco($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}




function eliminar_ccontable()
{
    //$Global    = new ModelGlobal();
	$Consult   = new ModelCliente();
	
     $data["txt_id"]	        = $_POST['txt_id'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $i						                = 1;

    $movements  = $Consult->eliminar_ccontable($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}


?>