function init() {
  $("#form_vehiculos").on("submit", (e) => {
    GuardarEditar(e);
  });
}

const ruta = "../../controllers/vehiculos.controllers.php?op=";
const rutaClientes = "../../controllers/clientes.controllers.php?op=";

$().ready(() => {
  CargaLista();
  CargarClientes();
});

var CargarClientes = () => {
  $.get(rutaClientes + "todos", (clientes) => {
    clientes = JSON.parse(clientes);
    var html = '<option value="">Seleccione un cliente</option>';
    $.each(clientes, (index, cliente) => {
      html += `<option value="${cliente.id}">${cliente.nombres} ${cliente.apellidos}</option>`;
    });
    $("#id_cliente").html(html);
  });
};

var CargaLista = () => {
  var html = "";
  $.get(ruta + "todos", (vehiculos) => {
    vehiculos = JSON.parse(vehiculos);
    $.each(vehiculos, (index, vehiculo) => {
      var tipoMotor = vehiculo.tipo_motor == 'dos_tiempos' ? 'Dos Tiempos' : 'Cuatro Tiempos';
      html += `<tr>
                <td>${index + 1}</td>
                <td>${vehiculo.cliente_nombre}</td>
                <td>${vehiculo.marca}</td>
                <td>${vehiculo.modelo}</td>
                <td>${vehiculo.anio}</td>
                <td>${tipoMotor}</td>
                <td>
                    <button class='btn btn-primary' data-bs-toggle="modal" data-bs-target="#ModalVehiculos" onclick='uno(${vehiculo.id})'>Editar</button>
                    <button class='btn btn-danger' onclick='eliminar(${vehiculo.id})'>Eliminar</button>
                </td>
            </tr>`;
    });
    $("#ListaVehiculos").html(html);
  });
};

var GuardarEditar = (e) => {
  e.preventDefault();
  var formData = new FormData($("#form_vehiculos")[0]);
  var accion = "";
  var idVehiculo = document.getElementById("idVehiculo").value;

  if (parseInt(idVehiculo) > 0) {
    accion = ruta + "actualizar";
    formData.append("idVehiculo", idVehiculo);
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
      console.log(respuesta);
      respuesta = JSON.parse(respuesta);
      if (respuesta == "ok") {
        Swal.fire({
          title: "Vehículos",
          text: "Se guardó con éxito",
          icon: "success",
        });
        CargaLista();
        LimpiarCajas();
      } else {
        Swal.fire({
          title: "Vehículos",
          text: "Error al guardar",
          icon: "error",
        });
      }
    },
  });
};

var uno = async (idVehiculo) => {
  $.post(ruta + "uno", { idVehiculo: idVehiculo }, (vehiculo) => {
    vehiculo = JSON.parse(vehiculo);
    document.getElementById("idVehiculo").value = vehiculo.id;
    document.getElementById("id_cliente").value = vehiculo.id_cliente;
    document.getElementById("marca").value = vehiculo.marca;
    document.getElementById("modelo").value = vehiculo.modelo;
    document.getElementById("anio").value = vehiculo.anio;
    document.getElementById("tipo_motor").value = vehiculo.tipo_motor;
  });
};

var eliminar = (idVehiculo) => {
  Swal.fire({
    title: "Vehículos",
    text: "¿Está seguro que desea eliminar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Eliminar",
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(ruta + "eliminar", { idVehiculo: idVehiculo }, (respuesta) => {
        console.log(respuesta);
        respuesta = JSON.parse(respuesta);
        if (respuesta == "ok") {
          Swal.fire({
            title: "Vehículos",
            text: "Se eliminó con éxito",
            icon: "success",
          });
          CargaLista();
        } else {
          Swal.fire({
            title: "Vehículos",
            text: "El vehículo tiene servicios asociados, no se puede eliminar",
            icon: "error",
          });
        }
      });
    }
  });
};

var LimpiarCajas = () => {
  document.getElementById("idVehiculo").value = "";
  document.getElementById("id_cliente").value = "";
  document.getElementById("marca").value = "";
  document.getElementById("modelo").value = "";
  document.getElementById("anio").value = "";
  document.getElementById("tipo_motor").value = "";
  $("#ModalVehiculos").modal("hide");
};

init();