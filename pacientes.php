<?php
include 'db.php';

$editando = null;

// Cargar datos del paciente a editar
if (isset($_GET['editar'])) {
    $id = (int)$_GET['editar'];
    $stmt = $conn->prepare("SELECT * FROM Pacientes WHERE paciente_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editando = $stmt->get_result()->fetch_assoc();
}

// Guardar nuevo o actualizar existente
if (isset($_POST['guardar'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $telefono = $_POST['telefono'];

    if (!empty($_POST['paciente_id'])) {
        $id = (int)$_POST['paciente_id'];
        $stmt = $conn->prepare("UPDATE Pacientes SET nombre = ?, apellido = ?, fecha_nacimiento = ?, telefono = ? WHERE paciente_id = ?");
        $stmt->bind_param("ssssi", $nombre, $apellido, $fecha_nacimiento, $telefono, $id);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO Pacientes (nombre, apellido, fecha_nacimiento, telefono) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $apellido, $fecha_nacimiento, $telefono);
        $stmt->execute();
    }

    header("Location: pacientes.php");
    exit();
}

// Eliminar paciente
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM Pacientes WHERE paciente_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: pacientes.php");
    exit();
}

$resultado = $conn->query("SELECT * FROM Pacientes ORDER BY paciente_id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Pacientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">🏥 Gestión Hospitalaria</a>
        <div class="navbar-nav">
            <a class="nav-link active" href="pacientes.php">Pacientes</a>
            <a class="nav-link" href="doctores.php">Doctores</a>
            <a class="nav-link" href="citas.php">Citas Médicas</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2>Gestión de Pacientes</h2>
    <div class="card mb-4">
        <div class="card-header"><?= $editando ? 'Editar Paciente #' . $editando['paciente_id'] : 'Nuevo Paciente' ?></div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <input type="hidden" name="paciente_id" value="<?= $editando['paciente_id'] ?? '' ?>">
                <div class="col-md-3">
                    <input type="text" name="nombre" class="form-control" placeholder="Nombre" value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="apellido" class="form-control" placeholder="Apellido" value="<?= htmlspecialchars($editando['apellido'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <input type="date" name="fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($editando['fecha_nacimiento'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="telefono" class="form-control" placeholder="Teléfono" value="<?= htmlspecialchars($editando['telefono'] ?? '') ?>" required>
                </div>
                <div class="col-12">
                    <button type="submit" name="guardar" class="btn btn-primary">
                        <?= $editando ? 'Actualizar Paciente' : 'Guardar Paciente' ?>
                    </button>
                    <?php if ($editando): ?>
                        <a href="pacientes.php" class="btn btn-secondary">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered table-striped bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Fecha de Nacimiento</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $row['paciente_id'] ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= htmlspecialchars($row['apellido']) ?></td>
                <td><?= $row['fecha_nacimiento'] ?></td>
                <td><?= htmlspecialchars($row['telefono']) ?></td>
                <td>
                    <a href="pacientes.php?editar=<?= $row['paciente_id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="pacientes.php?eliminar=<?= $row['paciente_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este paciente?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>