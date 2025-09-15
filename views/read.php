<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>read</title>
    <link rel="stylesheet" href="/TECHCONNECT_2025/styles/styles.css?v=6">
</head>

<body>
    <main class="container">
        <div class="table-wrap">
            <h1 class="table-tittle">Estudiantes Registrados</h1>
            <table class="table-read">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NOMBRE</th>
                        <th>PROGRAMA</th>
                        <th>CELULAR</th>
                        <th>EMAIL</th>
                        <th>SEMESTRE</th>
                        <th>UNIVERSIDAD</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($estudiantes as $estudiante): ?>
                        <tr>
                            <td><?= $estudiante['id_estudiante'] ?></td>
                            <td><?= $estudiante['nombre_estudiante'] ?></td>
                            <td><?= $estudiante['nombre_programa_formacion'] ?></td>
                            <td><?= $estudiante['numero_celular'] ?></td>
                            <td><?= $estudiante['email'] ?></td>
                            <td><?= $estudiante['semestre_academico'] ?></td>
                            <td><?= $estudiante['nombre_universidad'] ?></td>

                            <td>
                                <div class="actions">
                                    <a class="btn btn-primary" href="index.php?action=update&id_estudiante=<?= $estudiante['id_estudiante'] ?>">Editar</a>
                                    <a class="btn btn-danger" href="index.php?action=delete&id_estudiante=<?= $estudiante['id_estudiante'] ?>">Eliminar</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="table-footer">
                <a class="btn btn-success" href="index.php?action=create">Agregar un usuario</a>
            </div>
        </div>
    </main>
</body>

</html>