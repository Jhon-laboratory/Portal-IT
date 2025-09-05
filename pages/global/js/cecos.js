var parametros =
{
    "txt_option": '16',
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
            infoEmpty: "No hay registros disponibles",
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
			"url": "../../Controller/Controller_catalogo.php",
			"data": parametros,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
                { "data": "ceco" },
                { "data": "descripcion" },
                { "data": "cd" },
                { "data": "empresa" },
                { "data": "boton" },
			]
	});
}



$(document).on("click", "#nuevoregistro", function () {
    $("#modal_crear_lap").modal('show');

    document.getElementById('btn_save_laptop').style.display =  'inherit';
    document.getElementById('btn_editar_laptop').style.display =  'none';

    
    
 document.getElementById('addimagenultima').innerHTML ='';
 document.getElementById('addtitulo').innerHTML ='Crear Item';

    /*
 $('.select_txtcli').select2();  
 document.getElementById('txt_cliente').style.height = '400px';
  */

});


//guardar



$(document).on("click","#btn_save_cliente",function(){

    var ceco             = $("#ceco").val();
    var  descripcion            = $("#descripcion").val();
    var  empresa            = $("#empresa").val();
    var  cd            = $("#cd").val();

    var parametros = 
    {
        "txt_option"           : '17',
        "descripcion":descripcion,
        "ceco":ceco,
        "empresa":empresa,
        "cd":cd,
    };
            
                $.ajax({
                    type: "POST",
                    url: "../../Controller/Controller_catalogo.php",
                    data : parametros,
                    beforeSend: function()
                    {
                        AlertaEspera('esperando')          
                    },   
                    success: function(data) {
                    var data = jQuery.parseJSON(data);
                    
                     if (data.result == 1) {
                            /*
                           NotifiExito("Agregado!");
                           AlertaExito('EXITO', 'EXITO');
*/
mostrarAlertaExito('Agregado!');

                           $("#descripcion").val('');
                           $("#cd").val('');
                           $("#empresa").val('');
                           $("#ceco").val('');
                       

                           var parametros =
                           {
                               "txt_option": '16',
                               "table": "#table_clientes"
                           }
                           table_clientes(parametros);

                        }
                        else {
                            mostrarAlertaError('Error al registrar.');
                            /*
                            NotifiError(data.error);
                            AlertaExito('EXITO', 'EXITO');*/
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
    $("#descripcion").val($(this).attr("descripcion"));
    $("#ceco").val($(this).attr("ceco"));
    $("#cd").val($(this).attr("cd"));
    $("#empresa").val($(this).attr("empresa"));
});


//EDITAR
$(document).on("click","#btn_editar_cliente",function(){
    var ceco             = $("#ceco").val();
    var  descripcion            = $("#descripcion").val();

    var  empresa            = $("#empresa").val();
    var  cd            = $("#cd").val();

    var parametros = 
    {
        "txt_option"           : '18',
        "log_id_cliente":log_id_cliente,
        "descripcion":descripcion,
        "empresa":empresa,
        "cd":cd,
        "ceco":ceco,
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_catalogo.php",
        data : parametros,
        beforeSend: function()
        {
            AlertaEspera('esperando')          
        },   
        success: function(data) {
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
                
mostrarAlertaExito('Modificado.');
/*
               NotifiExito("Modificado!");
               AlertaExito('EXITO', 'EXITO');
*/

    $("#descripcion").val('');
    $("#ceco").val('');
    $("#cd").val('');
    $("#empresa").val('');

              var parametros =
              {
                  "txt_option": '16',
                  "table": "#table_clientes"
              
              }
              table_clientes(parametros);

              
    $("#editar_cliente").hide();
    $("#create_cliente").show();

            }
            else {
                mostrarAlertaError('Error al editar.');
                /*
                NotifiError(data.error);
                AlertaExito('EXITO', 'EXITO');*/
            }    
            
        },
        async:false
    });
///COMO TODO ESTA OK, EJECUTAMOS SCRIPT             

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




cargar_areas();
function cargar_areas() {
    var parametros = {
        "txt_option": "3"
    };
    $.ajax({
        url: "../../Controller/Controller_actos_condicionesi.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#area").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}






$(document).on("click",".btn_eliminar_ceco",function(){
    var  id    = $(this).attr("id");   

    var parametros = 
    {
        "txt_option"   : '24',
        "txt_id"       : id,
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_catalogo.php",
        data : parametros,
        beforeSend: function()
        {
            AlertaEspera('esperando');  
        }, 
        success: function(data) {

        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
            mostrarAlertaExito('CECO eliminado!');
            /*
                AlertaExito('EXITO', 'EXITO');
                NotifiExito("CECO eliminado!");*/
                var parametros =
                {
                    "txt_option": '16',
                    "table": "#table_clientes"
                
                }
                table_clientes(parametros);

                return false;
                
            }
            else {
                mostrarAlertaError('Error al editar.');
                /*
                NotifiError(data.error);
                AlertaExito('EXITO', 'EXITO');*/
            }    
            
        },
        async:false
    });

});


