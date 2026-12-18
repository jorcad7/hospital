<?php
include 'db.php';

$editando = null;

// Cargar cita a editar
if (isset($_GET['editar'])) {
    $id = (int)$_GET['editar'];
    $stmt = $conn->prepare("SELECT * FROM Citas WHERE cita_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editando = $stmt->get_result()->fetch_assoc();
}

// Guardar nueva o actualizar cita
if (isset($_POST['guardar'])) {
    $paciente_id = (int)$_POST['paciente_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $fecha_cita = $_POST['fecha_cita'];
    $motivo = $_POST['motivo'];
    $estado = $_POST['estado'] ?? 'Programada';

    if (!empty($_POST['cita_id'])) {
        $id = (int)$_POST['cita_id'];
        $stmt = $conn->prepare("UPDATE Citas SET paciente_id = ?, doctor_id = ?, fecha_cita = ?, motivo = ?, estado = ? WHERE cita_id = ?");
        $stmt->bind_param("iisssi", $paciente_id, $doctor_id, $fecha_cita, $motivo, $estado, $id);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO Citas (paciente_id, doctor_id, fecha_cita, motivo, estado) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $paciente_id, $doctor_id, $fecha_cita, $motivo, $estado);
        $stmt->execute();
    }

    header("Location: citas.php");
    exit();
}

// Eliminar cita
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM Citas WHERE cita_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: citas.php");
    exit();
}

$pacientes = $conn->query("SELECT paciente_id, nombre, apellido FROM Pacientes ORDER BY nombre");
$doctores = $conn->query("SELECT doctor_id, nombre, apellido, especialidad FROM Doctores ORDER BY nombre");

$citas = $conn->query("
    SELECT c.cita_id, c.fecha_cita, c.motivo, c.estado,
           CONCAT(p.nombre, ' ', p.apellido) AS paciente,
           CONCAT(d.nombre, ' ', d.apellido, ' (', d.especialidad, ')') AS doctor
    FROM Citas c
    INNER JOIN Pacientes p ON c.paciente_id = p.paciente_id
    INNER JOIN Doctores d ON c.doctor_id = d.doctor_id
    ORDER BY c.fecha_cita DESC
");

$badges = [
    'Programada' => 'bg-primary',
    'Completada' => 'bg-success',
    'Cancelada'  => 'bg-danger'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Citas Médicas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">🏥 Gestión Hospitalaria</a>
        <div class="navbar-nav">
            <a class="nav-link" href="pacientes.php">Pacientes</a>
            <a class="nav-link" href="doctores.php">Doctores</a>
            <a class="nav-link active" href="citas.php">Citas Médicas</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2>Gestión de Citas Médicas</h2>
    <div class="card mb-4">
        <div class="card-header"><?= $editando ? 'Editar Cita #' . $editando['cita_id'] : 'Agendar Nueva Cita' ?></div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <input type="hidden" name="cita_id" value="<?= $editando['cita_id'] ?? '' ?>">
                <div class="col-md-3">
                    <label class="form-label">Paciente</label>
                    <select name="paciente_id" class="form-select" required>
                        <option value="">Seleccione...</option>
                        <?php while ($p = $pacientes->fetch_assoc()): ?>
                            <?php $sel = (isset($editando['paciente_id']) && $editando['paciente_id'] == $p['paciente_id']) ? 'selected' : ''; ?>
                            <option value="<?= $p['paciente_id'] ?>" <?= $sel ?>><?= htmlspecialchars($p['nombre'] . ' ' . $p['apellido']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Doctor</label>
                    <select name="doctor_id" class="form-select" required>
                        <option value="">Seleccione...</option>
                        <?php while ($d = $doctores->fetch_assoc()): ?>
                            <?php $sel = (isset($editando['doctor_id']) && $editando['doctor_id'] == $d['doctor_id']) ? 'selected' : ''; ?>
                            <option value="<?= $d['doctor_id'] ?>" <?= $sel ?>><?= htmlspecialchars($d['nombre'] . ' ' . $d['apellido'] . ' - ' . $d['especialidad']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Fecha y Hora</label>
                    <?php
                    $valorFecha = '';
                    if (!empty($editando['fecha_cita'])) {
                        $valorFecha = date('Y-m-d\TH:i', strtotime($editando['fecha_cita']));
                    }
                    ?>
                    <input type="datetime-local" name="fecha_cita" class="form-control" value="<?= $valorFecha ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Motivo</label>
                    <input type="text" name="motivo" class="form-control" placeholder="Consulta general" value="<?= htmlspecialchars($editando['motivo'] ?? '') ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <?php foreach (['Programada', 'Completada', 'Cancelada'] as $est): ?>
                            <?php $sel = (($editando['estado'] ?? 'Programada') === $est) ? 'selected' : ''; ?>
                            <option value="<?= $est ?>" <?= $sel ?>><?= $est ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" name="guardar" class="btn btn-info text-white">
                        <?= $editando ? 'Actualizar Cita' : 'Agendar Cita' ?>
                    </button>
                    <?php if ($editando): ?>
                        <a href="citas.php" class="btn btn-secondary">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered table-striped bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Paciente</th>
                <th>Doctor</th>
                <th>Fecha y Hora</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $citas->fetch_assoc()): ?>
            <tr>
                <td><?= $row['cita_id'] ?></td>
                <td><?= htmlspecialchars($row['paciente']) ?></td>
                <td><?= htmlspecialchars($row['doctor']) ?></td>
                <td><?= $row['fecha_cita'] ?></td>
                <td><?= htmlspecialchars($row['motivo']) ?></td>
                <td><span class="badge <?= $badges[$row['estado']] ?? 'bg-secondary' ?>"><?= $row['estado'] ?></span></td>
                <td>
                    <a href="citas.php?editar=<?= $row['cita_id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="citas.php?eliminar=<?= $row['cita_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta cita?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>