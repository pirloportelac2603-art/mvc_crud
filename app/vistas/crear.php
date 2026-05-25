<?php

if($_SESSION['rol'] != "admin"){

    die("Acceso denegado");

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Crear Nuevo Usuario</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f5f5f5; }
        .container { max-width: 600px; margin: 50px auto; background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #333; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        input:focus { outline: none; border-color: #4CAF50; box-shadow: 0 0 5px rgba(76, 175, 80, 0.3); }
        .botones { display: flex; gap: 10px; justify-content: center; margin-top: 20px; }
        button { padding: 10px 30px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #45a049; }
        a { padding: 10px 30px; background-color: #f44336; color: white; text-decoration: none; border-radius: 4px; display: inline-block; }
        a:hover { background-color: #da190b; }
    </style>
</head>
<body>
<div class="container">
    <h1>Crear Nuevo Usuario</h1>
    
    <form action="index.php?action=guardar" method="POST">
        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>

        <div class="form-group">
            <label for="correo">Correo:</label>
            <input type="email" id="correo" name="correo" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="botones">
            <button type="submit">Guardar</button>
            <a href="index.php?action=admin">Cancelar</a>
        </div>
    </form>
</div>
</body>
</html>
