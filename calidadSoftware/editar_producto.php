<?php
require 'conexion.php';
 
if (!isset($_GET['id'])) {
    header('Location: inicio.php');
    exit;
}
 
$id = intval($_GET['id']);
 
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();
$stmt->close();
 
if (!$producto) {
    header('Location: inicio.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Producto</title>
<link rel="stylesheet" href="css3.css">
</head>
<body>
 
<h1>Editar Producto</h1>
 
<div class="card">
    <form action="actualizar_producto.php" method="POST">
        <input type="hidden" name="id" value="<?= $producto['id'] ?>">
 
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required value="<?= htmlspecialchars($producto['nombre']) ?>">
 
        <label for="categoria">Categoría</label>
        <input type="text" id="categoria" name="categoria" required value="<?= htmlspecialchars($producto['categoria']) ?>">
 
        <label for="precio">Precio</label>
        <input type="number" id="precio" step="0.01" name="precio" required value="<?= htmlspecialchars($producto['precio']) ?>">
 
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
 
        <button type="submit">Actualizar producto</button>
        <a class="cancelar" href="inicio.php">Cancelar</a>
    </form>
</div>
 
</body>
</html>