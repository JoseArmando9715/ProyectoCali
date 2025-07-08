let grupos = []
let grupoEditandoId = null
let grupoAEliminar = null

function mostrarMensaje(texto, tipo = "exito") {
  const $mensaje = $("#mensaje")
  $mensaje.text(texto).removeClass().addClass("alert").addClass(tipo === "error" ? "bg-red" : "bg-green")
  $mensaje.show()
  setTimeout(() => $mensaje.fadeOut(), 3000)
}

function actualizarTabla() {
  const $tbody = $("#tabla-grupos-body")
  $tbody.empty()

  if (grupos.length === 0) {
    $("#tabla-grupos-container").hide()
    $("#alerta-vacia").show()
    return
  }

  $("#tabla-grupos-container").show()
  $("#alerta-vacia").hide()

  grupos.forEach((grupo) => {
    const fila = $(`
      <tr data-id="${grupo.id}">
        <td>${grupo.id}</td>
        <td class="nombre-cell">
          ${grupoEditandoId === grupo.id
            ? `<input type="text" class="input editar-nombre" value="${grupo.nombre}" />`
            : grupo.nombre}
        </td>
        <td>
          ${
            grupoEditandoId === grupo.id
              ? `<button class="btn btn-icon guardar"><i class="fa fa-save text-green"></i></button>
                 <button class="btn btn-icon cancelar"><i class="fa fa-times text-red"></i></button>`
              : `<button class="btn btn-icon editar"><i class="fa fa-pencil text-blue"></i></button>
                 <button class="btn btn-icon eliminar"><i class="fa fa-trash text-red"></i></button>`
          }
        </td>
      </tr>
    `)
    $tbody.append(fila)
  })
}

function validarIdGrupo(id) {
  if (!id.trim() || !/^[a-zA-Z0-9]+$/.test(id)) {
    mostrarMensaje("El ID debe contener solo letras y números", "error")
    return false
  }
  if (grupos.some((g) => g.id === id)) {
    mostrarMensaje("El ID del grupo ya existe", "error")
    return false
  }
  return true
}

$("#btn-agregar").click(() => {
  const id = $("#grupo-id").val().trim()
  const nombre = $("#grupo-nombre").val().trim()

  if (!id || !nombre) {
    mostrarMensaje("Todos los campos son obligatorios", "error")
    return
  }

  if (!validarIdGrupo(id)) return

  grupos.push({ id, nombre })
  $("#grupo-id").val("")
  $("#grupo-nombre").val("")
  mostrarMensaje("Grupo agregado correctamente")
  actualizarTabla()
})

$("#tabla-grupos-body").on("click", ".editar", function () {
  grupoEditandoId = $(this).closest("tr").data("id")
  actualizarTabla()
})

$("#tabla-grupos-body").on("click", ".guardar", function () {
  const id = $(this).closest("tr").data("id")
  const nuevoNombre = $(this).closest("tr").find(".editar-nombre").val().trim()
  if (!nuevoNombre) {
    mostrarMensaje("El nombre del grupo es obligatorio", "error")
    return
  }
  const grupo = grupos.find((g) => g.id === id)
  grupo.nombre = nuevoNombre
  grupoEditandoId = null
  mostrarMensaje("Grupo actualizado correctamente")
  actualizarTabla()
})

$("#tabla-grupos-body").on("click", ".cancelar", function () {
  grupoEditandoId = null
  actualizarTabla()
})

$("#tabla-grupos-body").on("click", ".eliminar", function () {
  grupoAEliminar = $(this).closest("tr").data("id")
  $("#modal-eliminar").fadeIn()
})

$("#cancelar-eliminar").click(() => {
  grupoAEliminar = null
  $("#modal-eliminar").fadeOut()
})

$("#confirmar-eliminar").click(() => {
  grupos = grupos.filter((g) => g.id !== grupoAEliminar)
  grupoAEliminar = null
  mostrarMensaje("Grupo eliminado correctamente")
  actualizarTabla()
  $("#modal-eliminar").fadeOut()
})
