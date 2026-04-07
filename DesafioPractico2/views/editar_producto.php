<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar - TechStore SV</title>
    <link rel="stylesheet" href="../public/estilos.css">
</head>
<body>
    <div class="container" style="max-width: 500px;">
        <h2>Modificar Producto</h2>
        <form action="../index.php?action=actualizar" method="POST">
            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
            
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?php echo $p['nombre']; ?>" required>
            </div>
            <div class="form-group">
                <label>Precio ($):</label>
                <input type="number" step="0.01" name="precio" value="<?php echo $p['precio']; ?>" required>
            </div>
            <div class="form-group">
                <label>Stock:</label>
                <input type="number" name="stock" value="<?php echo $p['stock']; ?>" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Actualizar Información</button>
            <a href="../index.php?action=dashboard" style="display: block; text-align: center; margin-top: 15px; color: #666;">Cancelar cambios</a>
        </form>
    </div>
</body>
</html>
