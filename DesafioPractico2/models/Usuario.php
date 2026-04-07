<?php
// models/Usuario.php

class Usuario {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function validar($user, $pass) {
        // Buscamos al usuario por nombre
        $sql = "SELECT * FROM usuarios WHERE username = :user";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user', $user);
        $stmt->execute();
        
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verificamos si existe y si la contraseña coincide
        if ($usuario && $usuario['password'] == $pass) {
            return $usuario;
        }
        return false;
    }
}
?>
