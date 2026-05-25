<!DOCTYPE html>
<html>
<head>
    <title>INICIO</title>
</head>
<body>
<h1>inicio</h1>
<a href="index.php?action=index">Ver Usuarios</a>
<br><br>
<form action="index.php?action=guardar" method="POST">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>
    <label>Correo:</label><br>
    <input type="email" name="correo" required><br><br>
    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Guardar</button>

</form>

</body>
</html>