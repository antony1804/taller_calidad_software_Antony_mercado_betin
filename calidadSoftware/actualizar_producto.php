<?php
require 'conexion.php';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $precio = $_POST['precio'] ?? '';
    $descripcion = trim($_POST['descripcion'] ?? '');
 
    if ($id === 0 || $nombre === '' || $categoria === '' || $precio === '') {
        header('Location: inicio.php?error=' . urlencode('Datos inválidos para actualizar'));
        exit;
    }
 
    $stmt = $conn->prepare("UPDATE productos SET nombre = ?, categoria = ?, precio = ?, descripcion = ? WHERE id = ?");
    $stmt->bind_param("ssdsi", $nombre, $categoria, $precio, $descripcion, $id);
    $stmt->execute();
    $stmt->close();
 
    header('Location: inicio.php?actualizado=1');
    exit;
}
 
header('Location: inicio.php');

exit;