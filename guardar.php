<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$cantidad = $_POST['cantidad'] ?? '';

if ($nombre === '' || $cantidad === '') {
    header('Location: index.php?estado=incompleto');
    exit;
}

// Validación de nombre mediante función
if (!validarNombre($nombre)) {
    header('Location: index.php?estado=nombre_invalido');
    exit;
}

// Validación de cantidad mediante función
if (!validarCantidad($cantidad)) {
    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

$cantidadInt = (int) $cantidad;

$sentencia = $conexion->prepare(
    'INSERT INTO productos (nombre, cantidad)
     VALUES (:nombre, :cantidad)'
);

$sentencia->execute([
    'nombre' => $nombre,
    'cantidad' => $cantidadInt
]);

header('Location: index.php?estado=guardado');
exit;