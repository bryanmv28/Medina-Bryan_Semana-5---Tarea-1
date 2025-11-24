<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Allow: GET, POST, OPTIONS, PUT, DELETE");
header("Content-Type: application/json; charset=UTF-8");

$method = $_SERVER["REQUEST_METHOD"];
if ($method == "OPTIONS") {
    die();
}

require_once('../models/vehiculos.models.php');

$vehiculos = new Vehiculos();

switch ($_GET['op']) {
    case 'todos':
        $datos = $vehiculos->todos();
        $todos = array();
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;

    case 'uno':
        if (!isset($_POST['idVehiculo'])) {
            echo json_encode(["error" => "ID no proporcionado"]);
            exit();
        }
        $idVehiculo = $_POST['idVehiculo'];
        $datos = $vehiculos->uno($idVehiculo);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;

    case 'insertar':
        $id_cliente = $_POST['id_cliente'];
        $marca = $_POST['marca'];
        $modelo = $_POST['modelo'];
        $anio = $_POST['anio'];
        $tipo_motor = $_POST['tipo_motor'];

        $datos = $vehiculos->insertar($id_cliente, $marca, $modelo, $anio, $tipo_motor);
        echo $datos;
        break;

    case 'actualizar':
        $idVehiculo = $_POST['idVehiculo'];
        $id_cliente = $_POST['id_cliente'];
        $marca = $_POST['marca'];
        $modelo = $_POST['modelo'];
        $anio = $_POST['anio'];
        $tipo_motor = $_POST['tipo_motor'];

        $datos = $vehiculos->actualizar($idVehiculo, $id_cliente, $marca, $modelo, $anio, $tipo_motor);
        echo $datos;
        break;

    case 'eliminar':
        if (!isset($_POST['idVehiculo'])) {
            echo json_encode(["error" => "ID no proporcionado"]);
            exit();
        }
        $idVehiculo = $_POST['idVehiculo'];
        $datos = $vehiculos->eliminar($idVehiculo);
        echo $datos;
        break;

    default:
        echo json_encode(["error" => "Operación no válida"]);
        break;
}
?>