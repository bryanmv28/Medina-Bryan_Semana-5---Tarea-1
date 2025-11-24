<?php
require_once('../config/conexion.php');

class Vehiculos
{
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        
        $sql = "SELECT v.id, v.id_cliente, v.marca, v.modelo, v.anio, v.tipo_motor, v.fecha_creacion,
                CONCAT(c.nombres, ' ', c.apellidos) as cliente_nombre
                FROM vehiculos v
                INNER JOIN clientes c ON v.id_cliente = c.id
                ORDER BY v.id DESC";
        
        $datos = mysqli_query($con, $sql);
        return $datos;
    }

    public function uno($idVehiculo)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        
        $idVehiculo = mysqli_real_escape_string($con, $idVehiculo);
        
        $sql = "SELECT id, id_cliente, marca, modelo, anio, tipo_motor 
                FROM vehiculos 
                WHERE id = $idVehiculo";
        
        $datos = mysqli_query($con, $sql);
        return $datos;
    }

    public function insertar($id_cliente, $marca, $modelo, $anio, $tipo_motor)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        
        $id_cliente = mysqli_real_escape_string($con, $id_cliente);
        $marca = mysqli_real_escape_string($con, $marca);
        $modelo = mysqli_real_escape_string($con, $modelo);
        $anio = mysqli_real_escape_string($con, $anio);
        $tipo_motor = mysqli_real_escape_string($con, $tipo_motor);
        
        $sql = "INSERT INTO vehiculos (id_cliente, marca, modelo, anio, tipo_motor) 
                VALUES ($id_cliente, '$marca', '$modelo', $anio, '$tipo_motor')";
        
        if (mysqli_query($con, $sql)) {
            return '"ok"';
        } else {
            return '"error"';
        }
    }

    public function actualizar($idVehiculo, $id_cliente, $marca, $modelo, $anio, $tipo_motor)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        
        $idVehiculo = mysqli_real_escape_string($con, $idVehiculo);
        $id_cliente = mysqli_real_escape_string($con, $id_cliente);
        $marca = mysqli_real_escape_string($con, $marca);
        $modelo = mysqli_real_escape_string($con, $modelo);
        $anio = mysqli_real_escape_string($con, $anio);
        $tipo_motor = mysqli_real_escape_string($con, $tipo_motor);
        
        $sql = "UPDATE vehiculos 
                SET id_cliente = $id_cliente, 
                    marca = '$marca', 
                    modelo = '$modelo', 
                    anio = $anio, 
                    tipo_motor = '$tipo_motor' 
                WHERE id = $idVehiculo";
        
        if (mysqli_query($con, $sql)) {
            return '"ok"';
        } else {
            return '"error"';
        }
    }

    public function eliminar($idVehiculo)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        
        $idVehiculo = mysqli_real_escape_string($con, $idVehiculo);
        
        $sql = "DELETE FROM vehiculos WHERE id = $idVehiculo";
        
        if (mysqli_query($con, $sql)) {
            return '"ok"';
        } else {
            return '"error"';
        }
    }
}
?>