<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario - TechStore SV</title>
    <link rel="stylesheet" href="public/estilos.css"> </head>
<body>
    <div class="container">
        <header style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 20px;">
            <h1>TechStore SV</h1>
            <div>
                <span>Bienvenido, <strong><?php echo $_SESSION['usuario']; ?></strong></span>
                <a href="index.php?action=logout" class="btn btn-danger" style="margin-left:15px; font-size: 12px;">Cerrar Sesión</a>
            </div>
        </header>

        <main style="margin-top: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Gestión de Inventario</h2>
                <a href="views/agregar_producto.php" class="btn btn-success">+ Nuevo Producto</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listaProductos)): ?>
                        <tr><td colspan="5" style="text-align:center;">No hay productos registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach($listaProductos as $p): ?>
                        <tr>
                            <td>#<?php echo $p['id']; ?></td>
                            <td><strong><?php echo $p['nombre']; ?></strong></td>
                            <td>$<?php echo number_format($p['precio'], 2); ?></td>
                            <td><?php echo $p['stock']; ?> unidades</td>
                            <td>
                                <a href="index.php?action=editar&id=<?php echo $p['id']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Editar</a>
                                <a href="index.php?action=eliminar&id=<?php echo $p['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('¿Eliminar producto?')">Borrar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
