<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Producto - TechStore SV</title>
    <link rel="stylesheet" href="../public/estilos.css">
</head>
<body>
    <div class="container" style="max-width: 500px;">
        <h2>Añadir a Inventario</h2>
        <form action="../index.php?action=guardar" method="POST">
            <div class="form-group">
                <label>Nombre del Producto:</label>
                <input type="text" name="nombre" placeholder="Nombre comercial" required>
            </div>
            <div class="form-group">
                <label>Precio Unitario ($):</label>
                <input type="number" step="0.01" name="precio" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label>Stock Inicial:</label>
                <input type="number" name="stock" placeholder="Cantidad en bodega" required>
            </div>
            <button type="submit" class="btn btn-success" style="width: 100%; margin-top: 10px;">Guardar en Base de Datos</button>
            <a href="../index.php?action=dashboard" style="display: block; text-align: center; margin-top: 15px; color: #666;">Regresar al listado</a>
        </form>
    </div>
</body>
</html>
