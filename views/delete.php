<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eliminar registro - TechConnect 2025</title>
    <link rel="stylesheet" href="/TECHCONNECT_2025/styles/styles.css?v=7">
</head>

<body>
    <main class="container">
        <div class="confirm-card">
            <div class="confirm-head">
                <div class="icon-plate" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"
                        style="color: var(--rojo, #FF4C4C)" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2c.5 0 .97.26 1.23.7l9.5 16.5c.53.92-.13 2.08-1.23 2.08H2.5c-1.1 0-1.76-1.16-1.23-2.08l9.5-16.5A1.4 1.4 0 0 1 12 2zm0 6a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0V9a1 1 0 0 0-1-1zm0 10a1.25 1.25 0 1 0 0-2.5 1.25 1.25 0 0 0 0 2.5z" />
                    </svg>
                </div>
                <h1 class="confirm-title">¿Seguro que deseas eliminar este registro?</h1>
            </div>

            <p class="confirm-sub">Esta acción no se puede deshacer.</p>

            <div class="confirm-data">
                <div><b>ID:</b> <?= htmlspecialchars($estudiante['id_estudiante'] ?? ($id_estudiante ?? '—')) ?></div>
                <div><b>Nombre:</b> <?= htmlspecialchars($estudiante['nombre_estudiante'] ?? '—') ?></div>
                <div><b>Programa:</b> <?= htmlspecialchars($estudiante['nombre_programa_formacion'] ?? '—') ?></div>
                <div><b>Universidad:</b> <?= htmlspecialchars($estudiante['nombre_universidad'] ?? '—') ?></div>
            </div>

            <form class="confirm-actions" method="post"
                action="/TECHCONNECT_2025/index.php?action=delete&id_estudiante=<?= urlencode($estudiante['id_estudiante'] ?? ($id_estudiante ?? '')) ?>">
                <button type="submit" class="btn btn-danger">Eliminar</button>
                <a href="/TECHCONNECT_2025/index.php?action=read" class="btn btn-muted">Cancelar</a>
            </form>
        </div>
    </main>
</body>

</html>