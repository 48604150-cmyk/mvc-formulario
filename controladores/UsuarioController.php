<?php
require_once '../config/conexion.php';  
require_once '../modelos/Usuario.php';

$usuarioModel = new Usuario($conexion);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? ""; // Manejo de nombre opcional  
    $apellido = $_POST['apellido'] ?? ""; // Manejo de apellido opcional

    if (!empty($nombre) && !empty($apellido))
    if ($usuarioModel->Guardar($nombre, $apellido)) {
        header("Location: ../vistas/exito.php");
        exit;
    }else {
        echo "Usuario creado exitosamente.";
    } else {
        echo "Error al crear el usuario.";
    }
}

?>