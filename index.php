<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = $_POST["correo"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuario WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {

        $usuario = $resultado->fetch_assoc();

        if (password_verify($password, $usuario["password"])) {

            $_SESSION["usuario"] = $usuario["nombre_completo"];
            $_SESSION["id_usuario"] = $usuario["id_usuario"];

            $ip = $_SERVER["REMOTE_ADDR"];

            $conn->query("INSERT INTO bitacora (id_usuario, direccion_ip, exito)
                          VALUES ({$usuario["id_usuario"]}, '$ip', 1)");

            header("Location: dashboard.php");
            exit();

        } else {

            $error = "Contraseña incorrecta";

            $conn->query("INSERT INTO bitacora (id_usuario, direccion_ip, exito)
                          VALUES ({$usuario["id_usuario"]}, '{$_SERVER["REMOTE_ADDR"]}', 0)");
        }

    } else {
        $error = "Usuario no encontrado";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | Gestión de Accesos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>

<body class="login-body d-flex align-items-center justify-content-center">
<div class="overlay"></div>

<div class="card login-card p-4">
    <div class="card-body text-center">
        <h2 class="mb-4 magic-title">Sistema de Gestión</h2>

        <?php if(isset($error)) { ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php } ?>

        <form method="POST">
            
            <!-- Correo -->
            <div class="mb-3">
                <label class="form-label">Correo Electrónico</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email" name="correo" class="form-control" 
                           placeholder="correo@empresa.com"
                           required>
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" name="password" class="form-control"
                           placeholder="Ingrese su contraseña"
                           required>
                </div>
            </div>

            <!-- Botón -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Iniciar Sesión
                </button>
            </div>

            <div class="text-center mt-3">
                <a href="registro.php" class="link-success">
                    ¿No tienes cuenta? Registrarse
                </a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>