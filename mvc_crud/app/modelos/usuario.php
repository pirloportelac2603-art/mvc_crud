<?php
require_once "../config/registro.php";
class Usuario {
    private $conexion;
    public function __construct() {
        $database = new Database();
        $this->conexion = $database->conectar();
    }
    // Registrar usuario
    public function guardar($nombre, $correo, $password) {
        $sql = "INSERT INTO usuarios(nombre, correo, password)
                VALUES(:nombre, :correo, :password)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":correo", $correo);
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt->bindParam(":password", $hash);
        return $stmt->execute();
    }
    public function obtenerUsuarios() {
        $sql = "SELECT * FROM usuarios";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function actualizar($id, $nombre, $correo) {
        $sql = "UPDATE usuarios SET nombre = :nombre, correo = :correo WHERE id = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":correo", $correo);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    public function eliminar($id) {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}