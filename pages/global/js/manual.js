$("#archivo").on("change", function () {
  const file = this.files[0];
  if (file && file.type === "application/pdf") {
    $("#btnPrevisualizar").show().data("file", file);
  } else {
    $("#btnPrevisualizar").hide();
  }
});

$("#btnPrevisualizar").on("click", function () {
  const file = $("#archivo")[0].files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function (e) {
    $("#previsualizacionBody").html(
      `<embed src="${e.target.result}" type="application/pdf" width="100%" height="100%"/>`
    );
    $("#modalPrevisualizar").modal("show");
  };
  reader.readAsDataURL(file);
});

// Recargar al cerrar el modal de éxito
$("#btnCerrarExito").on("click", function () {
  location.reload();
});

$(document).ready(function () {
  var tabla = $("#tabla_manual").DataTable({
    ajax: {
      url: "../../Controller/Controller_manual.php?accion=listar",
      type: "GET",
      dataSrc: "data",
    },
    columns: [
      { data: "num" },
      { data: "titulo" },
      { data: "fecha_creacion", title: "Fecha de creación" },
      {
        data: null,
        title: "País",
        orderable: false,
        render: function (data, type, row) {
          if (type === "filter" || type === "sort") {
            // Devuelve el nombre del país para el filtro
            return row.pais_nombre ? row.pais_nombre : "";
          }
          if (row.pais_icono) {
            return `<img src="${row.pais_icono}" alt="${row.pais_nombre}" title="${row.pais_nombre}" style="height:20px;">`;
          } else {
            return '<span class="text-muted">-</span>';
          }
        },
      },
      {
        data: "estado",
        title: "Estado",
        orderable: false,
        render: function (data, type, row) {
          // Solo el encargado puede ver el switch
          if (typeof USER_TYPE !== "undefined" && USER_TYPE === "encargado") {
            return `
          <label class="switch">
            <input type="checkbox" class="switch-estado-manual" data-id="${
              row.id
            }" ${data == 1 ? "checked" : ""}>
            <span class="slider round"></span>
          </label>
        `;
          } else {
            return data == 1
              ? '<span class="badge badge-success">Activo</span>'
              : '<span class="badge badge-secondary">Inactivo</span>';
          }
        },
      },
      {
        data: null,
        orderable: false,
        render: function (data, type, row) {
          let ruta = "../../uploads/manuales/" + row.nombre_archivo;
          let botones = `
        <button class="btn btn-info btn-sm btn-ver-pdf" data-archivo="${row.nombre_archivo}" title="Ver PDF">
          <i class="fa fa-eye"></i>
        </button>
        <a class="btn btn-success btn-sm" href="${ruta}" download title="Descargar PDF">
          <i class="fa fa-download"></i>
        </a>
      `;
          if (typeof USER_TYPE !== "undefined" && USER_TYPE === "encargado") {
            botones += `
          <button class="btn btn-warning btn-sm btn-editar-manual" 
            data-id="${row.id}" 
            data-titulo="${encodeURIComponent(row.titulo)}"
            data-archivo="${row.nombre_archivo}"
            title="Editar o Eliminar">
            <i class="fa fa-edit"></i>
          </button>
        `;
          }
          return botones;
        },
      },
    ],
    language: {
      url: "js/Spanish.json",
    },
  });

  $("#tabla_manual").on("click", ".btn-ver-pdf", function () {
    var archivo = $(this).data("archivo");
    var ruta = "../../uploads/manuales/" + archivo;
    $("#pdfBody").html(
      `<embed src="${ruta}" type="application/pdf" width="100%" height="100%"/>`
    );
    $("#modalVerPDF").modal("show");
  });
});

// Abrir modal de editar manual
$("#tabla_manual").on("click", ".btn-editar-manual", function () {
  var id = $(this).data("id");
  var titulo = decodeURIComponent($(this).data("titulo"));
  $("#editarManualId").val(id);
  $("#editarTituloManual").val(titulo);
  $("#modalEditarManual").modal("show");
});

// Guardar cambios de nombre
$("#formEditarManual").submit(function (e) {
  e.preventDefault();
  var id = $("#editarManualId").val();
  var titulo = $("#editarTituloManual").val();
  var archivo = $("#editarArchivoManual")[0].files[0];

  var formData = new FormData();
  formData.append("accion", "editar_manual");
  formData.append("id", id);
  formData.append("titulo", titulo);
  if (archivo) {
    if (archivo.size > 2 * 1024 * 1024) {
      alert("El archivo supera el tamaño máximo permitido de 2 MB.");
      return;
    }
    formData.append("archivo", archivo);
  }

  $.ajax({
    url: "../../Controller/Controller_manual.php",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function (resp) {
      $("#modalEditarManual").modal("hide");
      $("#tabla_manual").DataTable().ajax.reload(null, false);
    },
    error: function () {
      alert("Error al guardar los cambios.");
    },
  });
});

// Eliminar manual
$("#btnEliminarManual").on("click", function () {
  var id = $("#editarManualId").val();
  if (!id) {
    alert("Error interno: ID no definido.");
    return;
  }
  if (
    !confirm(
      "¿Está seguro de eliminar este manual? Se eliminará también el archivo."
    )
  )
    return;
  $.post(
    "../../Controller/Controller_manual.php",
    { accion: "eliminar_manual", id: id },
    function (resp) {
      $("#modalEditarManual").modal("hide");
      $("#tabla_manual").DataTable().ajax.reload(null, false);
    },
    "json"
  );
});

