<?php
include 'db.php';

$editando = null;

// Cargar datos del doctor a editar
if (isset($_GET['editar'])) {
    $id = (int)$_GET['editar'];
    $stmt = $conn->prepare("SELECT * FROM Doctores WHERE doctor_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editando = $stmt->get_result()->fetch_assoc();
}

// Guardar nuevo o actualizar existente
if (isset($_POST['guardar'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $especialidad = $_POST['especialidad'];
    $telefono = $_POST['telefono'];

    if (!empty($_POST['doctor_id'])) {
        $id = (int)$_POST['doctor_id'];
        $stmt = $conn->prepare("UPDATE Doctores SET nombre = ?, apellido = ?, especialidad = ?, telefono = ? WHERE doctor_id = ?");
        $stmt->bind_param("ssssi", $nombre, $apellido, $especialidad, $telefono, $id);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO Doctores (nombre, apellido, especialidad, telefono) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $apellido, $especialidad, $telefono);
        $stmt->execute();
    }

    header("Location: doctores.php");
    exit();
}

// Eliminar doctor
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM Doctores WHERE doctor_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: doctores.php");
    exit();
}

$resultado = $conn->query("SELECT * FROM Doctores ORDER BY doctor_id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Doctores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">🏥 Gestión Hospitalaria</a>
        <div class="navbar-nav">
            <a class="nav-link" href="pacientes.php">Pacientes</a>
            <a class="nav-link active" href="doctores.php">Doctores</a>
            <a class="nav-link" href="citas.php">Citas Médicas</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2>Gestión de Doctores</h2>
    <div class="card mb-4">
        <div class="card-header"><?= $editando ? 'Editar Doctor #' . $editando['doctor_id'] : 'Nuevo Doctor' ?></div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <input type="hidden" name="doctor_id" value="<?= $editando['doctor_id'] ?? '' ?>">
                <div class="col-md-3">
                    <input type="text" name="nombre" class="form-control" placeholder="Nombre" value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="apellido" class="form-control" placeholder="Apellido" value="<?= htmlspecialchars($editando['apellido'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="especialidad" class="form-control" placeholder="Especialidad" value="<?= htmlspecialchars($editando['especialidad'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="telefono" class="form-control" placeholder="Teléfono" value="<?= htmlspecialchars($editando['telefono'] ?? '') ?>" required>
                </div>
                <div class="col-12">
                    <button type="submit" name="guardar" class="btn btn-success">
                        <?= $editando ? 'Actualizar Doctor' : 'Guardar Doctor' ?>
                    </button>
                    <?php if ($editando): ?>
                        <a href="doctores.php" class="btn btn-secondary">Cancelar</a>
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
                <th>Especialidad</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $row['doctor_id'] ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= htmlspecialchars($row['apellido']) ?></td>
                <td><?= htmlspecialchars($row['especialidad']) ?></td>
                <td><?= htmlspecialchars($row['telefono']) ?></td>
                <td>
                    <a href="doctores.php?editar=<?= $row['doctor_id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="doctores.php?eliminar=<?= $row['doctor_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este doctor?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>