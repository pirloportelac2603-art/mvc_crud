<!DOCTYPE html>
<html>
<head>
    <title>Editar Usuario</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        input { padding: 8px; width: 300px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; display: block; }
        button { padding: 8px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; }
        a { color: #e53935; text-decoration: none; }
    </style>
</head>
<body>
<h1>Editar Usuario</h1>
<form action="index.php?action=actualizar" method="POST">
    <input type="hidden" name="id" value="<?= (int)$usuario['id'] ?>">
    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
    <label>Correo:</label>
    <input type="email" name="correo" value="<?= htmlspecialchars($usuario['correo']) ?>" required>
    <br>
    <button type="submit">Actualizar</button>
    &nbsp;
    <a href="index.php?action=index">Cancelar</a>
</form>
</body>
</html>
