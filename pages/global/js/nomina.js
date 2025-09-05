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
			"url": "../../Controller/Controller_nomina.php",
			"data": parametros,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
				{ "data": "N_Pers" },
                { "data": "Division_de_personal" },
                { "data": "Subdivision_de_personal" },
                { "data": "Posicion" },
                { "data": "Descripcion_Posicion" },
                { "data": "ceco_compra" },
                { "data": "Centro_coste" },
                { "data": "Nombre_trabajador" },
                { "data": "Cedula" },
                { "data": "estado" },
                { "data": "boton" },
			]
	});
}

$(document).on("click", "#nuevoregistro", function () {
    //$("#modal_crear_lap").modal('show');

    document.getElementById('btn_save_laptop').style.display =  'inherit';
    document.getElementById('btn_editar_laptop').style.display =  'none';

    //document.getElementById("estado").setAttribute("disabled", "true");
    
    
 //document.getElementById('addimagenultima').innerHTML ='';
 document.getElementById('nuevoRegistroModalLabel').innerHTML ='<i class="fa fa-plus"></i> Nueva Nómina';

    /*
 $('.select_txtcli').select2();  
 document.getElementById('txt_cliente').style.height = '400px';
  */

 $("#fecha_lap").val('');
 $("#cedula").val('');
 $("#ceco_lap").val('0');
 $("#nombre").val('');
 $("#division").val('');
 $("#subdivision").val('');
 $("#posicion").val('');

 $("#des_posicion").val('');
 $("#npers").val('');

  //$("#modal_crear_lap").modal('hide'); 
  limpiarCanvas();



});



