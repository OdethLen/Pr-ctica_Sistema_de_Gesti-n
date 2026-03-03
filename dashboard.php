<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT b.id_registro,
               u.nombre_completo,
               b.fecha_acceso,
               b.direccion_ip,
               b.exito
        FROM bitacora b
        INNER JOIN usuario u ON b.id_usuario = u.id_usuario
        ORDER BY b.fecha_acceso DESC";

$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Bitácora</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>

<body class="dashboard-body">
<div class="overlay"></div>

<nav class="navbar navbar-dark px-4">
    <span class="navbar-brand">
        Panel de Control - <?= $_SESSION["usuario"] ?>
    </span>
    <a href="logout.php" class="btn btn-light btn-sm">
        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
    </a>
</nav>

<div class="container mt-5">
    <div class="card p-4">
        <h4 class="mb-4">Historial de Accesos</h4>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Fecha</th>
                        <th>IP</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>

                <?php while ($fila = $resultado->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $fila["id_registro"] ?></td>
                        <td><?= $fila["nombre_completo"] ?></td>
                        <td><?= $fila["fecha_acceso"] ?></td>
                        <td><?= $fila["direccion_ip"] ?></td>
                        <td>
                            <?php if ($fila["exito"] == 1) { ?>
                                <span class="badge bg-success">Correcto</span>
                            <?php } else { ?>
                                <span class="badge bg-danger">Fallido</span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>