$(document).ready(function () {
  // Cargar categorías al iniciar
  $.getJSON("../../Controller/Controller_categoria.php", function (data) {
    let $cat = $("#categoria");
    $cat.empty().append('<option value="">Seleccione...</option>');
    data.forEach(function (item) {
      $cat.append(`<option value="${item.id}">${item.nombre}</option>`);
    });
  });

  $("#subcategoria").prop("disabled", true);

  // Al cambiar categoría, cargar subcategorías
  $("#categoria").on("change", function () {
    let id_categoria = $(this).val();
    let $subcat = $("#subcategoria");
    $subcat.empty();
    if (!id_categoria) {
      $subcat.append('<option value="">Seleccione...</option>');
      $subcat.prop("disabled", true);
      return;
    }
    $subcat.prop("disabled", false);
    $.getJSON(
      "../../Controller/Controller_categoria.php",
      { id_categoria: id_categoria },
      function (data) {
        if (data.length === 0) {
          $subcat.append('<option value="">Sin subcategorías</option>');
        } else {
          $subcat.append('<option value="">Seleccione...</option>');
          data.forEach(function (item) {
            $subcat.append(
              `<option value="${item.id}">${item.nombre}</option>`
            );
          });
        }
      }
    );
  });

  // Validar tamaño de archivo
  $("#archivo").on("change", function () {
    const file = this.files[0];
    if (file && file.size > 2 * 1024 * 1024) {
      alert("El archivo supera el tamaño máximo permitido de 2 MB.");
      $(this).val("");
    }
  });

  // Envío del formulario
  $("#formManual").on("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    formData.append("accion", "crear_manual");
    formData.append("estado", 1); // Estado fijo en 1
    formData.append("pais", $("#pais").val());

    $.ajax({
      url: "../../Controller/Controller_manual.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resp) {
        let data = {};
        try {
          data = JSON.parse(resp);
        } catch {}
        if (data.success) {
          $("#mensajeExito").text("Manual guardado correctamente");
          $("#modalExito").modal("show");
          $("#formManual")[0].reset();
        } else {
          $("#mensajeError").text(data.msg || "Error al guardar el manual.");
          $("#modalError").modal("show");
        }
      },
      error: function () {
        $("#mensajeError").text("Error al guardar el manual.");
        $("#modalError").modal("show");
      },
    });
  });
});

// Cambiar estado del manual (solo encargado)
$("#tabla_manual").on("change", ".switch-estado-manual", function () {
  var id = $(this).data("id");
  var estado = $(this).is(":checked") ? 1 : 0;
  $.post(
    "../../Controller/Controller_manual.php",
    { accion: "cambiar_estado", id: id, estado: estado },
    function (resp) {
      // Opcional: feedback visual
      $("#tabla_manual").DataTable().ajax.reload(null, false);
    },
    "json"
  );
});

// Vista previa PDF en edición
$("#editarArchivoManual").on("change", function () {
  const file = this.files[0];
  if (file && file.type === "application/pdf") {
    $("#btnPrevisualizarEditar").show().data("file", file);
  } else {
    $("#btnPrevisualizarEditar").hide();
    $("#previsualizacionEditarBody").hide().empty();
  }
});

$("#btnPrevisualizarEditar").on("click", function () {
  const file = $("#editarArchivoManual")[0].files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function (e) {
    $("#previsualizacionEditarBody")
      .html(
        `<embed src="${e.target.result}" type="application/pdf" width="100%" height="100%"/>`
      )
      .show();
  };
  reader.readAsDataURL(file);
});

// Llenar banderas de países dinámicamente
$(document).ready(function () {
  $.getJSON("../../Controller/Controller_pais.php", function (data) {
    var $select = $("#paises-select");
    $select.find(".pais-btn").remove(); // Limpia si ya hay
    data.forEach(function (pais, idx) {
      var btn = $(
        `<button type="button" class="btn btn-light mx-1 pais-btn" data-pais="${pais.id}" title="${pais.nombre}">
                    <img src="${pais.icono}" alt="${pais.nombre}">
                </button>`
      );
      $select.append(btn);
      // Selecciona el primero por defecto
      if (idx === 0) {
        btn.addClass("border-primary");
        $("#pais").val(pais.id);
      }
    });
    if (data.length === 0) {
      $select.append(
        '<span class="text-muted">No hay países disponibles</span>'
      );
    }
  });
});

// Selección visual de país con bandera
$(document).on("click", ".pais-btn", function () {
  $(".pais-btn").removeClass("border-primary");
  $(this).addClass("border-primary");
  $("#pais").val($(this).data("pais"));
});

// Llenar el select de países con banderas
$.getJSON("../../Controller/Controller_pais.php", function (data) {
  var $select = $("#filtroPaisSelect");
  $select.find("option:not(:first)").remove();
  data.forEach(function (pais) {
    $select.append(
      `<option value="${pais.nombre}" data-icono="${pais.icono}">${pais.nombre}</option>`
    );
  });
});

// Mostrar bandera seleccionada junto al select
$("#filtroPaisSelect").on("change", function () {
  var nombre = $(this).find("option:selected").text().trim();
  if ($(this).val() === "") {
    $("#table_clientes").DataTable().column(13).search("").draw();
    $("#filtroPaisFlag").html("");
    return;
  }
  var icono = $(this).find("option:selected").data("icono");
  if (icono) {
    $("#filtroPaisFlag").html(`<img src="${icono}" style="height:20px;">`);
  } else {
    $("#filtroPaisFlag").html("");
  }

   
});
