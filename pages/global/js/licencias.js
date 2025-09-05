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
			"url": "../../Controller/Controller_licencias.php",
			"data": parametros,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
                { "data": "responsable" },
                { "data": "cedula" },
                { "data": "usuario" },
                { "data": "tipo" },
                { "data": "estadofin" },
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


});


cargar_nomina();
function cargar_nomina() {
    var parametros = {
        "txt_option": "7"
    };
    $.ajax({
        url: "../../Controller/Controller_licencias.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#txt_responsable_lap").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}




$(document).on("click","#btn_save_cliente",function(){

                var cedula             = $("#txt_responsable_lap").val();
                var usuariores             = $("#usuariores").val();
                var almacen             = $("#almacen").val();
                var tipo             = $("#tipo").val();
                var  txt_estado            = $("#txt_estado").val();
                var pais             = $("#pais").val();
             
    var comprobar = $('#txt_responsable_lap').val().length * $('#usuariores').val().length * $('#almacen').val().length * $('#tipo').val().length;
    if (comprobar > 0) {

                var parametros = 
                {
                    "txt_option"           : '5',
                    "cedula":cedula,
                    "usuariores":usuariores,
                    "almacen":almacen,
                    "txt_estado":txt_estado,
                    "tipo":tipo,
                    "pais":pais,    
                };
            
                $.ajax({
                    type: "POST",
                    url: "../../Controller/Controller_licencias.php",
                    data : parametros,
                    beforeSend: function()
                    {
                      //  AlertaEspera('esperando')          
                    },   
                    success: function(data) {
                    var data = jQuery.parseJSON(data);
                    
                     if (data.result == 1) {
                            
                        mostrarAlertaExito('Licencia registrada correctamente!!');
                          

                           $("#txt_responsable_lap").val();
               $("#usuariores").val('');
                $("#almacen").val('');
                 $("#tipo").val('');
                 $("#txt_estado").val('1');
 $("#pais").val('');
                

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
    }
    else {
        mostrarAlertaError('Por favor, ingrese todos los datos.');
    } 
});


//PARA LA ACCIÓN EDITAR
log_id_cliente='';

$("#table_clientes tbody").on("click","button.btn_editar_equipo",function(e)
{

    log_id_cliente = $(this).attr("id");
    $("#editar_cliente").show();
    $("#create_cliente").hide();
    $("#txt_responsable_lap").val($(this).attr("cedula"));
    $("#tipo").val($(this).attr("tipo"));
    $("#almacen").val($(this).attr("almacen"));
    $("#txt_estado").val($(this).attr("estado"));
    $("#usuariores").val($(this).attr("usuario"));
    $("#tipo").val($(this).attr("tipo"));
 $("#pais").val($(this).attr("pais"));
    /*
    $("#txt_estado").val($(this).attr("estado"));
    $("#txt_estado").removeAttr("disabled");
*/
$('#txt_responsable_lap').select2();

});



//EDITAR

$(document).on("click","#btn_editar_cliente",function(){

    var cedula             = $("#txt_responsable_lap").val();
                var usuariores             = $("#usuariores").val();
                var almacen             = $("#almacen").val();
                var tipo             = $("#tipo").val();
                var  txt_estado            = $("#txt_estado").val();
                var pais             = $("#pais").val();
             
                var parametros = 
                {
                    "txt_option"           : '6',
        "log_id_cliente":log_id_cliente,
                    "cedula":cedula,
                    "usuariores":usuariores,
                    "almacen":almacen,
                    "txt_estado":txt_estado,
                    "tipo":tipo,
 "pais":pais,    
                };
            
    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_licencias.php",
        data : parametros,
        beforeSend: function()
        {
           // AlertaEspera('esperando')          
        },   
        success: function(data) {
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
                
            mostrarAlertaExito('Licencia editada correctamente!!');


               $("#txt_responsable_lap").val();
               $("#usuariores").val('');
                $("#almacen").val('');
                 $("#tipo").val('');
                 $("#txt_estado").val('1');
 $("#pais").val('');
                

              var parametros =
              {
                  "txt_option": '2',
                  "table": "#table_clientes"
              
              }
              table_clientes(parametros);

              
    $("#editar_cliente").hide();
    $("#create_cliente").show();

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

    
});
