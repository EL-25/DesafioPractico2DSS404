<?php
// config/db.php

$host = "localhost";
$db_name = "techstore_sv"; // Nombre de la base de datos
$username = "root";        // Usuario por defecto de XAMPP
$password = "";            // Contraseña por defecto (vacía)

try {
    // Creamos la conexión usando PDO (es más seguro contra ataques)
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    
    // Configuramos para que si hay un error, nos avise de forma clara
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    // Si algo falla (ej. nombre de BD mal escrito), nos dirá qué pasó
    echo "Error de conexión: " . $e->getMessage();
}
?>
