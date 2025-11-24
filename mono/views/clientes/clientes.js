function init() {
  $("#form_clientes").on("submit", (e) => {
    GuardarEditar(e);
  });
}

const ruta = "../../controllers/clientes.controllers.php?op=";

$().ready(() => {
  CargaLista();
});

var CargaLista = () => {
  var html = "";
  $.get(ruta + "todos", (clientes) => {
    clientes = JSON.parse(clientes);
    $.each(clientes, (index, cliente) => {
      html += `<tr>
                <td>${index + 1}</td>
                <td>${cliente.nombres}</td>
                <td>${cliente.apellidos}</td>
                <td>${cliente.telefono || 'N/A'}</td>
                <td>${cliente.correo_electronico || 'N/A'}</td>
                <td>
                    <button class='btn btn-primary' data-bs-toggle="modal" data-bs-target="#ModalClientes" onclick='uno(${cliente.id})'>Editar</button>
                    <button class='btn btn-danger' onclick='eliminar(${cliente.id})'>Eliminar</button>
                </td>
            </tr>`;
    });
    $("#ListaClientes").html(html);
  });
};

var GuardarEditar = (e) => {
  e.preventDefault();
  var formData = new FormData($("#form_clientes")[0]);
  var accion = "";
  var idCliente = document.getElementById("idCliente").value;

  if (parseInt(idCliente) > 0) {
    accion = ruta + "actualizar";
    formData.append("idCliente", idCliente);
  } else {
    accion = ruta + "insertar";
  }

  $.ajax({
    url: accion,
    type: "post",
    data: formData,
    processData: false,
    contentType: false,
    cache: false,
    success: (respuesta) => {
      respuesta = JSON.parse(respuesta);
      if (respuesta == "ok") {
        Swal.fire({
          title: "Clientes",
          text: "Se guardó con éxito",
          icon: "success",
        });
        CargaLista();
        LimpiarCajas();
      } else {
        Swal.fire({
          title: "Clientes",
          text: "Error al guardar",
          icon: "error",
        });
      }
    },
  });
};

var uno = async (idCliente) => {
  $.post(ruta + "uno", { idCliente: idCliente }, (cliente) => {
    cliente = JSON.parse(cliente);
    document.getElementById("idCliente").value = cliente.id;
    document.getElementById("nombres").value = cliente.nombres;
    document.getElementById("apellidos").value = cliente.apellidos;
    document.getElementById("telefono").value = cliente.telefono || '';
    document.getElementById("correo").value = cliente.correo_electronico || '';
  });
};

var eliminar = (idCliente) => {
  Swal.fire({
    title: "Clientes",
    text: "¿Está seguro que desea eliminar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Eliminar",
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(ruta + "eliminar", { idCliente: idCliente }, (respuesta) => {
        respuesta = JSON.parse(respuesta);
        if (respuesta == "ok") {
          Swal.fire({
            title: "Clientes",
            text: "Se eliminó con éxito",
            icon: "success",
          });
          CargaLista();
        } else {
          Swal.fire({
            title: "Clientes",
            text: "El cliente tiene vehículos asociados, no se puede eliminar",
            icon: "error",
          });
        }
      });
    }
  });
};

var LimpiarCajas = () => {
  document.getElementById("idCliente").value = "";
  document.getElementById("nombres").value = "";
  document.getElementById("apellidos").value = "";
  document.getElementById("telefono").value = "";
  document.getElementById("correo").value = "";
  $("#ModalClientes").modal("hide");
};

init();