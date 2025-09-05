<?php
require '../Conexion/conexion_mysqli.php';
include('../control_session.php');
include('../Model/Model_gb_global.php');
include('../Model/Model_laptops.php');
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
                        registrar_laptop();
                        break;

                        case "6":
                            editar_laptop();
                            break;
                            case "7":
                                cargar_nomina();
                                break;

                                case "8":
                                    cargar_cecos();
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
        $dato['idlaptop']           =  $movements[$i]['id_laptop'];//        mb_convert_encoding($movements[$i]['Nombre'], 'UTF-8', mb_list_encodings()); //utf8_encode(utf8_decode();// $movements[$i]['Nombre'];
        $dato['fecha']         = $movements[$i]['fechax'];
        $dato['fecha_compra']         = $movements[$i]['fecha_comprax'];
        $dato['fecha_compralabel']         =  $movements[$i]['fecha_compralabel'];
        $dato['ceco_compra']         = $movements[$i]['ceco'];
        $dato['procesador']         = $movements[$i]['procesador'] . ' - '.$movements[$i]['generacion'] . 'Th';
        $dato['procesador2']         = $movements[$i]['procesador'];
        $dato['memoria_ram']         = $movements[$i]['ram'];
        $dato['disco']         = $movements[$i]['almacenamiento'];
        $dato['Costo_Laptop']         = $movements[$i]['costo_compra'];
        $dato['hostname']         = $movements[$i]['hostname'];
        $dato['serie']         = $movements[$i]['serie'];
        $dato['macethernet']         = $movements[$i]['macethernet'];
        $dato['estado']         = $movements[$i]['estado'];
        $dato['sistema_operativo']         = $movements[$i]['sistema_operativo'];
        $dato['marca']         = $movements[$i]['marca'];
        $dato['generacion']         = $movements[$i]['generacion'];
        $dato['modelo']         = $movements[$i]['modelo'];
        $dato['numnomina']         = $movements[$i]['numnomina'];
        $dato['macwifi']         = $movements[$i]['macwifi'];
        $dato['firma']         = "<img src='".$movements[$i]['firma']."'> ";

        
        $dato['dpto_cuenta']         = $movements[$i]['dpto_cuenta'];
        $dato['area']         = $movements[$i]['area'];
        $dato['id_area']         = $movements[$i]['id_area'];
        $dato['responsable']         = $movements[$i]['responsable'];
        $dato['departamento']         = $movements[$i]['departamento'];
        $dato['tipo_equipo']         = $movements[$i]['tipo_equipo'];
            $dato['office']         = $movements[$i]['office'];
            $dato['windows']         = $movements[$i]['windows'];



            
        //$dato['procgene']         = $movements[$i]['procgene']; 
        
        $dato['boton']         = '<button type="button"
        id ="'.$dato['idlaptop'].'" fecha ="'.$dato['fecha'].'" fecha_compra ="'.$dato['fecha_compra'].'" ceco_compra ="'.$dato['ceco_compra'].'"
        procesador ="'.$dato['procesador'].'" memoria_ram ="'.$dato['memoria_ram'].'" disco ="'.$dato['disco'].'" Costo_Laptop ="'.$dato['Costo_Laptop'].'"
        hostname ="'.$dato['hostname'].'" serie ="'.$dato['serie'].'" macethernet ="'.$dato['macethernet'].'" estado="'.$dato['estado'].'"
        macwifi="'.$dato['macwifi'].'"   marca="'.$dato['marca'].'"  modelo="'.$dato['modelo'].'"  generacion="'.$dato['generacion'].'"  
        fecha_compralabel="'.$dato['fecha_compralabel'].'"   area="'.$dato['id_area'].'"   dpto_cuenta="'.$dato['dpto_cuenta'].'" 
        procesador2="'.$dato['procesador2'].'"   numnomina="'.$dato['numnomina'].'"   firma="'.$dato['firma'].'"    sistema_operativo="'.$dato['sistema_operativo'].'"  
          tipo_equipo="'.$dato['tipo_equipo'].'"   office="'.$dato['office'].'"   windows="'.$dato['windows'].'" 
        style="color:white;background-color:#F39200" class="pull-right btn btn-default btn_editar_equipo" >
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg>
        </button>

       

        </button>
        
        ';

      
        /*

         <button type="button"
        id ="'.$dato['idlaptop'].'" fecha ="'.$dato['fecha'].'" fecha_compra ="'.$dato['fecha_compra'].'" ceco_compra ="'.$dato['ceco_compra'].'"
        procesador ="'.$dato['procesador'].'" memoria_ram ="'.$dato['memoria_ram'].'" disco ="'.$dato['disco'].'" Costo_Laptop ="'.$dato['Costo_Laptop'].'"
        hostname ="'.$dato['hostname'].'" serie ="'.$dato['serie'].'" macethernet ="'.$dato['macethernet'].'" estado="'.$dato['estado'].'"
        macwifi="'.$dato['macwifi'].'"   marca="'.$dato['marca'].'"  modelo="'.$dato['modelo'].'"  generacion="'.$dato['generacion'].'"  
        fecha_compralabel="'.$dato['fecha_compralabel'].'" 
        style="color:white;background-color:#009A3F" class="pull-right btn btn-default btn_asignar_equipo" >
</svg>
Asignar


        if($movements[$i]['Antedentes']!='No'){
            //SI TIENE
            //$dato['Antedentes']         ='<label style="color:white;background-color:red">Sí</label>';
            $dato['Antedentes']         = '<button type="button" style="color:white;background-color:#F39200" class="pull-right btn btn-default" id="sendEmail">Sí
            </button>';
            $dato['Comentario']         =  'SÍ HAY PROCESOS PENALES ASOCIADOS';
           } else {
            $dato['Antedentes']         = '<button type="button" style="color:white;background-color:#009A3F" class="pull-right btn btn-default" id="sendEmail">No
            </button>';
            $dato['Comentario']         =  'NO HAY PROCESOS PENALES ASOCIADOS';

            }

       if($movements[$i]['Examen_seguridad']=='Aprobado'){
        //SI TIENE
        //$dato['Antedentes']         ='<label style="color:white;background-color:red">Sí</label>';
        $dato['Examen_seguridad']         = '<button type="button" style="color:white;background-color:#009A3F" class="pull-right btn btn-default" id="sendEmail">Aprobado
        </button>';
       } else {
        $dato['Examen_seguridad']         = '<button type="button" style="color:white;background-color:#F39200" class="pull-right btn btn-default" id="sendEmail">No existe registro
        </button>';
        }
        */
        //$dato['Comentario']         =  iconv('ISO-8859-1', 'UTF-8', $movements[$i]['Comentario']); 
        /*$dato['button']        =  '

                             <button type="button" log_id="'.$data['id'].'" 
                                                       log_nombre="'.$data['nombre'].'"  log_identificacion="'.$data['codigo'].'"
                                                       class="btn btn-xs btn-warning btn_load_edit_cliente"><acronym title="Editar Cliente!" lang="es"><i class="far fa-edit"></i></acronym></button>
                                  <button type="button" log_id ="'.$data['id'].'" log_nombre="'.$data['nombre'].'" log_identificacion="'.$data['codigo'].'"    class="btn btn-xs btn-danger btn_delete_cliente"><acronym title="Eliminar cliente!" lang="es"><i class="fa fa-trash" aria-hidden="true"></i></acronym></button>';
                                  */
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