//cargar_marcas();
function cargar_marcas() {
    var parametros = {
        "txt_option": "3"
    };
    $.ajax({
        url: "../../Controller/Controller_nomina.php",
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
        url: "../../Controller/Controller_nomina.php",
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
        url: "../../Controller/Controller_nomina.php",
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
        url: "../../Controller/Controller_nomina.php",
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
        url: "../../Controller/Controller_nomina.php",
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




//guardar



$(document).on("click","#submit",function(){

                var datoaenviar             = $("#datoaenviar").val();

                var parametros = 
                {
                    "txt_option"           : '5',
                    "datoaenviar":datoaenviar,
                };
            
                $.ajax({
                    type: "POST",
                    url: "../../Controller/Controller_nomina.php",
                    data : parametros,
                    beforeSend: function()
                    {
                        AlertaEspera('esperando')          
                    },   
                    success: function(data) {
                    var data = jQuery.parseJSON(data);
                    
                     if (data.result == 1) {
                            
                        mostrarAlertaExito('Agregado!!');


                          $("#datoaenviar").val('');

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



$(document).on("click","#btn_save_laptop",function(){

    var fecha             = $("#fecha_lap").val();
    var cedula             = $("#cedula").val();
    var nombre             = $("#nombre").val();
    var division             = $("#division").val();
    var subdivision             = $("#subdivision").val();
    var posicion             = $("#posicion").val();
    var des_posicion             = $("#des_posicion").val();
    var ceco            = $("#ceco_lap").val();
    var npers            = $("#npers").val();
    
    var parametros = 
    {
        "txt_option"           : '10',
        "fecha":fecha,
        "cedula":cedula,
        "ceco":ceco,
        "nombre":nombre,
        "division":division,
        "subdivision":subdivision,
        "posicion":posicion,
        "des_posicion" :des_posicion,        
        "npers":npers,
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_nomina.php",
        data : parametros,
        beforeSend: function()
        {
            AlertaEspera('esperando')          
        },   
        success: function(data) {
            console.log(data);
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
                
            mostrarAlertaExito('Nómina registrada correctamente!!');

              $("#fecha_lap").val('');
              $("#cedula").val('');
              $("#ceco_lap").val('0');
              $("#nombre").val('');
              $("#division").val('');
              $("#subdivision").val('');
              $("#posicion").val('');

              $("#des_posicion").val('');
              $("#npers").val('');

              $("#nuevoRegistroModal").modal('hide'); 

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
$("#table_clientes tbody").on("click","button.btn_editar_equipo",function(e)
{
   $("#nuevoRegistroModal").modal('show'); 
    //cargar_tipo_fotos(); //cargamos tipos fotos
    
    document.getElementById('btn_save_laptop').style.display =  'none';
    document.getElementById('btn_editar_laptop').style.display =  'inherit';
 //$("#txt_id_liq_foto").val($(this).attr("id_tareas_temp"));


 $("#id_equipo_lap").val($(this).attr("id"));
 $("#fecha_lap").val($(this).attr("fecha"));
 $("#ceco_lap").val($(this).attr("ceco_compra"));
 //alert($(this).attr("ceco_compra"));
 $("#ceco_lap").select2();
 
 //$("#fecha_lap").val('2024-5-01');
 $("#cedula").val($(this).attr("cedula"));
 $("#npers").val($(this).attr("N_Pers"));
 $("#division").val($(this).attr("Division_de_personal"));
 $("#subdivision").val($(this).attr("Subdivision_de_personal"));


 $("#posicion").val($(this).attr("Posicion"));
 $("#des_posicion").val($(this).attr("Descripcion_Posicion"));
 $("#nombre").val($(this).attr("Nombre_trabajador"));
 $("#estado").removeAttr("disabled");
 //document.getElementById("estado").setAttribute("disabled", "false");

 $("#estado").val($(this).attr("estado"));
//var dato1= $(this).attr("modelo");
// setTimeout(() => {
//     cargardato(dato1);
//   }, 2000);

/*
document.getElementById("fecha_lap").setAttribute("readonly", "true");
document.getElementById("txt_marcalap").setAttribute("readonly", "true");
document.getElementById("txt_modelolap").setAttribute("readonly", "true");
document.getElementById("serie_lap").setAttribute("readonly", "true");
//document.getElementById("macwifi_lap").setAttribute("readonly", "true");
*/
document.getElementById('nuevoRegistroModalLabel').innerHTML ='<i class="fa fa-edit"></i> Editar';


});

function cargardato(datax){
    $("#txt_modelolap").val(datax);
    /*
 $("#txt_responsable_lap").select2();
 $("#dptocuenta").select2();*/
 cargarselectbusqueda();

}



//EDITAR

$(document).on("click","#btn_editar_laptop",function(){

   
    var fecha             = $("#fecha_lap").val();
    var cedula             = $("#cedula").val();
    var nombre             = $("#nombre").val();
    var division             = $("#division").val();
    var subdivision             = $("#subdivision").val();
    var posicion             = $("#posicion").val();
    var des_posicion             = $("#des_posicion").val();
    var ceco            = $("#ceco_lap").val();
    var npers            = $("#npers").val();
    var estado            = $("#estado").val();
    var id_equipo            = $("#id_equipo_lap").val();
    

    var parametros = 
    {
        "txt_option"           : '6',
        "fecha":fecha,
        "cedula":cedula,
        "ceco":ceco,
        "nombre":nombre,
        "division":division,
        "subdivision":subdivision,
        "posicion":posicion,
        "des_posicion" :des_posicion,        
        "npers":npers,
        "idequipo":id_equipo,
        "estado":estado,
    };

    $.ajax({
        type: "POST",
        url: "../../Controller/Controller_nomina.php",
        data : parametros,
        beforeSend: function()
        {
            AlertaEspera('esperando')          
        },   
        success: function(data) {
        var data = jQuery.parseJSON(data);
        
         if (data.result == 1) {
            mostrarAlertaExito('Nómina editada correctamente!!');


               $("#fecha_lap").val('');
              $("#cedula").val('');
              $("#ceco_lap").val('0');
              $("#nombre").val('');
              $("#division").val('');
              $("#subdivision").val('');
              $("#posicion").val('');

              $("#des_posicion").val('');
              $("#npers").val('');


              var parametros =
              {
                  "txt_option": '2',
                  "table": "#table_clientes"
              
              }
              table_clientes(parametros);

              $("#nuevoRegistroModal").modal('hide'); 
              limpiarCanvas();


   $("#nuevoRegistroModal").modal('hide'); 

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

    $('#ceco_lap').select2({
        placeholder: 'Seleccione una opción...',
        allowClear: true,
        tags: false // With this, you can add data that are not in the select options
    });

    
});





function cargando(){
    document.getElementById('importando').style.display='inherit';
    document.getElementById('submit').style.display='none';
  }
  