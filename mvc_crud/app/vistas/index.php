<!DOCTYPE html>
<html>
<head>
    <title>Usuarios Registrados</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn-editar { background-color: #4CAF50; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
        .btn-eliminar { background-color: #e53935; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
        #buscador { padding: 8px; width: 300px; margin-bottom: 12px; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>
<h1>Usuarios Registrados</h1>
<a href="index.php?action=crear">Nuevo Usuario</a>
<br><br>
<input type="text" id="buscador" placeholder="Buscar usuario..." onkeyup="filtrarTabla()">
<table id="tablaUsuarios" border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Acciones</th>
    </tr>
    <?php foreach($usuarios as $usuario): ?>
        <tr>
            <td><?= htmlspecialchars($usuario['id']) ?></td>
            <td><?= htmlspecialchars($usuario['nombre']) ?></td>
            <td><?= htmlspecialchars($usuario['correo']) ?></td>
            <td>
                <a class="btn-editar" href="index.php?action=editar&id=<?= (int)$usuario['id'] ?>">Editar</a>
                &nbsp;
                <a class="btn-eliminar" href="index.php?action=eliminar&id=<?= (int)$usuario['id'] ?>" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<script>
function filtrarTabla() {
    var filtro = document.getElementById('buscador').value.toLowerCase();
    var filas = document.querySelectorAll('#tablaUsuarios tr:not(:first-child)');
    filas.forEach(function(fila) {
        var texto = fila.textContent.toLowerCase();
        fila.style.display = texto.includes(filtro) ? '' : 'none';
    });
}
</script>
</body>
</html>
