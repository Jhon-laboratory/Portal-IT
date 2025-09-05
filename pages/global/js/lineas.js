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
			"url": "../../Controller/Controller_lineas.php",
			"data": parametros,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
                { "data": "linea" },
                { "data": "plan_linea" },
                { "data": "ceco" },
                { "data": "empresa" },
                { "data": "ciudad" },
                { "data": "estado" },
                { "data": "operadora" },
                { "data": "addon" },
                             { "data": "pais_icono" },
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
 $("#linea").val('');
$("#plan").val('');
$("#ceco_lap").val('0');
 $("#ciudad").val('');
 $("#empresa").val('');
 $("#txt_estado").val('');
 $("#operadora").val('');
 $("#addon").val('');


 
});



//cargar_marcas();
function cargar_marcas() {
    var parametros = {
        "txt_option": "3"
    };
    $.ajax({
        url: "../../Controller/Controller_lineas.php",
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
        url: "../../Controller/Controller_lineas.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#txt_modelolap").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}

//cargar_nomina();
function cargar_nomina() {
    var parametros = {
        "txt_option": "7"
    };
    $.ajax({
        url: "../../Controller/Controller_lineas.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#txt_responsable_lap").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}


//cargar_propietarios();
function cargar_propietarios() {
    var parametros = {
        "txt_option": "9"
    };
    $.ajax({
        url: "../../Controller/Controller_lineas.php",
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
        url: "../../Controller/Controller_lineas.php",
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



$(document).on("click","#btn_save_cliente",function(){

                var  fecha_lap            = $("#fecha_lap").val();
                var linea             = $("#linea").val();
                var plan             = $("#plan").val();
                var ceco_lap             = $("#ceco_lap").val();
                var ciudad             = $("#ciudad").val();
                var empresa             = $("#empresa").val();
                var pais             = $("#pais").val();
                var operadora             = $("#operadora").val();
                var addon             = $("#addon").val();
                             
                var parametros = 
                {
                    "txt_option"           : '5',
                    "fecha_lap":fecha_lap,
                    "linea":linea,
                    "plan":plan,
                    "ceco_lap":ceco_lap,
                    "ciudad":ciudad,
                    "empresa":empresa,
                    "pais":pais,    
                    "operadora":operadora,    
                    "addon":addon,    
                };
            
                $.ajax({
                    type: "POST",
                    url: "../../Controller/Controller_lineas.php",
                    data : parametros,
                    beforeSend: function()
                    {
                        AlertaEspera('esperando')          
                    },   
                    success: function(data) {
                    var data = jQuery.parseJSON(data);
                    
                     if (data.result == 1) {
                            
                        mostrarAlertaExito('Línea registrada correctamente!!');

                           $("#fecha_lap").val('');
                            $("#linea").val('');
                          $("#plan").val('');
                           $("#ceco_lap").val('0');
                            $("#ciudad").val('');
                            $("#empresa").val('');
 $("#pais").val('');
 $("#operadora").val('');
 $("#addon").val('');
						  var parametros =
						  {
							  "txt_option": '2',
							  "table": "#table_clientes"
						  
						  }
						  table_clientes(parametros);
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
log_id_cliente='';

$("#table_clientes tbody").on("click","button.btn_editar_equipo",function(e)
{
    log_id_cliente = $(this).attr("id");
    $("#editar_cliente").show();
    $("#create_cliente").hide();
    //$("#fecha_lap").val($(this).attr("fecha_compra"));
    $("#linea").val($(this).attr("linea"));
    $("#plan").val($(this).attr("plan_linea"));
    $("#ceco_lap").val($(this).attr("ceco"));
    $("#ciudad").val($(this).attr("ciudad"));
    $("#empresa").val($(this).attr("empresa"));
 $("#ceco_lap").select2();
 $("#txt_estado").val($(this).attr("estado"));
 $("#pais").val($(this).attr("pais"));
 $("#operadora").val($(this).attr("operadora"));
 $("#addon").val($(this).attr("addon"));

 /*
    $("#txt_estado").removeAttr("disabled");
*/

});



//EDITAR

$(document).on("click","#btn_editar_cliente",function(){

    var  fecha_lap            = $("#fecha_lap").val();
    var linea             = $("#linea").val();
    var plan             = $("#plan").val();
    var ceco_lap             = $("#ceco_lap").val();
    var ciudad             = $("#ciudad").val();
    var empresa             = $("#empresa").val();
    var estado             = $("#txt_estado").val();
                var pais             = $("#pais").val();
                           var operadora             = $("#operadora").val();
                var addon             = $("#addon").val();
                                   
    var parametros = 
    {
        "txt_option"           : '6',
        "log_id_cliente":log_id_cliente,
        "fecha_lap":fecha_lap,
        "linea":linea,
        "plan":plan,
        "ceco_lap":ceco_lap,
        "ciudad":ciudad,
        "empresa":empresa,
        "estado":estado,
 "pais":pais,  
 
                    "operadora":operadora,    
                    "addon":addon,      
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_lineas.php",
        data : parametros,
        beforeSend: function()
        {
            AlertaEspera('esperando')          
        },   
        success: function(data) {
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
                
            mostrarAlertaExito('Línea editada correctamente!!');

               $("#fecha_lap").val('');
               $("#linea").val('');
             $("#plan").val('');
              $("#ceco_lap").val('0');
               $("#ciudad").val('');
               $("#empresa").val('');
               $("#txt_estado").val('');

 $("#pais").val('');
 $("#operadora").val('');
 $("#addon").val('');
               var parametros =
               {
                   "txt_option": '2',
                   "table": "#table_clientes"
               
               }
               table_clientes(parametros);

              
    $("#editar_cliente").hide();
    $("#create_cliente").show();

              $("#txt_estado").attr("disabled");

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
