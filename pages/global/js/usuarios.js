var parametros =
{
    "txt_option": '2',
    "table": "#table_usuario"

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
			"url": "../../Controller/Controller_usuarios.php",
			"data": parametros,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
				{ "data": "cedula" },
				{ "data": "gb_nombre" },
                { "data": "gb_usuario" },
                { "data": "gb_email" },
				{ "data": "perfil" },
				{ "data": "firma" },
                { "data": "button" },
			]
	});
}



/*=============================================
REGISTER USER
=============================================*/
$(document).on("click", "#btn_save_usuario", function () {
  
    var comprobar = $('#txt_nombre').val().length * $('#txt_usuario').val().length * $('#txt_clave').val().length * $('#cedula').val().length;
    if (comprobar > 0) {

        if (sifirma!=0){
            var canvasdata = $canvas.toDataURL();
        } else {
            var canvasdata = 'Sin Firma';
        }

        var value = {
            txt_nombre            : $("#txt_nombre").val(),
            cedula           : $("#cedula").val(),
            txt_usuario           : $("#txt_usuario").val(),
            txt_email             : $("#txt_email").val(),
            txt_clave             : $("#txt_clave").val(),
            txt_categoria         : $("#txt_categoria").val(),
            "canvasdata":canvasdata,
            txt_option            : '5'
        };
        $.ajax(
            {
                url: "../../Controller/Controller_usuarios.php",
                type: "POST",
                data: value,
                beforeSend: function () {
                 //   AlertaEspera('esperando');
                },
                success: function (data, textStatus, jqXHR) {
                    var data = jQuery.parseJSON(data);
                    if (data.result == 1) {

                        $("#txt_nombre").val('');
                        $("#txt_usuario").val('');
                        $("#txt_email").val('');
                        $("#txt_clave").val('');
                        $("#txt_categoria").val('');
                        $("#cedula").val('');
                        var parametros =
                        {
                            "txt_option": '2',
                            "table": "#table_usuario"
                        
                        }
                        table_clientes(parametros);
                        mostrarAlertaExito('Usuario Registrado correctamente!!');

                        $("#editar_usuario").hide();
                        $("#create_usuario").show();
                    }
                    else {
                        mostrarAlertaError('Error al registrar.');

                    }
                }
            });

    }
    else {
         mostrarAlertaError('Por favor, valide sus datos.');

    } 
});




id_usuario='';
$("#table_usuario tbody").on("click","button.btn_load_edit_user",function(e)
	{
	    e.preventDefault();
	    var table = $('#table_usuario').DataTable(); 
	    var data=table.row($(this).parents("tr")).data();
	    var cell = table.cell( $(this).parents("td"));
	    $('#table_usuario  tr').removeClass("success");  
	    table.row($(this).parents("tr").addClass("success"));

        var dp_perfil = $(this).attr("dp_perfil");
        id_usuario=$(this).attr("dp_id");
        $("#cedula").val($(this).attr("cedula"));
        $("#txt_nombre").val($(this).attr("dp_nombre"));
        $("#txt_usuario").val($(this).attr("dp_usuario"));
        $("#txt_email").val($(this).attr("dp_email"));
        $("#txt_clave").val($(this).attr("dp_clave"));
        $("#txt_categoria").val(dp_perfil);

        $("#editar_usuario").show();
        $("#create_usuario").hide();
});



$(document).on("click", "#btn_editar_usuario", function () {
  
    var comprobar = $('#txt_nombre').val().length * $('#txt_usuario').val().length * $('#txt_clave').val().length * $('#cedula').val().length;
    if (comprobar > 0) {

        if (sifirma!=0){
            var canvasdata = $canvas.toDataURL();
        } else {
            var canvasdata = 'Sin Firma';
        }

        var value = {
            txt_nombre            : $("#txt_nombre").val(),
            cedula           : $("#cedula").val(),
            txt_usuario           : $("#txt_usuario").val(),
            txt_email             : $("#txt_email").val(),
            txt_clave             : $("#txt_clave").val(),
            txt_categoria         : $("#txt_categoria").val(),
            "canvasdata":canvasdata,
            txt_id_user           : id_usuario,
            txt_option            : '6'
        };
        $.ajax(
            {
                url: "../../Controller/Controller_usuarios.php",
                type: "POST",
                data: value,
                beforeSend: function () {
                    AlertaEspera('esperando');
                },
                success: function (data, textStatus, jqXHR) {
                    var data = jQuery.parseJSON(data);
                    if (data.result == 1) {

                        $("#txt_nombre").val('');
                        $("#txt_usuario").val('');
                        $("#txt_email").val('');
                        $("#txt_clave").val('');
                        $("#txt_categoria").val('');
                        $("#cedula").val('');
                        limpiarCanvas();
                    
                       var parametros =
{
    "txt_option": '2',
    "table": "#table_usuario"

}
table_clientes(parametros);
                     
mostrarAlertaExito('Usuario editado correctamente!!');

                        $("#editar_usuario").hide();
                        $("#create_usuario").show();
                    }
                    else {
                        mostrarAlertaError('Error al editar.');

                    }
                }
            });

    }
    else {
		 NotifiError('Por favor, valide sus datos.');
    } 
});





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



//cargar_marcas();
function cargar_marcas() {
    var parametros = {
        "txt_option": "3"
    };
    $.ajax({
        url: "../../Controller/Controller_usuarios.php",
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
        url: "../../Controller/Controller_usuarios.php",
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
        url: "../../Controller/Controller_usuarios.php",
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
        url: "../../Controller/Controller_usuarios.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#empresaprop").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}


//cargar_cecos();
function cargar_cecos() {
    var parametros = {
        "txt_option": "8"
    };
    $.ajax({
        url: "../../Controller/Controller_usuarios.php",
        type: "POST",
        data: parametros,
        success: function (option) {
            $("#ceco_lap").html(option);
          //  $('#txt_tipofoto').select2();  
        }
    });
}



//cargar_cuentas();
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




$(document).ready(function() {

    $('#ceco_lap').select2({
        placeholder: 'Seleccione una opción...',
        allowClear: true,
        tags: false // With this, you can add data that are not in the select options
    });
    
});
