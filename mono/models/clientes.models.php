<?php
require_once('../config/conexion.php');

class Clientes
{
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        
        $sql = "SELECT id, nombres, apellidos, telefono, correo_electronico, fecha_creacion 
                FROM clientes 
                ORDER BY id DESC";
        
        $datos = mysqli_query($con, $sql);
        return $datos;
    }

    public function uno($idCliente)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        
        $idCliente = mysqli_real_escape_string($con, $idCliente);
        
        $sql = "SELECT id, nombres, apellidos, telefono, correo_electronico 
                FROM clientes 
                WHERE id = $idCliente";
        
        $datos = mysqli_query($con, $sql);
        return $datos;
    }

    public function insertar($nombres, $apellidos, $telefono, $correo)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        
        $nombres = mysqli_real_escape_string($con, $nombres);
        $apellidos = mysqli_real_escape_string($con, $apellidos);
        $telefono = mysqli_real_escape_string($con, $telefono);
        $correo = mysqli_real_escape_string($con, $correo);
        
        $sql = "INSERT INTO clientes (nombres, apellidos, telefono, correo_electronico) 
                VALUES ('$nombres', '$apellidos', '$telefono', '$correo')";
        
        if (mysqli_query($con, $sql)) {
            return '"ok"';
        } else {
            return '"error"';
        }
    }

    public function actualizar($idCliente, $nombres, $apellidos, $telefono, $correo)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        
        $idCliente = mysqli_real_escape_string($con, $idCliente);
        $nombres = mysqli_real_escape_string($con, $nombres);
        $apellidos = mysqli_real_escape_string($con, $apellidos);
        $telefono = mysqli_real_escape_string($con, $telefono);
        $correo = mysqli_real_escape_string($con, $correo);
        
        $sql = "UPDATE clientes 
                SET nombres = '$nombres', 
                    apellidos = '$apellidos', 
                    telefono = '$telefono', 
                    correo_electronico = '$correo' 
                WHERE id = $idCliente";
        
        if (mysqli_query($con, $sql)) {
            return '"ok"';
        } else {
            return '"error"';
        }
    }

    public function eliminar($idCliente)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        
        $idCliente = mysqli_real_escape_string($con, $idCliente);
        
        $sql = "DELETE FROM clientes WHERE id = $idCliente";
        
        if (mysqli_query($con, $sql)) {
            return '"ok"';
        } else {
            return '"error"';
        }
    }
}
?>