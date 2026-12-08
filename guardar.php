<?php

$idSolicitud = bin2hex(random_bytes(8));
$inicioSolicitud = microtime(true);

function registrarEtapa(
    string $id,
    string $etapa,
    float $inicio
): void {
    $tiempoMs = round((microtime(true) - $inicio) * 1000, 2);
    $mensaje = date('c')
        . " | solicitud=$id"
        . " | etapa=$etapa"
        . " | transcurrido_ms=$tiempoMs"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        'C:/laragon/inventario-logs/eventos.log'
    );
}

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

registrarEtapa($idSolicitud, 'recepcion', $inicioSolicitud);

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
    $mensaje = date('c')
        . " | WARNING | solicitud=$idSolicitud"
        . " | WARNING | Registro rechazado: cantidad invalida"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        'C:/laragon/inventario-logs/eventos.log'
    );

    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

registrarEtapa($idSolicitud, 'validacion_correcta', $inicioSolicitud);

$cantidadInt = (int) $cantidad;

$sentencia = $conexion->prepare(
    'INSERT INTO productos (nombre, cantidad)
     VALUES (:nombre, :cantidad)'
);

registrarEtapa($idSolicitud, 'inicio_insercion', $inicioSolicitud);

$sentencia->execute([
    'nombre' => $nombre,
    'cantidad' => $cantidadInt
]);

registrarEtapa($idSolicitud, 'fin_insercion', $inicioSolicitud);

$mensaje = date('c')
    . " | INFO | solicitud=$idSolicitud"
    . " | INFO | Producto registrado correctamente"
    . PHP_EOL;

error_log(
    $mensaje,
    3,
    'C:/laragon/inventario-logs/eventos.log'
);

registrarEtapa($idSolicitud, 'envio_redireccion', $inicioSolicitud);

header('Location: index.php?estado=guardado');
exit;