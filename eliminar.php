<?php

require_once __DIR__ . '/config/conexion.php';

// Verificar que se haya enviado un ID válido por la URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_GET['id'];

try {
    // Preparar la consulta para eliminar
    $sentencia = $conexion->prepare('DELETE FROM productos WHERE id = :id');
    
    // Ejecutar la eliminación
    $sentencia->execute(['id' => $id]);

    // Redirigir al index con un mensaje de éxito
    // Nota: Puedes usar ?estado=eliminado y luego mostrar el mensaje en el index
    header('Location: index.php?estado=eliminado');
    exit;

} catch (PDOException $error) {
    // Si hay un error, redirigir con un estado de error
    header('Location: index.php?estado=error_eliminar');
    exit;
}