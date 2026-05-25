<?php

if($_SESSION['rol'] != "admin"){

    die("Acceso denegado");

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel Administrador</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-crear { background-color: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 15px; }
        .btn-crear:hover { background-color: #45a049; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f0f0f0; }
        .btn-editar { background-color: #2196F3; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
        .btn-editar:hover { background-color: #0b7dda; }
        .btn-eliminar { background-color: #e53935; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
        .btn-eliminar:hover { background-color: #c62828; }
        #buscador { padding: 10px; width: 300px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 4px; }
        .logout { background-color: #f44336; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; }
        .logout:hover { background-color: #da190b; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>Panel Administrador</h1>
            <h3>Bienvenido <?php echo htmlspecialchars($_SESSION['usuario']); ?></h3>
        </div>
        <a href="index.php?action=logout" class="logout">Cerrar Sesión</a>
    </div>

    <div>
        <a href="index.php?action=crear" class="btn-crear">+ Nuevo Usuario</a>
        <br>
    </div>

    <input type="text" id="buscador" placeholder="Buscar usuario...">

    <table id="tablaUsuarios">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($usuarios as $usuario): ?>
                <tr>
                    <td><?= htmlspecialchars($usuario['id']) ?></td>
                    <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                    <td><?= htmlspecialchars($usuario['correo']) ?></td>
                    <td><?= htmlspecialchars($usuario['rol']) ?></td>
                    <td>
                        <a class="btn-editar" href="index.php?action=editar&id=<?= (int)$usuario['id'] ?>">✎ Editar</a>
                        &nbsp;
                        <a class="btn-eliminar" href="index.php?action=eliminar&id=<?= (int)$usuario['id'] ?>" onclick="return confirm('¿Está seguro de que desea eliminar este usuario?')">✕ Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
document.getElementById('buscador').addEventListener('keyup', function() {
    var filtro = this.value.toLowerCase();
    var filas = document.querySelectorAll('#tablaUsuarios tbody tr');
    filas.forEach(function(fila) {
        var texto = fila.textContent.toLowerCase();
        fila.style.display = texto.includes(filtro) ? '' : 'none';
    });
});
</script>
</body>
</html>