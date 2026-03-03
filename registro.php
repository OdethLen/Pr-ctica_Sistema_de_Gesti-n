<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $id_tipo = $_POST["id_tipo"];

    $sql = "INSERT INTO usuario (nombre_completo, correo, password, id_tipo)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nombre, $correo, $password, $id_tipo);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Error al registrar usuario";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro | Gestión de Accesos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

<nav class="navbar navbar-dark px-4">
    <span class="navbar-brand">Gestión de Accesos</span>
    <a href="index.php" class="btn btn-light btn-sm">Volver</a>
</nav>

<div class="container mt-5">
    <div class="card p-4">
        <h4 class="mb-4">Registro de Usuario</h4>

        <?php if(isset($error)) { ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php } ?>

        <form method="POST">

            <div class="row g-3">

                <!-- Nombre -->
                <div class="col-md-6">
                    <label class="form-label">Nombre Completo</label>
                    <input type="text" name="nombre" class="form-control"
       placeholder="Debani Mendez"
       required>
                </div>

                <!-- Correo -->
                <div class="col-md-6">
                    <label class="form-label">Correo</label>
                    <input type="email" name="correo" class="form-control"
       placeholder="ejemplo@empresa.com"
       required>
                </div>

                <!-- Password -->
                <div class="col-md-6">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control"
       placeholder="********"
       required>
                </div>

                <!-- Tipo Usuario dinámico -->
                <div class="col-md-6">
                    <label class="form-label">Tipo de Usuario</label>
                    <select name="id_tipo" class="form-select" required>
                        <option disabled selected>Seleccione...</option>
                        <?php
                        $tipos = $conn->query("SELECT * FROM tipo_usuario");
                        while ($tipo = $tipos->fetch_assoc()) {
                            echo "<option value='{$tipo["id_tipo"]}'>{$tipo["nombre_tipo"]}</option>";
                        }
                        ?>
                    </select>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-person-plus"></i>
                    Registrar Usuario
                </button>
            </div>

        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>