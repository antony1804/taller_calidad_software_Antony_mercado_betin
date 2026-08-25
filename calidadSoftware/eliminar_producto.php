<?php
require 'conexion.php';
 
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
 
    $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
 
    header('Location: inicio.php?eliminado=1');
    exit;
}
 
header('Location: inicio.php');
exit;
 