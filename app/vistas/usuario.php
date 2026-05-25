<?php

if($_SESSION['rol'] != "usuario"){

    die("Acceso denegado");

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel Usuario</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #2196F3; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f0f0f0; }
        #buscador { padding: 10px; width: 300px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 4px; }
        .logout { background-color: #f44336; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; }
        .logout:hover { background-color: #da190b; }
        .info { background-color: #e3f2fd; border-left: 4px solid #2196F3; padding: 10px; margin-bottom: 20px; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>Panel Usuario</h1>
            <h3>Bienvenido <?php echo htmlspecialchars($_SESSION['usuario']); ?></h3>
        </div>
        <a href="index.php?action=logout" class="logout">Cerrar Sesión</a>
    </div>

    <div class="info">
        <p><strong>Nota:</strong> Aquí puedes ver todos los usuarios registrados en el sistema.</p>
    </div>

    <input type="text" id="buscador" placeholder="Buscar usuario...">

    <table id="tablaUsuarios">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($usuarios as $usuario): ?>
                <tr>
                    <td><?= htmlspecialchars($usuario['id']) ?></td>
                    <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                    <td><?= htmlspecialchars($usuario['correo']) ?></td>
                    <td><?= htmlspecialchars($usuario['rol']) ?></td>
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