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
		  pageLength: -1, // Mostrar todos los registros
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
     "ajax": {
			"url": "../../Controller/Controller_impresoras.php",
			"data": parametros,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
				{ "data": "fecha" },
                { "data": "fecha_compra" },
                { "data": "area" },
                { "data": "departamento" },
                { "data": "responsable" },
                { "data": "nombre_propietario" },
                { "data": "serie" },
                { "data": "macwifi" },
                { "data": "ip" },
                { "data": "estado" },
                             { "data": "pais_icono" },
                { "data": "boton" },
			]
	});
}



$(document).on("click", "#nuevoregistro", function () {
    $("#nuevoRegistroModal").modal('show');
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
 
 $("#tipoimpresion").val('');
 $("#numip").val('');
 $("#empresaprop").val('0'); 
 $("#dptocuenta").val('0');
 $("#txt_area").val('0');
 $("#txt_responsable_lap").val('0');
 $("#modal_crear_lap").modal('hide'); 
 limpiarCanvas();


});



cargar_marcas();
function cargar_marcas() {
    var parametros = {
        "txt_option": "3"
    };
    $.ajax({
        url: "../../Controller/Controller_impresoras.php",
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
        url: "../../Controller/Controller_impresoras.php",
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
        url: "../../Controller/Controller_impresoras.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#txt_responsable_lap").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}


cargar_propietarios();
function cargar_propietarios() {
    var parametros = {
        "txt_option": "9"
    };
    $.ajax({
        url: "../../Controller/Controller_impresoras.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#empresaprop").html(option);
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
        url: "../../Controller/Controller_impresoras.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#ceco_lap").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}



cargar_cuentas();
function cargar_cuentas() {
    var parametros = {
        "txt_option": "9"
    };
    $.ajax({
        url: "../../Controller/Controller_rfs.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#dptocuenta").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}




//guardar



$(document).on("click","#btn_save_laptop",function(){

                var fecha             = $("#fecha_lap").val();
                var valor             = $("#valor_lap").val();
                var ceco             = $("#ceco_lap").val();
                var marca             = $("#txt_marcalap").val();
                var modelo             = $("#txt_modelolap").val();
                var serie             = $("#serie_lap").val();
                var macwifi             = $("#macwifi_lap").val();
                var tipoimpresion             = $("#tipoimpresion").val();
                var empresaprop             = $("#empresaprop").val();
                var numip             = $("#numip").val();
                var responsable_lap             = $("#txt_responsable_lap").val();
                var dptocuenta             = $("#dptocuenta").val();
                var area             = $("#txt_area").val();
                var contratorenting             = $("#txt_contratorenting").val();
                var fecha_iniciocontrato             = $("#fecha_iniciocontrato").val();
                var fecha_fincontrato             = $("#fecha_fincontrato").val();
                var pais             = $("#pais").val();

                var sede             = $("#sede").val();
                var caracters             = $("#caracters").val();
                var tipocon             = $("#tipocon").val();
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
                    "empresaprop" :empresaprop,        
                    "tipoimpresion" :tipoimpresion,
                    "numip" :numip,
                    "responsable_lap":responsable_lap,
                    "canvasdata":canvasdata,
                    "dptocuenta":dptocuenta,
                    "area" :area, 
                    "contratorenting" :contratorenting, 
                    "fecha_iniciocontrato" :fecha_iniciocontrato, 
                    "fecha_fincontrato" :fecha_fincontrato, 
                    "pais":pais,    
                    
                    "sede":sede,    
                    "caracters":caracters,    
                    "tipocon":tipocon,    
                    "motivocambio":motivocambio,    
                    "observaciones":observaciones,    

                };
            
                $.ajax({
                    type: "POST",
                    url: "../../Controller/Controller_impresoras.php",
                    data : parametros,
                    beforeSend: function()
                    {
                        AlertaEspera('esperando')          
                    },   
                    success: function(data) {
                    var data = jQuery.parseJSON(data);
                    
                     if (data.result == 1) {
                            
                        mostrarAlertaExito('Impresora registrada correctamente!!');


                          $("#fecha_lap").val('');
                          $("#valor_lap").val('');
                          $("#ceco_lap").val('0');
                          $("#txt_marcalap").val('');
                          $("#txt_modelolap").val('');
                          $("#serie_lap").val('');
                          $("#macwifi_lap").val('');

                          $("#tipoimpresion").val('');
                          $("#numip").val('');
                          $("#empresaprop").val('0');
                          $("#txt_area").val('0');
                          $("#dptocuenta").val('0');
                          $("#txt_responsable_lap").val('0');
                          $("#txt_contratorenting").val('');
                          $("#fecha_iniciocontrato").val('');
                          $("#fecha_fincontrato").val('');
 $("#pais").val('');

 $("#sede").val('');
 $("#caracters").val('');
 $("#tipocon").val('');
 $("#motivocambio").val('');
 $("#observaciones").val('');

						  var parametros =
						  {
							  "txt_option": '2',
							  "table": "#table_clientes"
						  
						  }
						  table_clientes(parametros);


                          $("#nuevoRegistroModal").modal('hide'); 
                          
                          limpiarCanvas();
                        }
                        else {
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


 $("#tipoimpresion").val($(this).attr("tipo_impresion"));
 $("#empresaprop").val($(this).attr("empresa_propietaria"));
 $("#numip").val($(this).attr("ip"));

 $("#fecha_lap").val($(this).attr("fecha_compralabel"));
 $("#txt_responsable_lap").val($(this).attr("numnomina"));
 $("#pais").val($(this).attr("pais"));

 $("#sede").val($(this).attr("sede"));
 $("#caracters").val($(this).attr("caracteristica"));
 $("#tipocon").val($(this).attr("tipoconexion"));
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


  $("#dptocuenta").val($(this).attr("dpto_cuenta"));
  $("#dptocuenta").select2();
  $("#txt_area").val($(this).attr("area"));

  $("#txt_contratorenting").val($(this).attr("contrato"));
  $("#fecha_iniciocontrato").val($(this).attr("fechainicio"));
  $("#fecha_fincontrato").val($(this).attr("fechafin"));
if($(this).attr("contrato")=='Sí'){
    
    var ocultarrenting = document.getElementById("ocultarrenting");
   // var ocultarrenting2 = document.getElementById("ocultarrenting2");
    ocultarrenting.style.display = "block"; // Show the section
  //  ocultarrenting2.style.display = "block"; // Show the section
} else {
    
    var ocultarrenting = document.getElementById("ocultarrenting");
   // var ocultarrenting2 = document.getElementById("ocultarrenting2");
    ocultarrenting.style.display = "none"; // Show the section
   // ocultarrenting2.style.display = "none"; // Show the section
}

 
document.getElementById("fecha_lap").setAttribute("readonly", "true");
document.getElementById("txt_marcalap").setAttribute("readonly", "true");
document.getElementById("txt_modelolap").setAttribute("readonly", "true");
document.getElementById("serie_lap").setAttribute("readonly", "true");
//document.getElementById("macwifi_lap").setAttribute("readonly", "true");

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
    var tipoimpresion             = $("#tipoimpresion").val();
    var empresaprop             = $("#empresaprop").val();
    var numip             = $("#numip").val();
    var responsable_lap             = $("#txt_responsable_lap").val();
    
    var id_equipo             = $("#id_equipo_lap").val();
    var estado             = $("#estado").val();
    var dptocuenta             = $("#dptocuenta").val();

    var area             = $("#txt_area").val();

    
    var contratorenting             = $("#txt_contratorenting").val();
    var fecha_iniciocontrato             = $("#fecha_iniciocontrato").val();
    var fecha_fincontrato             = $("#fecha_fincontrato").val();
                var pais             = $("#pais").val();

                
                var sede             = $("#sede").val();
                var caracters             = $("#caracters").val();
                var tipocon             = $("#tipocon").val();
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
        "tipoimpresion" :tipoimpresion,        
                    "empresaprop" :empresaprop,
                    "numip" :numip,
        "responsable_lap":responsable_lap,
        "idequipo":id_equipo,
        "estado":estado,
        "canvasdata":canvasdata,
        "dptocuenta":dptocuenta,
        "area" :area,    
        "contratorenting" :contratorenting, 
        "fecha_iniciocontrato" :fecha_iniciocontrato, 
        "fecha_fincontrato" :fecha_fincontrato, 
 "pais":pais,    

          "sede":sede,    
                    "caracters":caracters,    
                    "tipocon":tipocon,    
                    "motivocambio":motivocambio,    
                    "observaciones":observaciones,    
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_impresoras.php",
        data : parametros,
        beforeSend: function()
        {
            AlertaEspera('esperando')          
        },   
        success: function(data) {
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
                
            mostrarAlertaExito('Impresora registrada correctamente!!');


               $("#fecha_lap").val('');
               $("#valor_lap").val('');
               $("#ceco_lap").val('0');
               $("#txt_marcalap").val('');
               $("#txt_modelolap").val('');
               $("#serie_lap").val('');
               $("#macwifi_lap").val('');
               
               $("#tipoimpresion").val('');
               $("#numip").val('');
               $("#empresaprop").val('0'); 
               $("#dptocuenta").val('0');
               $("#txt_area").val('0');
               $("#txt_responsable_lap").val('0');
              
               $("#txt_contratorenting").val('');
               $("#fecha_iniciocontrato").val('');
               $("#fecha_fincontrato").val('');
 $("#pais").val('');

 $("#sede").val('');
 $("#caracters").val('');
 $("#tipocon").val('');
 $("#motivocambio").val('');
 $("#observaciones").val('');

              var parametros =
              {
                  "txt_option": '2',
                  "table": "#table_clientes"
              
              }
              table_clientes(parametros);


              $("#nuevoRegistroModal").modal('hide'); 
               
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

        
    $('#dptocuenta').select2({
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