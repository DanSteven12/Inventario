<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$cantidad = $_POST['cantidad'] ?? '';
$precio = trim((string) ($_POST['precio'] ?? ''));

if ($nombre === '' || $cantidad === '' || $precio === '') {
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

// Validación de precio mediante función
if (!validarPrecioProducto($precio)) {
    header('Location: index.php?estado=precio_invalido');
    exit;
}

$cantidadInt = (int) $cantidad;
$precioFloat = round((float) $precio, 2);

$sentencia = $conexion->prepare(
    'INSERT INTO productos (nombre, cantidad, precio)
     VALUES (:nombre, :cantidad, :precio)'
);

$sentencia->execute([
    'nombre' => $nombre,
    'cantidad' => $cantidadInt,
    'precio' => $precioFloat
]);

header('Location: index.php?estado=guardado');
exit;
