<?php
session_start();
require_once 'includes/conexion.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $conn->real_escape_string($_POST['usuario']);
    $clave = $_POST['clave'];

    $sql = "SELECT * FROM administradores WHERE usuario = '$usuario'";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        $row = $resultado->fetch_assoc();
        if (password_verify($clave, $row['clave'])) {
            $_SESSION['admin_logueado'] = true;
            $_SESSION['admin_usuario'] = $row['usuario'];
            header("Location: admin.php"); 
            exit();
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "El usuario no existe.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 bg-white p-5 rounded shadow">
                <h3 class="text-center mb-4">Acceso Admin</h3>
                
                <?php if($error != "") echo "<div class='alert alert-danger'>$error</div>"; ?>
                
                <form method="POST" action="login.php">
                    <div class="mb-3">
                        <label>Usuario</label>
                        <input type="text" name="usuario" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Contraseña</label>
                        <input type="password" name="clave" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Ingresar</button>
                </form>
                <div class="text-center mt-3">
                    <a href="index.php" class="text-decoration-none">Volver al sitio</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>