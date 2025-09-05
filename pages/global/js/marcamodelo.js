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
			"url": "../../Controller/Controller_marcas_modelos.php",
			"data": parametros,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
                { "data": "marca" },
                { "data": "tipofin" },
                { "data": "estadofin" },
                { "data": "boton" },
			]
	});
}



$(document).on("click", "#nuevoregistro", function () {
    $("#modal_crear_lap").modal('show');

    document.getElementById('btn_save_laptop').style.display =  'inherit';
    document.getElementById('btn_editar_laptop').style.display =  'none';

    document.getElementById("estado").setAttribute("disabled", "true");
    
    
 document.getElementById('addimagenultima').innerHTML ='';
 document.getElementById('addtitulo').innerHTML ='Crear Item';

    /*
 $('.select_txtcli').select2();  
 document.getElementById('txt_cliente').style.height = '400px';
  */

});



cargar_marcas();
function cargar_marcas() {
    var parametros = {
        "txt_option": "3"
    };
    $.ajax({
        url: "../../Controller/Controller_marcas_modelos.php",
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
        url: "../../Controller/Controller_marcas_modelos.php",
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
        url: "../../Controller/Controller_marcas_modelos.php",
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
        url: "../../Controller/Controller_marcas_modelos.php",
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
        url: "../../Controller/Controller_marcas_modelos.php",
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

                var  marca_nombre            = $("#marca_nombre").val();
                var tipo             = $("#tipo").val();
             
                var parametros = 
                {
                    "txt_option"           : '5',
                    "marca_nombre":marca_nombre,
                    "tipo":tipo,
                };
            
                $.ajax({
                    type: "POST",
                    url: "../../Controller/Controller_marcas_modelos.php",
                    data : parametros,
                    beforeSend: function()
                    {
                        //AlertaEspera('esperando')          
                    },   
                    success: function(data) {
                    var data = jQuery.parseJSON(data);
                    
                     if (data.result == 1) {
                        mostrarAlertaExito('Registrada correctamente!!');

                          $("#marca_nombre").val('');
                          $("#tipo").val('1');

						  var parametros =
						  {
							  "txt_option": '2',
							  "table": "#table_clientes"
						  
						  }
						  table_clientes(parametros);


                        }
                        else {
                            mostrarAlertaError('Error al registar.');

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
    $("#marca_nombre").val($(this).attr("marca"));
    $("#tipo").val($(this).attr("tipo"));
    /*
    $("#txt_estado").val($(this).attr("estado"));
    $("#txt_estado").removeAttr("disabled");
*/

});



//EDITAR

$(document).on("click","#btn_editar_cliente",function(){

    var  marca_nombre            = $("#marca_nombre").val();
    var tipo             = $("#tipo").val();
    var txt_estado             = $("#txt_estado").val();
   
    var parametros = 
    {
        "txt_option"           : '6',
        "log_id_cliente":log_id_cliente,
        "tipo":tipo,
        "marca_nombre":marca_nombre,
        "txt_estado":txt_estado,
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_marcas_modelos.php",
        data : parametros,
        beforeSend: function()
        {
            AlertaEspera('esperando')          
        },   
        success: function(data) {
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
                
            mostrarAlertaExito('Modificada correctamente!!');



    $("#marca_nombre").val('');
    $("#tipo").val('1');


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




log_id_cliente_servicio='';
$("#table_clientes tbody").on("click","button.btn_select_servicio_cliente",function(e)
	{
	    e.preventDefault();
	    var table = $('#table_clientes').DataTable(); 
	    var data=table.row($(this).parents("tr")).data();
	    var cell = table.cell( $(this).parents("td"));
	    $('#table_clientes  tr').removeClass("success");  
	    table.row($(this).parents("tr").addClass("success"));

        log_id_cliente_servicio = $(this).attr("id");
        $("#marca_ver").val($(this).attr("marca"));
        $("#txt_modelo").focus();

        var parametros =
        {
            "txt_option": '10',
            "txt_id": log_id_cliente_servicio,
            "table": "#table_servicios"
        }
        table_modelos(parametros);
});



/*=============================================
TABLE SERVICIOS
=============================================*/

function table_modelos(parametros) {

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
			"url": "../../Controller/Controller_marcas_modelos.php",
			"data": parametros,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },				
                { "data": "modelo" },
                { "data": "estadofin" },
                { "data": "boton" },
			]
	});
}





$(document).on("click","#btn_save_servico",function(){

    var  txt_modelo            = $("#txt_modelo").val();
 
    var parametros = 
    {
        "txt_option"           : '11',
        "txt_modelo":txt_modelo,
        "idmarca":log_id_cliente_servicio,
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_marcas_modelos.php",
        data : parametros,
        beforeSend: function()
        {
           // AlertaEspera('esperando')          
        },   
        success: function(data) {
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
                
            mostrarAlertaExito('Modelo registrado correctamente!!');


              $("#txt_modelo").val('');

        var parametros =
        {
            "txt_option": '10',
            "txt_id": log_id_cliente_servicio,
            "table": "#table_servicios"
        }
        table_modelos(parametros);
            }
            else {
                mostrarAlertaError('Error al guardar.');

            }    
            
        },
        async:false
    });
///COMO TODO ESTA OK, EJECUTAMOS SCRIPT             

});



//PARA LA ACCIÓN EDITAR
log_id_modelo='';

$("#table_servicios tbody").on("click","button.btn_editar_modelo",function(e)
{

    log_id_modelo = $(this).attr("id");
    $("#editar_servico").show();
    $("#create_servicio").hide();
    $("#txt_modelo").val($(this).attr("modelo"));
    /*
    $("#txt_estado").val($(this).attr("estado"));
    $("#txt_estado").removeAttr("disabled");
*/

});




//EDITAR

$(document).on("click","#btn_editar_servicio",function(){

    var  txt_modelo            = $("#txt_modelo").val();
   
    var parametros = 
    {
        "txt_option"           : '12',
        "log_id_modelo":log_id_modelo,
        "txt_modelo":txt_modelo,
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_marcas_modelos.php",
        data : parametros,
        beforeSend: function()
        {
            //AlertaEspera('esperando')          
        },   
        success: function(data) {
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
                
            mostrarAlertaExito('Modelo editado correctamente!!');


    $("#txt_modelo").val('');

    var parametros =
    {
        "txt_option": '10',
        "txt_id": log_id_cliente_servicio,
        "table": "#table_servicios"
    }
    table_modelos(parametros);
              
    $("#editar_servico").hide();
    $("#create_servicio").show();

            }
            else {
                mostrarAlertaError('Error al editar.');

            }    
            
        },
        async:false
    });
///COMO TODO ESTA OK, EJECUTAMOS SCRIPT             

});





$(document).on("click",".btn_eliminar_equipo",function(){
    
    var  id            = $(this).attr("id");
   
    var parametros = 
    {
        "txt_option"           : '13',
        "id":id,
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_marcas_modelos.php",
        data : parametros,
        beforeSend: function()
        {
            AlertaEspera('esperando')          
        },   
        success: function(data) {
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
                
            mostrarAlertaExito('Marca eliminada!');


              var parametros =
              {
                  "txt_option": '2',
                  "table": "#table_clientes"
              
              }
              table_clientes(parametros);

            }
            else {
                mostrarAlertaError('Error al eliminar.');

            }    
            
        },
        async:false
    });
///COMO TODO ESTA OK, EJECUTAMOS SCRIPT             

});



$(document).on("click",".btn_eliminar_modelo",function(){
    
    var  id            = $(this).attr("id");
   
    var parametros = 
    {
        "txt_option"           : '14',
        "id":id,
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_marcas_modelos.php",
        data : parametros,
        beforeSend: function()
        {
            AlertaEspera('esperando')          
        },   
        success: function(data) {
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
                
            mostrarAlertaExito('Modelo eliminado!');


              
        var parametros =
        {
            "txt_option": '10',
            "txt_id": log_id_cliente_servicio,
            "table": "#table_servicios"
        }
        table_modelos(parametros);

            }
            else {
                mostrarAlertaError('Error al eliminar.');

            }    
            
        },
        async:false
    });
///COMO TODO ESTA OK, EJECUTAMOS SCRIPT             

});