function registrar_laptop()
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
    $data["maceth"]	        = $_POST['maceth'];
    $data["txt_procesadorlaptop"]	        = $_POST['txt_procesadorlaptop'];
    $data["txt_genelap"]	        = $_POST['txt_genelap'];
    $data["txt_ramlaptop"]	        = $_POST['txt_ramlaptop'];
    $data["txt_almlap"]	        = $_POST['txt_almlap'];
    $data["hostname"]	        = $_POST['hostname'];
    $data["responsable_lap"]	        = $_POST['responsable_lap'];
    $data["solaptop"]	        = $_POST['solaptop'];
    $data["canvasdata"]	        = $_POST['canvasdata'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
   
    $data["dptocuenta"]	        = $_POST['dptocuenta'];
    $data["area"]	        = $_POST['area'];

    $data["tipoequipo"]	        = $_POST['tipoequipo'];
    $data["office"]	        = $_POST['office'];
    $data["windows"]	        = $_POST['windows'];

    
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
    $movements  = $Consult->registrar_laptop($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}





function editar_laptop()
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
    $data["maceth"]	        = $_POST['maceth'];
    $data["txt_procesadorlaptop"]	        = $_POST['txt_procesadorlaptop'];
    $data["txt_genelap"]	        = $_POST['txt_genelap'];
    $data["txt_ramlaptop"]	        = $_POST['txt_ramlaptop'];
    $data["txt_almlap"]	        = $_POST['txt_almlap'];
    $data["hostname"]	        = $_POST['hostname'];
    $data["estado"]	        = $_POST['estado'];
    $data["idequipo"]	        = $_POST['idequipo'];
    $data["responsable_lap"]	        = $_POST['responsable_lap'];
    $data["solaptop"]	        = $_POST['solaptop'];
    $data["canvasdata"]	        = $_POST['canvasdata'];
    $data["txt_user"]		                = $_SESSION["gb_id_user"];
 
    $data["dptocuenta"]	        = $_POST['dptocuenta'];
    $data["area"]	        = $_POST['area'];
   
    
    $data["tipoequipo"]	        = $_POST['tipoequipo'];
    $data["office"]	        = $_POST['office'];
    $data["windows"]	        = $_POST['windows'];
    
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
    $movements  = $Consult->editar_laptop($data);
    foreach ($movements as $movement) {

        $dato["result"]   = $movement["result"];
        $dato["error"]    = $movement["error"];
    }
    echo json_encode($dato);
}







?>