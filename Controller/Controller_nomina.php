<?php
require '../Conexion/conexion_mysqli.php';
include('../control_session.php');
include('../Model/Model_gb_global.php');
include('../Model/Model_nomina.php');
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
                        registrar2();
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

        $dato['idlaptop']           =  $movements[$i]['id_nomina'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha']         = $movements[$i]['FecAlt'];
        $dato['ceco_compra']         = $movements[$i]['CeCoste'];
        $dato['Centro_coste']         = $movements[$i]['Centro_coste'];
        $dato['ccfinal']         = $movements[$i]['CeCoste']. "|". str_replace(" ","_",$movements[$i]['Centro_coste']);
        $dato['N_Pers']         = $movements[$i]['N_Pers'];
        $dato['Soc']         = $movements[$i]['Soc'];
        $dato['Division_de_personal']         = $movements[$i]['Division_de_personal'];
        $dato['Subdivision_de_personal']         = $movements[$i]['Subdivision_de_personal'];
        $dato['Posicion']         = $movements[$i]['Posicion'];
        $dato['Descripcion_Posicion']         = $movements[$i]['Descripcion_Posicion'];
        $dato['CodFunc']         = $movements[$i]['CodFunc'];
        $dato['Funcion']         = $movements[$i]['Funcion'];
        $dato['Unidad_organizativa']         = $movements[$i]['Unidad_organizativa'];
        $dato['Nombre_trabajador']         = $movements[$i]['Nombre_trabajador'];
        $dato['Cedula']         = $movements[$i]['Cedula'];
        $dato['estado']         = $movements[$i]['estado'];
        
        $dato['boton']         =  '<button type="button" id ="'.$dato['idlaptop'].'"   fecha ="'.$dato['fecha'].'" 
         ceco_compra ="'.$dato['ccfinal'].'" Centro_coste ="'.$dato['Centro_coste'].'"
        N_Pers ="'.$dato['N_Pers'].'" Soc="'.$dato['Soc'].'"
        Division_de_personal="'.$dato['Division_de_personal'].'"   Subdivision_de_personal="'.$dato['Subdivision_de_personal'].'" 
         Posicion="'.$dato['Posicion'].'"    Descripcion_Posicion="'.$dato['Descripcion_Posicion'].'"   CodFunc="'.$dato['CodFunc'].'"  
        Funcion="'.$dato['Funcion'].'"   Unidad_organizativa="'.$dato['Unidad_organizativa'].'"   
        Nombre_trabajador="'.$dato['Nombre_trabajador'].'"   Cedula="'.$dato['Cedula'].'"  estado="'.$dato['estado'].'" 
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
        $cecodet = str_replace(" ","_",$movements[$i]["Centro_coste"]);
        $resp .= " <option value=".$movements[$i]["CeCoste"]."|".$cecodet."> " .$movements[$i]["CeCoste"]." - " .  $movements[$i]["Centro_coste"]." - " .  $movements[$i]["Empresa"]. " </option>";
         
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

    $data["datoaenviar"]   	        = $_POST['datoaenviar'];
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
	$data["fecha"]   	        = $_POST['fecha'];
    $data["ceco"]	        = $_POST['ceco'];
    $data["cedula"]	        = $_POST['cedula'];
    $data["nombre"]	        = $_POST['nombre'];
    $data["division"]	        = $_POST['division'];
    $data["subdivision"]	        = $_POST['subdivision'];
    $data["posicion"]	        = $_POST['posicion'];
    $data["des_posicion"]	        = $_POST['des_posicion'];
    $data["npers"]	        = $_POST['npers'];

    $data["estado"]	        = $_POST['estado'];
    $data["idequipo"]	        = $_POST['idequipo'];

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
    $movements  = $Consult->editar($data);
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

	$data["fecha"]   	        = $_POST['fecha'];
    $data["ceco"]	        = $_POST['ceco'];
    $data["cedula"]	        = $_POST['cedula'];
    $data["nombre"]	        = $_POST['nombre'];
    $data["division"]	        = $_POST['division'];
    $data["subdivision"]	        = $_POST['subdivision'];
    $data["posicion"]	        = $_POST['posicion'];
    $data["des_posicion"]	        = $_POST['des_posicion'];
    $data["npers"]	        = $_POST['npers'];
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







?>