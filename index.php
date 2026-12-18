<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión de Hospitales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">🏥 Gestión Hospitalaria</a>
        <div class="navbar-nav">
            <a class="nav-link" href="pacientes.php">Pacientes</a>
            <a class="nav-link" href="doctores.php">Doctores</a>
            <a class="nav-link" href="citas.php">Citas Médicas</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row text-center">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Pacientes</h5>
                    <p class="card-text">Registrar, listar y eliminar pacientes.</p>
                    <a href="pacientes.php" class="btn btn-primary">Gestionar Pacientes</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Doctores</h5>
                    <p class="card-text">Administrar médicos y especialidades.</p>
                    <a href="doctores.php" class="btn btn-success">Gestionar Doctores</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Citas Médicas</h5>
                    <p class="card-text">Agendar y consultar citas programadas.</p>
                    <a href="citas.php" class="btn btn-info text-white">Gestionar Citas</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>