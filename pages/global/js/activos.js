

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
		"columns":
			[
				{ "data": "id" },
                { "data": "serie" },
                { "data": "hostname" },
                { "data": "area" },
                { "data": "departamento" },
                { "data": "boton" },
			]
	});
}



function table_clientes2(parametros2) {

	$(parametros2.table).dataTable().fnDestroy();
	var dt = $(parametros2.table).DataTable({
		"processing": true,
		"paging": true,
		"lengthChange": true,
		"searching": true,
		"ordering": true,
		"info": true,
		"responsive": false,
		"autoWidth": false,
		"pageLength": 20,
		"ajax": {
			"url": "../../Controller/Controller_celulares.php",
			"data": parametros2,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
                { "data": "serie" },
				{ "data": "imei" },
                { "data": "marca" },
                { "data": "modelo" },
                { "data": "boton" },
			]
	});
}

function table_clientes3(parametros3) {

	$(parametros3.table).dataTable().fnDestroy();
	var dt = $(parametros3.table).DataTable({
		"processing": true,
		"paging": true,
		"lengthChange": true,
		"searching": true,
		"ordering": true,
		"info": true,
		"responsive": false,
		"autoWidth": false,
		"pageLength": 20,
		"ajax": {
			"url": "../../Controller/Controller_impresoras.php",
			"data": parametros3,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
                { "data": "serie" },
                { "data": "nombre_propietario" },
                { "data": "area" },
                { "data": "departamento" },
                { "data": "boton" },
			]
	});
}



function table_clientes4(parametros4) {

	$(parametros4.table).dataTable().fnDestroy();
	var dt = $(parametros4.table).DataTable({
		"processing": true,
		"paging": true,
		"lengthChange": true,
		"searching": true,
		"ordering": true,
		"info": true,
		"responsive": false,
		"autoWidth": false,
		"pageLength": 20,
		"ajax": {
			"url": "../../Controller/Controller_rfs.php",
			"data": parametros4,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
                { "data": "serie" },
                { "data": "numero_rf" },
                { "data": "area" },
                { "data": "departamento" },
                { "data": "boton" },
			]
	});
}


function table_clientes5(parametros5) {

	$(parametros5.table).dataTable().fnDestroy();
	var dt = $(parametros5.table).DataTable({
		"processing": true,
		"paging": true,
		"lengthChange": true,
		"searching": true,
		"ordering": true,
		"info": true,
		"responsive": false,
		"autoWidth": false,
		"pageLength": 10,
		"ajax": {
			"url": "../../Controller/Controller_lineas.php",
			"data": parametros5,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
                { "data": "linea" },
                { "data": "plan_linea" },
			]
	});
}


function table_clientes6(parametros6) {

	$(parametros6.table).dataTable().fnDestroy();
	var dt = $(parametros6.table).DataTable({
		"processing": true,
		"paging": true,
		"lengthChange": true,
		"searching": true,
		"ordering": true,
		"info": true,
		"responsive": false,
		"autoWidth": false,
		"pageLength": 10,
		"ajax": {
			"url": "../../Controller/Controller_licencias.php",
			"data": parametros6,
			"type": "POST"
		},
		"columns":
			[
				{ "data": "id" },
                { "data": "tipo" },
                { "data": "usuario" },
			]
	});
}
function llamardata(){
	var busquedatxt =  $("#busqueda").val();
	var parametros =
{
    "txt_option": '2',
    "table": "#table_clientes",
    "busqueda": busquedatxt
}
table_clientes(parametros);

var parametros2 =
{
    "txt_option": '2',
    "table": "#table_clientes_2",
    "busqueda": busquedatxt
}
table_clientes2(parametros2);

var parametros3 =
{
    "txt_option": '2',
    "table": "#table_clientes_3",
    "busqueda": busquedatxt
}
table_clientes3(parametros3);

var parametros4 =
{
    "txt_option": '2',
    "table": "#table_clientes_4",
    "busqueda": busquedatxt
}
table_clientes4(parametros4);

var parametros5 =
{
    "txt_option": '2',
    "table": "#table_clientes_5",
    "busqueda": busquedatxt
}
table_clientes5(parametros5);


var parametros6 =
{
    "txt_option": '2',
    "table": "#table_clientes_6",
    "busqueda": busquedatxt
}
table_clientes6(parametros6);

}