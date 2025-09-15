<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Actualizar Estudiante - TechConnect 2025</title>
  <link rel="stylesheet" href="/TECHCONNECT_2025/styles/styles.css?v=9">
</head>
<body>
  <main class="container">
    <div class="card">
      <h1 class="card-title">Actualizar registro</h1>

      <form method="post"
            action="/TECHCONNECT_2025/index.php?action=update&id_estudiante=<?= urlencode($estudiante['id_estudiante']) ?>"
            novalidate>

        <div class="form-grid">
          <div class="form-group">
            <label for="id_estudiante">Número de identificación</label>
            <input id="id_estudiante" type="text" value="<?= htmlspecialchars($estudiante['id_estudiante']) ?>" readonly>
            <input type="hidden" name="id_estudiante" value="<?= htmlspecialchars($estudiante['id_estudiante']) ?>">
          </div>

          <div class="form-group">
            <label for="nombre_estudiante">Nombre estudiante</label>
            <input id="nombre_estudiante" name="nombre_estudiante" type="text" required
                   maxlength="120" value="<?= htmlspecialchars($estudiante['nombre_estudiante']) ?>">
          </div>

          <div class="form-group">
            <label for="nombre_programa_formacion">Programa de formación</label>
            <input id="nombre_programa_formacion" name="nombre_programa_formacion" type="text" required
                   maxlength="120" value="<?= htmlspecialchars($estudiante['nombre_programa_formacion']) ?>">
          </div>

          <div class="form-group">
            <label for="numero_celular">Número de celular</label>
            <input id="numero_celular" name="numero_celular" type="tel" required
                   inputmode="numeric" pattern="\d{7,15}" maxlength="15"
                   value="<?= htmlspecialchars($estudiante['numero_celular']) ?>">
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required maxlength="120"
                   value="<?= htmlspecialchars($estudiante['email']) ?>">
          </div>

          <div class="form-group">
            <label for="semestre_academico">Número de semestre</label>
            <input id="semestre_academico" name="semestre_academico" type="number" required
                   min="1" max="20" step="1" value="<?= htmlspecialchars($estudiante['semestre_academico']) ?>">
          </div>

          <div class="form-group form-group--full">
            <label for="nombre_universidad">Universidad</label>
            <input id="nombre_universidad" name="nombre_universidad" type="text" required
                   maxlength="160" value="<?= htmlspecialchars($estudiante['nombre_universidad']) ?>">
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Actualizar</button>
          <a href="/TECHCONNECT_2025/index.php?action=read" class="btn btn-muted">Cancelar</a>
        </div>
      </form>
    </div>
  </main>

</body>
</html>
