<?php
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $precio = $_POST['precio'] ?? '';
    $descripcion = trim($_POST['descripcion'] ?? '');

    if ($nombre === '' || $categoria === '' || $precio === '') {
        header('Location: inicio.php?error=' . urlencode('Nombre, categoría y precio son obligatorios'));
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO productos (nombre, categoria, precio, descripcion) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $nombre, $categoria, $precio, $descripcion);
    $stmt->execute();
    $stmt->close();

    header('Location: inicio.php?ok=1');
    exit;
}
