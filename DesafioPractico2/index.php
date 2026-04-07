<?php
// index.php - CONTROLADOR PRINCIPAL
session_start();

require_once 'config/db.php';
require_once 'models/Usuario.php';
require_once 'models/Producto.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$userModel = new Usuario($conn);
$prodModel = new Producto($conn);

switch ($action) {
    
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Limpiamos la entrada para evitar caracteres raros
            $user = trim($_POST['username']);
            $pass = trim($_POST['password']);
            
            $autenticado = $userModel->validar($user, $pass);

            if ($autenticado) {
                $_SESSION['usuario'] = $autenticado['username'];
                header("Location: index.php?action=dashboard");
            } else {
                echo "<script>alert('Acceso denegado: Datos incorrectos'); window.location='views/login.php';</script>";
            }
        }
        break;

    case 'dashboard':
        if (!isset($_SESSION['usuario'])) {
            header("Location: views/login.php");
            exit();
        }
        $listaProductos = $prodModel->listar();
        include 'views/dashboard.php';
        break;

    case 'guardar':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $res = $prodModel->crear($_POST['nombre'], $_POST['precio'], $_POST['stock']);
            if(!$res) echo "<script>alert('Error: Datos inválidos');</script>";
        }
        header("Location: index.php?action=dashboard");
        break;

    case 'editar':
        if (!isset($_SESSION['usuario'])) { header("Location: views/login.php"); exit(); }
        if (isset($_GET['id'])) {
            $p = $prodModel->obtenerPorId($_GET['id']);
            if($p) include 'views/editar_producto.php';
            else header("Location: index.php?action=dashboard");
        }
        break;

    case 'actualizar':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $prodModel->actualizar($_POST['id'], $_POST['nombre'], $_POST['precio'], $_POST['stock']);
        }
        header("Location: index.php?action=dashboard");
        break;

    case 'eliminar':
        if (!isset($_SESSION['usuario'])) { exit(); }
        if (isset($_GET['id'])) {
            $prodModel->eliminar($_GET['id']);
        }
        header("Location: index.php?action=dashboard");
        break;

    case 'logout':
        session_destroy();
        header("Location: views/login.php");
        break;

    default:
        // Si ya está logueado, llevarlo al dashboard, si no al login
        if (isset($_SESSION['usuario'])) {
            header("Location: index.php?action=dashboard");
        } else {
            include 'views/login.php';
        }
        break;
}
?>
