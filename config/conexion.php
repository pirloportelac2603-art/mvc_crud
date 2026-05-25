<?php

class Conexion {

    public static function conectar(){

        $pdo = new PDO(
            "mysql:host=localhost;dbname=registro",
            "root",
            ""
        );

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        return $pdo;

    }

}