<?php
require '../Conexion/conexion_mysqli.php';
include('../control_session.php');
include('../Model/Model_gb_global.php');
include('../Model/Model_rfs.php');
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
                                        cargar_cuentas();
                                        break;

                                        case "10":
                                            cargar_propietarios();
                                            break;

                                            case "11":
                                                cargar_areas();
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

        $dato['idlaptop']           =  $movements[$i]['id_rf'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha']         = $movements[$i]['fechax'];
        $dato['fecha_compra']         = $movements[$i]['fecha_comprax'];
        $dato['fecha_compralabel']         =  $movements[$i]['fecha_compralabel'];
        $dato['ceco_compra']         = $movements[$i]['ceco'];
        $dato['numero_rf']         = $movements[$i]['numero_rf'];
        $dato['distancia']         = $movements[$i]['distancia'];
        $dato['Costo_Laptop']         = $movements[$i]['costo_compra'];
        $dato['serie']         = $movements[$i]['serie'];
        $dato['estado']         = $movements[$i]['estado'];
        $dato['marca']         = $movements[$i]['marca'];
        $dato['modelo']         = $movements[$i]['modelo'];
        $dato['ip']         = $movements[$i]['ip'];
        $dato['numnomina']         = $movements[$i]['numnomina'];
        $dato['macwifi']         = $movements[$i]['macwifi'];
        $dato['sup_nomina']         = $movements[$i]['sup_nomina'];
        $dato['dpto_cuenta']         = $movements[$i]['dpto_cuenta'];
        $dato['area']         = $movements[$i]['area'];
        $dato['id_area']         = $movements[$i]['id_area'];
        $dato['firma']         = "<img src='".$movements[$i]['firma']."'> ";

        $dato['empresa_propietaria']         = $movements[$i]['propietario'];
        $dato['nombre_propietario']         = $movements[$i]['nombre_propietario'];
        $dato['responsable']         = $movements[$i]['responsable'];
        $dato['departamento']         = $movements[$i]['departamento'];

        $dato['contrato']         = $movements[$i]['contrato'];
        $dato['fechainicio']         = $movements[$i]['fechainicontratox'];
        $dato['fechafin']         = $movements[$i]['fechafincontratox'];

 $dato['motivocambio']         = $movements[$i]['motivocambio'];
            $dato['observaciones']         = $movements[$i]['observaciones'];

            $dato['pais_id']         = $movements[$i]['pais_id'];
            $dato['pais_nombre']         = $movements[$i]['pais_nombre'];
            $dato['pais_icono']         = '<img src="'. $movements[$i]['pais_icono'] .'" title="'. $movements[$i]['pais_nombre'] .'"></img>';
            

        //$dato['procgene']         = $movements[$i]['procgene']; 
        
        $dato['boton']         = '<button type="button"  title="Editar" 
        id ="'.$dato['idlaptop'].'" fecha ="'.$dato['fecha'].'" fecha_compra ="'.$dato['fecha_compra'].'" 
        ceco_compra ="'.$dato['ceco_compra'].'" Costo_Laptop ="'.$dato['Costo_Laptop'].'"   area="'.$dato['id_area'].'"  
        serie ="'.$dato['serie'].'" estado="'.$dato['estado'].'"   empresa_propietaria="'.$dato['empresa_propietaria'].'"   
        macwifi="'.$dato['macwifi'].'"   marca="'.$dato['marca'].'"  modelo="'.$dato['modelo'].'"  
        fecha_compralabel="'.$dato['fecha_compralabel'].'"   numnomina="'.$dato['numnomina'].'"  
        firma="'.$dato['firma'].'"   numero_rf="'.$dato['numero_rf'].'"    distancia="'.$dato['distancia'].'" 
         ip="'.$dato['ip'].'"   sup_nomina="'.$dato['sup_nomina'].'"  dpto_cuenta="'.$dato['dpto_cuenta'].'" 
        contrato="'.$dato['contrato'].'"   fechainicio="'.$dato['fechainicio'].'"  fechafin="'.$dato['fechafin'].'" 
          pais="'.$dato['pais_id'].'"    motivocambio="'.$dato['motivocambio'].'"   observaciones="'.$dato['observaciones'].'"
        style="color:white;background-color:#F39200" class="pull-right btn btn-default btn_editar_equipo" >
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg>
        </button>
                      <a 
                       style="color:white;background-color:#009A3F" title="Generar PDF - Acta Entrega" target="_blank"
                        href="pdfrf.php?dato='.$dato['idlaptop'].'" type="button" class="pull-right btn btn-default" >
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-pdf" viewBox="0 0 16 16">
  <path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1"/>
  <path d="M4.603 12.087a.8.8 0 0 1-.438-.42c-.195-.388-.13-.776.08-1.102.198-.307.526-.568.897-.787a7.7 7.7 0 0 1 1.482-.645 20 20 0 0 0 1.062-2.227 7.3 7.3 0 0 1-.43-1.295c-.086-.4-.119-.796-.046-1.136.075-.354.274-.672.65-.823.192-.077.4-.12.602-.077a.7.7 0 0 1 .477.365c.088.164.12.356.127.538.007.187-.012.395-.047.614-.084.51-.27 1.134-.52 1.794a11 11 0 0 0 .98 1.686 5.8 5.8 0 0 1 1.334.05c.364.065.734.195.96.465.12.144.193.32.2.518.007.192-.047.382-.138.563a1.04 1.04 0 0 1-.354.416.86.86 0 0 1-.51.138c-.331-.014-.654-.196-.933-.417a5.7 5.7 0 0 1-.911-.95 11.6 11.6 0 0 0-1.997.406 11.3 11.3 0 0 1-1.021 1.51c-.29.35-.608.655-.926.787a.8.8 0 0 1-.58.029m1.379-1.901q-.25.115-.459.238c-.328.194-.541.383-.647.547-.094.145-.096.25-.04.361q.016.032.026.044l.035-.012c.137-.056.355-.235.635-.572a8 8 0 0 0 .45-.606m1.64-1.33a13 13 0 0 1 1.01-.193 12 12 0 0 1-.51-.858 21 21 0 0 1-.5 1.05zm2.446.45q.226.244.435.41c.24.19.407.253.498.256a.1.1 0 0 0 .07-.015.3.3 0 0 0 .094-.125.44.44 0 0 0 .059-.2.1.1 0 0 0-.026-.063c-.052-.062-.2-.152-.518-.209a4 4 0 0 0-.612-.053zM8.078 5.8a7 7 0 0 0 .2-.828q.046-.282.038-.465a.6.6 0 0 0-.032-.198.5.5 0 0 0-.145.04c-.087.035-.158.106-.196.283-.04.192-.03.469.046.822q.036.167.09.346z"/>
</svg></a>                    
        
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


    
function cargar_cuentas()
{
    $consult       = new ModelCliente;
    $movements     = $consult->cargar_cuentas();
    $resp       = ' <option value="0">--Seleccionar--</option>';

    for ($i=0; $i < ($movements['totalfila']); $i++) { 
        $resp .= " <option value=" . $movements[$i]["id_cuenta"]. "> " .$movements[$i]["nombre"]. " </option>";
         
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


    
function cargar_areas()
{
    $consult       = new ModelCliente;
    
    $movements     = $consult->cargar_areas();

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

	$data["fecha"]   	        = $_POST['fecha'];
    $data["valor"]	        = $_POST['valor'];
    $data["ceco"]	        = $_POST['ceco'];
    $data["marca"]	        = $_POST['marca'];
    $data["modelo"]	        = $_POST['modelo'];
    $data["serie"]	        = $_POST['serie'];
    $data["macwifi"]	        = $_POST['macwifi'];
    $data["numrf"]	        = $_POST['numrf'];
    $data["distancia"]	        = $_POST['distancia'];
    $data["numip"]	        = $_POST['numip'];
    $data["responsable_lap"]	        = $_POST['responsable_lap'];
    $data["dptocuenta"]	        = $_POST['dptocuenta'];
    $data["area"]	        = $_POST['area'];
    $data["txt_supervisor"]	        = $_POST['txt_supervisor'];
    $data["canvasdata"]	        = $_POST['canvasdata'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $data["empresaprop"]	        = $_POST['empresaprop'];
   
    $data["contratorenting"]	        = $_POST['contratorenting'];
    $data["fecha_iniciocontrato"]	        = $_POST['fecha_iniciocontrato'];
    $data["fecha_fincontrato"]	        = $_POST['fecha_fincontrato'];
 
         $data["motivocambio"]	        = $_POST['motivocambio'];
    $data["observaciones"]	        = $_POST['observaciones'];


    $data["pais"]	        = $_POST['pais'];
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
    $data["valor"]	        = $_POST['valor'];
    $data["ceco"]	        = $_POST['ceco'];
    $data["marca"]	        = $_POST['marca'];
    $data["modelo"]	        = $_POST['modelo'];
    $data["serie"]	        = $_POST['serie'];
    $data["macwifi"]	        = $_POST['macwifi'];
    $data["numrf"]	        = $_POST['numrf'];
    $data["distancia"]	        = $_POST['distancia'];
    $data["numip"]	        = $_POST['numip'];
    $data["responsable_lap"]	        = $_POST['responsable_lap'];
    
    $data["dptocuenta"]	        = $_POST['dptocuenta'];
    $data["area"]	        = $_POST['area'];
    $data["txt_supervisor"]	        = $_POST['txt_supervisor'];
    $data["estado"]	        = $_POST['estado'];
    $data["idequipo"]	        = $_POST['idequipo'];

    $data["canvasdata"]	        = $_POST['canvasdata'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
    $data["empresaprop"]	        = $_POST['empresaprop'];
   
    $data["contratorenting"]	        = $_POST['contratorenting'];
    $data["fecha_iniciocontrato"]	        = $_POST['fecha_iniciocontrato'];
    $data["fecha_fincontrato"]	        = $_POST['fecha_fincontrato'];

         $data["motivocambio"]	        = $_POST['motivocambio'];
    $data["observaciones"]	        = $_POST['observaciones'];


    $data["pais"]	        = $_POST['pais'];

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







?>