<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Allow: GET, POST, OPTIONS, PUT, DELETE");

$method = $_SERVER["REQUEST_METHOD"];
if ($method == "OPTIONS") {
    die();
}

require_once('../models/clientes.models.php');

$clientes = new Clientes();

switch ($_GET['op']) {
    case 'todos':
        $datos = $clientes->todos();
        $todos = array();
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;

    case 'uno':
        $idCliente = $_POST['idCliente'];
        $datos = $clientes->uno($idCliente);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;

    case 'insertar':
        $nombres = $_POST['nombres'];
        $apellidos = $_POST['apellidos'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];

        $datos = $clientes->insertar($nombres, $apellidos, $telefono, $correo);
        echo json_encode($datos);
        break;

    case 'actualizar':
        $idCliente = $_POST['idCliente'];
        $nombres = $_POST['nombres'];
        $apellidos = $_POST['apellidos'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];

        $datos = $clientes->actualizar($idCliente, $nombres, $apellidos, $telefono, $correo);
        echo json_encode($datos);
        break;

    case 'eliminar':
        $idCliente = $_POST['idCliente'];
        $datos = $clientes->eliminar($idCliente);
        echo json_encode($datos);
        break;
}
?>