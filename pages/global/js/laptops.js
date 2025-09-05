var parametros =
{
    "txt_option": '2',
    "table": "#table_clientes"

}
table_clientes(parametros);
function table_clientes(parametros) {

	$(parametros.table).dataTable().fnDestroy();
	var dt = $(parametros.table).DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'copy',
                text: 'Copiar',
                className: 'btn btn-sm'
            },
            {
                extend: 'csv',
                text: 'CSV',
                className: 'btn btn-sm'
            },
            {
                extend: 'excel',
                text: 'Excel',
                className: 'btn btn-sm'
            },
            {
                extend: 'pdf',
                text: 'PDF',
                className: 'btn btn-sm'
            },
            {
                extend: 'print',
                text: 'Imprimir',
                className: 'btn btn-sm'
            }
        ],
        language: {
            lengthMenu: "Mostrar _MENU_ registros",
            zeroRecords: "No se encontraron resultados",
            info: "Mostrando página _PAGE_ de _PAGES_",
            infoEmpty: "Cargando datos...",
            infoFiltered: "(filtrado de _MAX_ registros totales)",
            search: "Buscar:",
            paginate: {
                first: "Primero",
                last: "Último",
                next: "Siguiente",
                previous: "Anterior"
            },
        },
		"ajax": {
			"url": "../../Controller/Controller_laptops.php",
			"data": parametros,
			"type": "POST"
		},
	  pageLength: -1, // Mostrar todos los registros
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
      	"columns":
			[
				{ "data": "id" },
				{ "data": "fecha" },
                { "data": "fecha_compra" },
                { "data": "area" },
                { "data": "departamento" },
                { "data": "responsable" },
                { "data": "procesador" },
                { "data": "memoria_ram" },
                { "data": "disco" },
                { "data": "hostname" },
                { "data": "serie" },
                { "data": "macethernet" },
                { "data": "macwifi" },
                { "data": "pais_icono" },
       { "data": "estado" },
                { "data": "boton" },
			]
	});
}



$(document).on("click", "#nuevoregistro", function () {
    $("#modal_crear_lap").modal('show');

 $("#pais").val('');
    document.getElementById('btn_save_laptop').style.display =  'inherit';
    document.getElementById('btn_editar_laptop').style.display =  'none';

    document.getElementById("estado").setAttribute("disabled", "true");
    
    
 document.getElementById('addimagenultima').innerHTML ='';
 document.getElementById('addtitulo').innerHTML ='Crear Item';

    /*
 $('.select_txtcli').select2();  
 document.getElementById('txt_cliente').style.height = '400px';
  */

 $("#fecha_lap").val('');
 $("#valor_lap").val('');
 $("#ceco_lap").val('0');
 $("#txt_marcalap").val('');
 $("#txt_modelolap").val('');
 $("#serie_lap").val('');
 $("#macwifi_lap").val('');
 $("#maceth_lap").val('');
 $("#txt_procesadorlaptop").val('');
 $("#txt_genelap").val('');
 $("#txt_ramlaptop").val('');
 $("#txt_almlap").val('');
 $("#hostname").val('');
 $("#txt_responsable_lap").val('0');
 $("#solaptop").val('0');
 $("#modal_crear_lap").modal('hide'); 

$("#dptocuenta").val('0');
$("#txt_area").val('0');


$("#tipoequipo").val('');
$("#office").val('');
$("#windows").val('');
$("#correolic").val('');

limpiarCanvas();

});



