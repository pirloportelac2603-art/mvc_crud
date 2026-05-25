<?php

require_once "../config/conexion.php";

class Usuario {

    private $conexion;

    public function __construct(){

        $this->conexion = Conexion::conectar();

    }

    public function login($correo){

        $sql = "SELECT * FROM usuarios 
                WHERE correo = :correo";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bindParam(":correo", $correo);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);

    }

    public function obtenerUsuarios(){

        $sql = "SELECT * FROM usuarios";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

    public function obtenerPorId($id){

        $sql = "SELECT * FROM usuarios WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);

    }

    public function guardar($nombre, $correo, $password, $rol = "usuario", $ciudad = ""){

        $sql = "INSERT INTO usuarios(nombre, correo, password, rol, ciudad) VALUES(:nombre, :correo, :password, :rol, :ciudad)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bindParam(":nombre", $nombre);

        $stmt->bindParam(":correo", $correo);

        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt->bindParam(":password", $hash);

        $stmt->bindParam(":rol", $rol);

        $stmt->bindParam(":ciudad", $ciudad);

        return $stmt->execute();

    }

    public function actualizar($id, $nombre, $correo){

        $sql = "UPDATE usuarios SET nombre = :nombre, correo = :correo WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bindParam(":nombre", $nombre);

        $stmt->bindParam(":correo", $correo);

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        return $stmt->execute();

    }

    public function eliminar($id){

        $sql = "DELETE FROM usuarios WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        return $stmt->execute();

    }

}