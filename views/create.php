<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
    <link rel="stylesheet" href="/TECHCONNECT_2025/styles/styles.css?v=6">
</head>

<body>
    <main class="container">
        <div class="card">
            <h1 class="card-title">Crear nuevo registro</h1>

            <form method="post" action="/TECHCONNECT_2025/index.php?action=create">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="id_estudiante">Número de identificación</label>
                        <input id="id_estudiante" name="id_estudiante" type="text" required
                            inputmode="numeric" pattern="\d{6,20}" maxlength="20" placeholder="Ej: 11105986598">
                        <small class="hint">Solo números (6–20 dígitos).</small>
                    </div>

                    <div class="form-group">
                        <label for="nombre_estudiante">Nombre estudiante</label>
                        <input id="nombre_estudiante" name="nombre_estudiante" type="text" required
                            maxlength="120" placeholder="Ej: Ana Pérez">
                    </div>

                    <div class="form-group">
                        <label for="nombre_programa_formacion">Programa de formación</label>
                        <input id="nombre_programa_formacion" name="nombre_programa_formacion" type="text" required
                            maxlength="120" placeholder="Ej: Ingeniería de Sistemas">
                    </div>

                    <div class="form-group">
                        <label for="numero_celular">Número de celular</label>
                        <input id="numero_celular" name="numero_celular" type="tel" required
                            inputmode="numeric" pattern="\d{7,15}" maxlength="15" placeholder="Ej: 3225986598">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" required
                            maxlength="120" placeholder="nombre@dominio.com">
                    </div>

                    <div class="form-group">
                        <label for="semestre_academico">Número de semestre</label>
                        <input id="semestre_academico" name="semestre_academico" type="number" required
                            min="1" max="20" step="1" placeholder="Ej: 5">
                    </div>

                    <div class="form-group form-group--full">
                        <label for="nombre_universidad">Universidad</label>
                        <input id="nombre_universidad" name="nombre_universidad" type="text" required
                            maxlength="160" placeholder="Ej: Universidad del Tolima">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Crear usuario</button>
                    <a href="/TECHCONNECT_2025/index.php?action=read" class="btn btn-muted">Cancelar</a>
                </div>
            </form>
        </div>
    </main>
</body>

</html>