<?php
require 'conexion.php';
 
// Obtener categorías existentes para el filtro
$resCategorias = $conn->query("SELECT DISTINCT categoria FROM productos ORDER BY categoria");
$categorias = $resCategorias->fetch_all(MYSQLI_ASSOC);
 
// Filtro seleccionado (si viene por GET)
$filtro = $_GET['categoria'] ?? '';
 
if ($filtro !== '') {
    $stmt = $conn->prepare("SELECT * FROM productos WHERE categoria = ? ORDER BY id DESC");
    $stmt->bind_param("s", $filtro);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM productos ORDER BY id DESC");
}
$productos = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Productos - Laptops y PC</title>
<link rel="stylesheet" href="css2.css">
</head>
<body>
 
<h1>Gestión de Productos - Laptops y PC</h1>
 
<?php if (isset($_GET['ok'])): ?>
    <div class="msg-ok">Producto creado correctamente.</div>
<?php endif; ?>
<?php if (isset($_GET['actualizado'])): ?>
    <div class="msg-ok">Producto actualizado correctamente.</div>
<?php endif; ?>
<?php if (isset($_GET['eliminado'])): ?>
    <div class="msg-ok">Producto eliminado correctamente.</div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="msg-error"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>
 
<div class="card">
    <h2>Crear producto</h2>
    <form action="crear_producto.php" method="POST">
        <label>Nombre</label>
        <input type="text" name="nombre" required>
 
        <label>Categoría</label>
        <input type="text" name="categoria" required placeholder="Ej: Laptops, PC de Escritorio, Componentes, Periféricos, Monitores">
 
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" required>
 
        <label>Descripción</label>
        <textarea name="descripcion" rows="3"></textarea>
 
        <button type="submit">Guardar producto</button>
    </form>
</div>
 
<div class="card">
    <h2>Productos</h2>
 
    <form class="filtro" method="GET">
        <label for="categoria-filtro" style="margin:0;">Filtrar por categoría:</label>
        <select id="categoria-filtro" name="categoria" onchange="this.form.submit()">
            <option value="">-- Todas --</option>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?= htmlspecialchars($cat['categoria']) ?>" <?= $filtro === $cat['categoria'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['categoria']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
 
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($productos) === 0): ?>
                <tr><td colspan="6">No hay productos para mostrar.</td></tr>
            <?php else: ?>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td><?= htmlspecialchars($p['categoria']) ?></td>
                        <td>$<?= number_format($p['precio'], 2) ?></td>
                        <td><?= htmlspecialchars($p['descripcion']) ?></td>
                        <td>
                            <a href="editar_producto.php?id=<?= $p['id'] ?>" style="color:#6C5CE7; margin-right:10px;">Editar</a>
                            <a href="eliminar_producto.php?id=<?= $p['id'] ?>" style="color:#c0392b;" onclick="return confirm('¿Eliminar este producto?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
 <a href="login.php">Cerrar sesion</a>
</body>
</html>