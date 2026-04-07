<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TechStore SV</title>
    <link rel="stylesheet" href="../public/estilos.css">
</head>
<body>
    <div class="login-box">
        <h2 style="text-align: center; color: var(--primary);">TechStore SV</h2>
        <p style="text-align: center; color: #64748b;">Gestión de Inventario</p>
        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;">

        <form action="../index.php?action=login" method="POST">
            <div class="form-group">
                <label>Usuario:</label>
                <input type="text" name="username" placeholder="Ingresa tu usuario" required autofocus>
            </div>
            
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            
            <br>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Entrar al Sistema</button>
        </form>
        
        <p style="font-size: 12px; text-align: center; margin-top: 20px; color: #94a3b8;">
            &copy; 2026 TechStore SV - San Salvador
        </p>
    </div>
</body>
</html>