cargar_marcas();
function cargar_marcas() {
    var parametros = {
        "txt_option": "3"
    };
    $.ajax({
        url: "../../Controller/Controller_laptops.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#txt_marcalap").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}

function cargarmodelo(dato) {
    var parametros = {
        "txt_option": "4",
		"idmarca":dato
    };
    $.ajax({
        url: "../../Controller/Controller_laptops.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#txt_modelolap").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}

cargar_nomina();
function cargar_nomina() {
    var parametros = {
        "txt_option": "7"
    };
    $.ajax({
        url: "../../Controller/Controller_laptops.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#txt_responsable_lap").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}



cargar_cecos();
function cargar_cecos() {
    var parametros = {
        "txt_option": "8"
    };
    $.ajax({
        url: "../../Controller/Controller_laptops.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#ceco_lap").html(option);
            //$('#ceco_lap').select2();  
        }
    });
}


//guardar



$(document).on("click","#btn_save_laptop",function(){
/*
    var canvasdata = $canvas.toDataURL();
    alert(canvasdata);
return false;*/

                var fecha             = $("#fecha_lap").val();
                var valor             = $("#valor_lap").val();
                var ceco             = $("#ceco_lap").val();
                var marca             = $("#txt_marcalap").val();
                var modelo             = $("#txt_modelolap").val();
                var serie             = $("#serie_lap").val();
                var macwifi             = $("#macwifi_lap").val();
                var maceth             = $("#maceth_lap").val();
                var txt_procesadorlaptop             = $("#txt_procesadorlaptop").val();
                var txt_genelap             = $("#txt_genelap").val();
                var txt_ramlaptop             = $("#txt_ramlaptop").val();
                var txt_almlap             = $("#txt_almlap").val();
                var hostname             = $("#hostname").val();
                var responsable_lap             = $("#txt_responsable_lap").val();
                var solaptop             = $("#solaptop").val();
        
                var dptocuenta             = $("#dptocuenta").val();
                var area             = $("#txt_area").val();

                var tipoequipo             = $("#tipoequipo").val();
                var office             = $("#office").val();
                var windows             = $("#windows").val();
                var correolic             = $("#correolic").val();
                var pais             = $("#pais").val();

                
  var empresaprop             = $("#empresaprop").val();
                var contratorenting             = $("#txt_contratorenting").val();
                var fecha_iniciocontrato             = $("#fecha_iniciocontrato").val();
                var fecha_fincontrato             = $("#fecha_fincontrato").val();
                var motivocambio             = $("#motivocambio").val();
                var observaciones             = $("#observaciones").val();



        if (sifirma!=0){
                    var canvasdata = $canvas.toDataURL();
                } else {
                    var canvasdata = 'Sin Firma';
                }


                var parametros = 
                {
                    "txt_option"           : '5',
                    "fecha":fecha,
                    "valor":valor,
                    "ceco":ceco,
                    "marca":marca,
                    "modelo":modelo,
                    "serie":serie,
                    "macwifi":macwifi,
                    "maceth":maceth,
                    "txt_procesadorlaptop" :txt_procesadorlaptop,        
                    "txt_genelap" :txt_genelap,
                    "txt_ramlaptop" :txt_ramlaptop,
                    "txt_almlap" :txt_almlap,
                    "hostname" :hostname,
                    "responsable_lap":responsable_lap,
                    "solaptop":solaptop,
                    "canvasdata":canvasdata,
                    "dptocuenta":dptocuenta,
                    "area" :area,      
                    "tipoequipo" :tipoequipo,      
                    "office" :office,      
                    "windows" :windows,      
                    "correolic" :correolic,  
                    "pais":pais,   
                                       
                    "empresaprop":empresaprop,    
                    "contratorenting":contratorenting,    
                    "fecha_iniciocontrato":fecha_iniciocontrato,    
                    "fecha_fincontrato":fecha_fincontrato,    
                    "motivocambio":motivocambio,    
                    "observaciones":observaciones,     
                };
            
                $.ajax({
                    type: "POST",
                    url: "../../Controller/Controller_laptops.php",
                    data : parametros,
                    beforeSend: function()
                    {
                       // AlertaEspera('esperando')          
                    },   
                    success: function(data) {
                    var data = jQuery.parseJSON(data);
                    
                     if (data.result == 1) {
                            
                        /*   NotifiExito("Agregado!");
                           AlertaExito('EXITO', 'EXITO');
*/
mostrarAlertaExito('Laptop registrada correctamente!!');

                          $("#fecha_lap").val('');
                          $("#valor_lap").val('');
                          $("#ceco_lap").val('0');
                          $("#txt_marcalap").val('');
                          $("#txt_modelolap").val('');
                          $("#serie_lap").val('');
                          $("#macwifi_lap").val('');
                          $("#maceth_lap").val('');
                          $("#txt_procesadorlaptop").val('');
                          $("#txt_genelap").val('');
                          $("#txt_ramlaptop").val('');
                          $("#txt_almlap").val('');
                          $("#hostname").val('');
                          $("#txt_responsable_lap").val('0');
                          $("#solaptop").val('0');
                          $("#modal_crear_lap").modal('hide'); 
                        
 $("#dptocuenta").val('0');
 $("#txt_area").val('0');

 
 $("#tipoequipo").val('');
 $("#office").val('');
 $("#windows").val('');
 $("#correolic").val('');
 $("#pais").val('');

  $("#empresaprop").val('0');
 $("#txt_contratorenting").val('');
 $("#fecha_iniciocontrato").val('');
 $("#fecha_fincontrato").val('');
 $("#motivocambio").val('');
 $("#observaciones").val('');


   limpiarCanvas();

						  var parametros =
						  {
							  "txt_option": '2',
							  "table": "#table_clientes"
						  
						  }
						  table_clientes(parametros);


                        }
                        else {
                           /*
                            NotifiError(data.error);
                            AlertaExito('EXITO', 'EXITO');
                            */
                            mostrarAlertaError('Error al registrar.');
                        }    
                        
                    },
                    async:false
                });
///COMO TODO ESTA OK, EJECUTAMOS SCRIPT             
   
});


//PARA LA ACCIÓN EDITAR
$("#table_clientes tbody").on("click","button.btn_editar_equipo",function(e)
{
    cargarmodelo($(this).attr("marca"));
    $("#nuevoRegistroModal").modal('show'); 
    //cargar_tipo_fotos(); //cargamos tipos fotos
    
    document.getElementById('btn_save_laptop').style.display =  'none';
    document.getElementById('btn_editar_laptop').style.display =  'inherit';
 //$("#txt_id_liq_foto").val($(this).attr("id_tareas_temp"));


 $("#id_equipo_lap").val($(this).attr("id"));
 $("#fecha_lap").val($(this).attr("fecha_compralabel"));
 //$("#fecha_lap").val('2024-5-01');
 $("#valor_lap").val($(this).attr("Costo_Laptop"));
 $("#ceco_lap").val($(this).attr("ceco_compra"));
 $("#txt_marcalap").val($(this).attr("marca"));
 $("#serie_lap").val($(this).attr("serie"));
 $("#macwifi_lap").val($(this).attr("macwifi"));

 //$("#ceco_lap").select2();

 $("#dptocuenta").val($(this).attr("dpto_cuenta"));
 $("#txt_area").val($(this).attr("area"));
 //$("#dptocuenta").select2();
/*
 var selectElement = document.getElementById("dptocuenta");
            
 // Añadir la clase 'select2'
 selectElement.classList.add("select2");

 // Inicializar Select2
 $(selectElement).select2();

 document.getElementById('dptocuenta').style.height = '400px';
*/

 $("#maceth_lap").val($(this).attr("macethernet"));
 $("#txt_procesadorlaptop").val($(this).attr("procesador2"));
 $("#txt_genelap").val($(this).attr("generacion"));
 $("#txt_ramlaptop").val($(this).attr("memoria_ram"));
 $("#txt_almlap").val($(this).attr("disco"));
 $("#hostname").val($(this).attr("hostname"));
 $("#fecha_lap").val($(this).attr("fecha_compralabel"));
 $("#txt_responsable_lap").val($(this).attr("numnomina"));
 $("#solaptop").val($(this).attr("sistema_operativo"));

 $("#tipoequipo").val($(this).attr("tipo_equipo"));
 $("#office").val($(this).attr("office"));
 $("#windows").val($(this).attr("windows"));
 $("#correolic").val($(this).attr("correo_office"));
 $("#pais").val($(this).attr("pais"));

 
 $("#empresaprop").val($(this).attr("empresa_propietaria"));
  $("#txt_contratorenting").val($(this).attr("contrato"));
  $("#fecha_iniciocontrato").val($(this).attr("fechainicio"));
  $("#fecha_fincontrato").val($(this).attr("fechafin"));
 $("#motivocambio").val($(this).attr("motivocambio"));
 $("#observaciones").val($(this).attr("observaciones"));


 document.getElementById('addimagenultima').innerHTML =$(this).attr("firma")
 
 $("#estado").removeAttr("disabled");
 //document.getElementById("estado").setAttribute("disabled", "false");

 $("#estado").val($(this).attr("estado"));
var dato1= $(this).attr("modelo");
setTimeout(() => {
    cargardato(dato1);
  }, 2000);


document.getElementById("fecha_lap").setAttribute("readonly", "true");
document.getElementById("txt_marcalap").setAttribute("readonly", "true");
document.getElementById("txt_modelolap").setAttribute("readonly", "true");
document.getElementById("serie_lap").setAttribute("readonly", "true");
//document.getElementById("macwifi_lap").setAttribute("readonly", "true");
//document.getElementById("maceth_lap").setAttribute("readonly", "true");
document.getElementById("txt_procesadorlaptop").setAttribute("disabled", "true");
document.getElementById("txt_genelap").setAttribute("disabled", "true");
//document.getElementById("hostname").setAttribute("readonly", "true");

document.getElementById('addtitulo').innerHTML ='Editar Item';


});

function cargardato(datax){
    $("#txt_modelolap").val(datax);
    /*
 $("#txt_responsable_lap").select2();
 $("#dptocuenta").select2();
 $("#ceco_lap").select2();*/
 cargarselectbusqueda();

}



//EDITAR

$(document).on("click","#btn_editar_laptop",function(){


    var fecha             = $("#fecha_lap").val();
    var valor             = $("#valor_lap").val();
    var ceco             = $("#ceco_lap").val();
    var marca             = $("#txt_marcalap").val();
    var modelo             = $("#txt_modelolap").val();
    var serie             = $("#serie_lap").val();
    var macwifi             = $("#macwifi_lap").val();
    var maceth             = $("#maceth_lap").val();
    var txt_procesadorlaptop             = $("#txt_procesadorlaptop").val();
    var txt_genelap             = $("#txt_genelap").val();
    var txt_ramlaptop             = $("#txt_ramlaptop").val();
    var txt_almlap             = $("#txt_almlap").val();
    var hostname             = $("#hostname").val();
    var id_equipo             = $("#id_equipo_lap").val();
    var estado             = $("#estado").val();
    var responsable_lap             = $("#txt_responsable_lap").val();   
    var solaptop             = $("#solaptop").val();
    var dptocuenta             = $("#dptocuenta").val();
    var area             = $("#txt_area").val();
    var tipoequipo             = $("#tipoequipo").val();
    var office             = $("#office").val();
    var windows             = $("#windows").val();
    var correolic             = $("#correolic").val();
                var pais             = $("#pais").val();

                  var empresaprop             = $("#empresaprop").val();
                var contratorenting             = $("#txt_contratorenting").val();
                var fecha_iniciocontrato             = $("#fecha_iniciocontrato").val();
                var fecha_fincontrato             = $("#fecha_fincontrato").val();
                var motivocambio             = $("#motivocambio").val();
                var observaciones             = $("#observaciones").val();


    if (sifirma!=0){
        var canvasdata = $canvas.toDataURL();
    } else {
        var canvasdata = 'Sin Firma';
    }

    
    var parametros = 
    {
        "txt_option"           : '6',
        "fecha":fecha,
        "valor":valor,
        "ceco":ceco,
        "marca":marca,
        "modelo":modelo,
        "serie":serie,
        "macwifi":macwifi,
        "maceth":maceth,
        "txt_procesadorlaptop" :txt_procesadorlaptop,        
        "txt_genelap" :txt_genelap,
        "txt_ramlaptop" :txt_ramlaptop,
        "txt_almlap" :txt_almlap,
        "hostname" :hostname,
        "idequipo":id_equipo,
        "estado":estado,
        "responsable_lap":responsable_lap,
        "solaptop":solaptop,
        "canvasdata":canvasdata,
        "dptocuenta":dptocuenta,
        "area" :area,      
        "tipoequipo" :tipoequipo,      
        "office" :office,      
        "windows" :windows,      
        "correolic":correolic,
 "pais":pais,    
                     "empresaprop":empresaprop,    
                    "contratorenting":contratorenting,    
                    "fecha_iniciocontrato":fecha_iniciocontrato,    
                    "fecha_fincontrato":fecha_fincontrato,    
                    "motivocambio":motivocambio,    
                    "observaciones":observaciones,   
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_laptops.php",
        data : parametros,
        beforeSend: function()
        {
            //AlertaEspera('esperando')          
        },   
        success: function(data) {
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
                
            mostrarAlertaExito('Laptop modificada correctamente!!');



              $("#fecha_lap").val('');
              $("#valor_lap").val('');
              $("#ceco_lap").val('0');
              $("#txt_marcalap").val('');
              $("#txt_modelolap").val('');
              $("#serie_lap").val('');
              $("#macwifi_lap").val('');

              $("#maceth_lap").val('');
              $("#txt_procesadorlaptop").val('');
              $("#txt_genelap").val('');
              $("#txt_ramlaptop").val('');
              $("#txt_almlap").val('');
              $("#hostname").val('');
              $("#txt_responsable_lap").val('0');
              $("#solaptop").val('0');

              $("#dptocuenta").val('0');
              $("#txt_area").val('0');

             $("#tipoequipo").val('');
               $("#office").val('');
               $("#windows").val('');
               $("#correolic").val('');
 $("#pais").val('');

  $("#empresaprop").val('0');
 $("#txt_contratorenting").val('');
 $("#fecha_iniciocontrato").val('');
 $("#fecha_fincontrato").val('');
 $("#motivocambio").val('');
 $("#observaciones").val('');


    $("#nuevoRegistroModal").modal('hide'); 

              var parametros =
              {
                  "txt_option": '2',
                  "table": "#table_clientes"
              
              }
              table_clientes(parametros);

              limpiarCanvas();

            }
            else {
                mostrarAlertaError('Error al editar.');
            }    
            
        },
        async:false
    });
///COMO TODO ESTA OK, EJECUTAMOS SCRIPT             

});



$(document).ready(function() {
    $('#txt_responsable_lap').select2({
        placeholder: 'Seleccione una opción...',
        allowClear: true,
        tags: false // With this, you can add data that are not in the select options
    });

    $('#ceco_lap').select2({
        placeholder: 'Seleccione una opción...',
        allowClear: true,
        tags: false // With this, you can add data that are not in the select options
    });
    
});



function mostrarcontratorenting(valor){
  
    var ocultarrenting = document.getElementById("ocultarrenting");
    var ocultarrenting2 = document.getElementById("ocultarrenting2");
    if (valor === "Sí") {
        ocultarrenting.style.display = "block"; // Show the section
        ocultarrenting2.style.display = "block"; // Show the section
    } else {
        ocultarrenting.style.display = "none"; // Hide the section
        ocultarrenting2.style.display = "none"; // Hide the section
        $("#fecha_fincontrato").val('');
        $("#fecha_iniciocontrato").val('');
      }

}